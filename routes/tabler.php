<?php

use App\Http\Controllers\Tabler\ClientController;
use App\Http\Controllers\Tabler\CrudController;
use App\Http\Controllers\Tabler\DashboardController;
use App\Http\Controllers\Tabler\ExtraController;
use App\Http\Controllers\Tabler\ReportsController;
use App\Http\Middleware\RequireTwoFactor;
use Illuminate\Support\Facades\Route;

// Panel Tabler murni (PoC migrasi fondasi) — terpisah dari Filament.
// Proteksi setara admin: auth + 2FA. Tanpa Tailwind agar tidak konflik preflight.
Route::get('/t/login', [ExtraController::class, 'login'])
    ->middleware(['web', 'guest'])
    ->name('t.login');

Route::prefix('t')
    ->name('t.')
    ->middleware(['web', 'auth', RequireTwoFactor::class])
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('home');

        // CRUD generik untuk semua resource terdaftar
        Route::get('/r/{resource}', [CrudController::class, 'index'])->name('crud.index');
        Route::get('/r/{resource}/create', [CrudController::class, 'create'])->name('crud.create');
        Route::post('/r/{resource}', [CrudController::class, 'store'])->name('crud.store');
        Route::get('/r/{resource}/{id}/edit', [CrudController::class, 'edit'])->name('crud.edit');
        Route::get('/r/{resource}/{id}', [CrudController::class, 'show'])->name('crud.show');
        Route::put('/r/{resource}/{id}', [CrudController::class, 'update'])->name('crud.update');
        Route::delete('/r/{resource}/{id}', [CrudController::class, 'destroy'])->name('crud.destroy');

        // Klien: controller khusus (PoC pertama, tetap dipertahankan)
        Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
        Route::get('/clients/create', [ClientController::class, 'create'])->name('clients.create');
        Route::post('/clients', [ClientController::class, 'store'])->name('clients.store');
        Route::get('/clients/{client}/edit', [ClientController::class, 'edit'])->name('clients.edit');
        Route::put('/clients/{client}', [ClientController::class, 'update'])->name('clients.update');
        Route::delete('/clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');

        // Laporan
        Route::get('/reports/{report}', [ReportsController::class, 'show'])
            ->whereIn('report', ['sales', 'aging', 'leads', 'time', 'tickets', 'profitability', 'expenses'])
            ->name('reports.show');

        // Halaman operasional
        Route::get('/kanban', [ExtraController::class, 'kanban'])->name('kanban');
        Route::post('/kanban/move', [ExtraController::class, 'kanbanMove'])->name('kanban.move');
        Route::get('/gantt', [ExtraController::class, 'gantt'])->name('gantt');
        Route::post('/gantt/move', [ExtraController::class, 'ganttMove'])->name('gantt.move');
        Route::get('/calendar', [ExtraController::class, 'calendar'])->name('calendar');
        Route::get('/audit-log', [ExtraController::class, 'auditLog'])->name('audit');
        Route::get('/webhook-deliveries', [ExtraController::class, 'deliveries'])->name('deliveries');
        Route::get('/profile', [ExtraController::class, 'profile'])->name('profile');
        Route::put('/profile', [ExtraController::class, 'profileUpdate'])->name('profile.update');
        Route::get('/settings', [ExtraController::class, 'settings'])->name('settings');
        Route::put('/settings', [ExtraController::class, 'settingsUpdate'])->name('settings.update');
        Route::get('/ai-settings', [ExtraController::class, 'aiSettings'])->name('ai');
        Route::post('/ai-settings/{provider}/toggle', [ExtraController::class, 'aiToggle'])->name('ai.toggle');
        Route::post('/tickets/{ticket}/reply', [ExtraController::class, 'ticketReply'])->name('tickets.reply');
        Route::post('/tickets/{ticket}/status', [ExtraController::class, 'ticketStatus'])->name('tickets.status');
        Route::post('/discussions/{discussion}/reply', [ExtraController::class, 'discussionReply'])->name('discussions.reply');
        Route::post('/invoices/{invoice}/payments', [ExtraController::class, 'invoicePay'])->name('invoices.pay');
        Route::post('/invoices/{invoice}/apply-credit', [ExtraController::class, 'invoiceApplyCredit'])->name('invoices.applyCredit');
        Route::get('/web-to-lead', [ExtraController::class, 'webToLead'])->name('webtolead');
    });
