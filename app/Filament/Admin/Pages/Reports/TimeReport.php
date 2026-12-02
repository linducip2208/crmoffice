<?php

namespace App\Filament\Admin\Pages\Reports;

use App\Models\TimeEntry;
use App\Services\CsvExportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Illuminate\Support\Carbon;

class TimeReport extends Page
{
    protected string $view = 'filament.admin.pages.reports.time';

    protected static string|\BackedEnum|null $navigationIcon = 'tabler-clock';

    protected static ?string $navigationLabel = 'Time Report';

    protected static string|\UnitEnum|null $navigationGroup = 'Laporan';

    protected static ?int $navigationSort = 3;

    public string $period = '30_days';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportCsv')
                ->label('Export CSV')
                ->icon('tabler-download')
                ->color('gray')
                ->action(fn () => $this->exportCsv()),
            Action::make('exportPdf')
                ->label('Export PDF')
                ->icon('tabler-file-type-pdf')
                ->color('gray')
                ->action(fn () => $this->exportPdf()),
        ];
    }

    protected function periodStart(): Carbon
    {
        return match ($this->period) {
            '7_days' => now()->subDays(7),
            '30_days' => now()->subDays(30),
            '90_days' => now()->subDays(90),
            'ytd' => now()->startOfYear(),
            default => now()->subDays(30),
        };
    }

    protected function timeEntryExportQuery()
    {
        return TimeEntry::query()
            ->where('start_at', '>=', $this->periodStart())
            ->with(['user:id,name', 'project:id,name'])
            ->orderBy('id');
    }

    public function exportCsv()
    {
        return app(CsvExportService::class)->download(
            $this->timeEntryExportQuery(),
            [
                'User' => fn ($e) => $e->user?->name ?? '—',
                'Project' => fn ($e) => $e->project?->name ?? '—',
                'Start' => fn ($e) => $e->start_at?->format('Y-m-d H:i') ?? '',
                'End' => fn ($e) => $e->end_at?->format('Y-m-d H:i') ?? '',
                'Minutes' => 'minutes',
                'Billable' => fn ($e) => $e->is_billable ? 'yes' : 'no',
                'Invoiced' => fn ($e) => $e->is_invoiced ? 'yes' : 'no',
                'Note' => 'note',
            ],
            'time-report.csv'
        );
    }

    public function exportPdf()
    {
        $pdf = Pdf::loadView('pdf.reports.time', [
            'stats' => $this->getStats(),
            'byUser' => $this->getByUser(),
            'generatedAt' => now(),
        ])->setPaper('a4');

        return $pdf->download('time-report.pdf');
    }

    public function getStats(): array
    {
        $from = $this->periodStart();

        $entries = TimeEntry::where('start_at', '>=', $from)->whereNotNull('end_at');
        $totalMinutes = (int) (clone $entries)->sum('minutes');
        $billableMinutes = (int) (clone $entries)->where('is_billable', true)->sum('minutes');
        $invoicedMinutes = (int) (clone $entries)->where('is_invoiced', true)->sum('minutes');

        return [
            'total_hours' => round($totalMinutes / 60, 1),
            'billable_hours' => round($billableMinutes / 60, 1),
            'invoiced_hours' => round($invoicedMinutes / 60, 1),
            'unbilled_hours' => round(($billableMinutes - $invoicedMinutes) / 60, 1),
        ];
    }

    public function getByUser(): array
    {
        return TimeEntry::query()
            ->selectRaw('user_id, SUM(minutes) as total_minutes, SUM(CASE WHEN is_billable THEN minutes ELSE 0 END) as billable_minutes')
            ->where('start_at', '>=', $this->periodStart())
            ->whereNotNull('end_at')
            ->groupBy('user_id')
            ->with('user:id,name')
            ->get()
            ->map(fn ($r) => [
                'name' => $r->user?->name ?? '—',
                'total_hours' => round($r->total_minutes / 60, 1),
                'billable_hours' => round($r->billable_minutes / 60, 1),
            ])
            ->sortByDesc('total_hours')
            ->values()
            ->all();
    }
}
