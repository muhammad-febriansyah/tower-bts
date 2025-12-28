<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SiteController;
use App\Http\Controllers\Admin\SpecialTeamController;
use App\Http\Controllers\Admin\TicketTypeController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Web\BudgetConfirmationController;
use App\Http\Controllers\Web\TroubleTicketController;
use App\Http\Controllers\Web\BudgetRequestController;
use App\Http\Controllers\Web\BudgetTransferController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Here is where you can register admin routes for your application.
| These routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // User Management
    Route::resource('users', UserController::class)->middleware('permission:users.view|users.create|users.update');
    Route::post('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
        ->name('users.toggle-status')
        ->middleware('permission:users.update');

    // Site Management
    Route::resource('sites', SiteController::class)->middleware('permission:sites.view|sites.create|sites.update');

    // Special Team Management
    Route::resource('special-teams', SpecialTeamController::class)->middleware('permission:special-teams.view|special-teams.create|special-teams.update');

    // Ticket Type Management
    Route::resource('ticket-types', TicketTypeController::class);

    // Roles & Permissions Management
    Route::resource('roles', RoleController::class)->middleware('permission:roles.view|roles.create|roles.update');

    // Reports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index')->middleware('permission:reports.view');
    Route::get('reports/export', [ReportController::class, 'export'])->name('reports.export')->middleware('permission:reports.export');
    Route::get('reports/tickets', [ReportController::class, 'tickets'])->name('reports.tickets')->middleware('permission:reports.view');
    Route::get('reports/budget', [ReportController::class, 'budget'])->name('reports.budget')->middleware('permission:reports.view');
    Route::get('reports/engineers', [ReportController::class, 'engineers'])->name('reports.engineers')->middleware('permission:reports.view');

    // Activity Logs
    Route::get('activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('activity-logs/{log}', [ActivityLogController::class, 'show'])->name('activity-logs.show');

    // Settings
    Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit')->middleware('permission:settings.view');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update')->middleware('permission:settings.update');

    // Budget Confirmation (RSS/Manager/Admin only)
    Route::prefix('budget/confirmation')->name('budget.confirmation.')->group(function () {
        Route::get('/', [BudgetConfirmationController::class, 'index'])->name('index')->middleware('permission:budget.view');
        Route::get('/{id}', [BudgetConfirmationController::class, 'show'])->name('show')->middleware('permission:budget.view');
        Route::post('/{id}/approve', [BudgetConfirmationController::class, 'approve'])->name('approve')->middleware('permission:budget.approve');
        Route::post('/{id}/reject', [BudgetConfirmationController::class, 'reject'])->name('reject')->middleware('permission:budget.approve');
    });
});

// Routes for RSS/Manager/HD RSS/Engineer/Mitra
Route::middleware(['auth'])->group(function () {
    // Trouble Tickets
    Route::get('tickets', [TroubleTicketController::class, 'index'])->name('tickets.index')->middleware('permission:tickets.view');
    Route::get('tickets/create', [TroubleTicketController::class, 'create'])->name('tickets.create')->middleware('permission:tickets.create');
    Route::post('tickets', [TroubleTicketController::class, 'store'])->name('tickets.store')->middleware('permission:tickets.create');
    Route::get('tickets/export/excel', [TroubleTicketController::class, 'exportExcel'])->name('tickets.export.excel')->middleware('permission:tickets.export');
    Route::get('tickets/export/pdf', [TroubleTicketController::class, 'exportPdf'])->name('tickets.export.pdf')->middleware('permission:tickets.export');
    Route::get('tickets/{id}', [TroubleTicketController::class, 'show'])->name('tickets.show')->middleware('permission:tickets.view');

    // Budget Requests
    Route::get('budgets', [BudgetRequestController::class, 'index'])->name('budgets.index')->middleware('permission:budget.view');
    Route::get('budgets/{id}', [BudgetRequestController::class, 'show'])->name('budgets.show')->middleware('permission:budget.view');

    // Budget Transfers
    Route::get('budget-transfers', [BudgetTransferController::class, 'index'])->name('budget-transfers.index')->middleware('permission:budget.view');
    Route::get('budget-transfers/create', [BudgetTransferController::class, 'create'])->name('budget-transfers.create')->middleware('permission:budget.transfer');
    Route::post('budget-transfers', [BudgetTransferController::class, 'store'])->name('budget-transfers.store')->middleware('permission:budget.transfer');
    Route::get('budget-transfers/{id}', [BudgetTransferController::class, 'show'])->name('budget-transfers.show')->middleware('permission:budget.view');

    // MBP
    Route::get('mbp', [App\Http\Controllers\Web\MbpController::class, 'index'])->name('mbp.index')->middleware('permission:mbp.view');
    Route::get('mbp/create', [App\Http\Controllers\Web\MbpController::class, 'create'])->name('mbp.create')->middleware('permission:mbp.create');
    Route::post('mbp', [App\Http\Controllers\Web\MbpController::class, 'store'])->name('mbp.store')->middleware('permission:mbp.create');
    Route::get('mbp/{id}', [App\Http\Controllers\Web\MbpController::class, 'show'])->name('mbp.show')->middleware('permission:mbp.view');
    Route::post('mbp/{id}/assign', [App\Http\Controllers\Web\MbpController::class, 'assign'])->name('mbp.assign')->middleware('permission:mbp.assign');

    // My Tickets (Engineer/Mitra)
    Route::get('my-tickets', function () {
        return view('placeholder', ['title' => 'Tiket Saya', 'message' => 'Halaman ini sedang dalam pengembangan']);
    })->name('my-tickets.index');

    // Preventive Maintenance (Engineer/Mitra)
    Route::get('preventive-maintenance', function () {
        return view('placeholder', ['title' => 'Pemeliharaan Preventif', 'message' => 'Halaman ini sedang dalam pengembangan']);
    })->name('preventive-maintenance.index');

    // My Budget (Engineer/Mitra)
    Route::get('my-budget', function () {
        return view('placeholder', ['title' => 'Budget Saya', 'message' => 'Halaman ini sedang dalam pengembangan']);
    })->name('my-budget.index');

    // My MBP (Engineer/Mitra)
    Route::get('my-mbp', function () {
        return view('placeholder', ['title' => 'Tugas MBP', 'message' => 'Halaman ini sedang dalam pengembangan']);
    })->name('my-mbp.index');
});
