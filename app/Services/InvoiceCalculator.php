<?php

namespace App\Services;

use App\Events\InvoiceOverdue;
use App\Events\InvoicePaid;
use App\Models\Estimate;
use App\Models\Invoice;
use App\Models\TaxRate;

class InvoiceCalculator
{
    /**
     * When true, observers skip per-row recalculate so a repeater/batch
     * save can recalculate once via withoutRecalc().
     */
    public static bool $defer = false;

    public static function withoutRecalc(callable $callback): mixed
    {
        $previous = static::$defer;
        static::$defer = true;

        try {
            return $callback();
        } finally {
            static::$defer = $previous;
        }
    }

    public static function isDeferred(): bool
    {
        return static::$defer;
    }

    public function recalculate(Invoice $invoice): void
    {
        $items = $invoice->items()->get();
        $subtotal = 0;
        $taxTotal = 0;

        // Preload all tax rates in one query instead of N+1 TaxRate::find().
        $taxIds = $items->pluck('tax_rate_id')->filter()->unique()->values()->all();
        $rates = $taxIds
            ? TaxRate::whereIn('id', $taxIds)->pluck('percentage', 'id')
            : collect();

        foreach ($items as $item) {
            $subtotal += (float) $item->line_total;
            if ($item->tax_rate_id) {
                $pct = (float) ($rates[$item->tax_rate_id] ?? 0);
                if ($pct > 0) {
                    $taxTotal += (float) $item->line_total * ($pct / 100);
                }
            }
        }

        $discountTotal = (float) $invoice->discount_total;
        $total = $subtotal - $discountTotal + $taxTotal;
        $paid = (float) ($invoice->payments()->sum('amount') ?? 0);

        $previousStatus = $invoice->status;
        $status = $previousStatus;
        if ($status !== 'void' && $status !== 'draft') {
            if ($paid >= $total && $total > 0) {
                $status = 'paid';
            } elseif ($paid > 0) {
                $status = 'partial';
            } elseif ($invoice->due_date && $invoice->due_date->isPast()) {
                $status = 'overdue';
            }
        }

        $invoice->updateQuietly([
            'subtotal' => round($subtotal, 2),
            'tax_total' => round($taxTotal, 2),
            'total' => round($total, 2),
            'paid_total' => round($paid, 2),
            'balance_due' => round($total - $paid, 2),
            'status' => $status,
        ]);

        if ($previousStatus !== 'paid' && $status === 'paid') {
            InvoicePaid::dispatch($invoice->fresh(), $invoice->payments()->latest('paid_at')->first());
        }

        if ($previousStatus !== 'overdue' && $status === 'overdue') {
            InvoiceOverdue::dispatch($invoice->fresh());
        }
    }

    public function recalculateEstimate(Estimate $estimate): void
    {
        $items = $estimate->items()->get();
        $subtotal = 0;
        $taxTotal = 0;

        $taxIds = $items->pluck('tax_rate_id')->filter()->unique()->values()->all();
        $rates = $taxIds
            ? TaxRate::whereIn('id', $taxIds)->pluck('percentage', 'id')
            : collect();

        foreach ($items as $item) {
            $subtotal += (float) $item->line_total;
            if ($item->tax_rate_id) {
                $pct = (float) ($rates[$item->tax_rate_id] ?? 0);
                if ($pct > 0) {
                    $taxTotal += (float) $item->line_total * ($pct / 100);
                }
            }
        }

        $discountTotal = (float) $estimate->discount_total;
        $total = $subtotal - $discountTotal + $taxTotal;

        $estimate->updateQuietly([
            'subtotal' => round($subtotal, 2),
            'tax_total' => round($taxTotal, 2),
            'total' => round($total, 2),
        ]);
    }
}
