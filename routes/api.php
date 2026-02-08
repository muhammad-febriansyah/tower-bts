<?php

use App\Http\Controllers\Api\AsetLumpsumController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BudgetOperasionalController;
use App\Http\Controllers\Api\BudgetRealisasiController;
use App\Http\Controllers\Api\BudgetRequestController;
use App\Http\Controllers\Api\EngineerBudgetController;
use App\Http\Controllers\Api\LumpsumItemController;
use App\Http\Controllers\Api\MbpController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\RssBudgetController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\ShoppingListItemController;
use App\Http\Controllers\Api\SiteController;
use App\Http\Controllers\Api\SpecialTeamController;
use App\Http\Controllers\Api\TicketTypeController;
use App\Http\Controllers\Api\TroubleTicketController;
use App\Http\Controllers\Api\MaintenanceOrderController;
use App\Http\Controllers\Api\RequestCorrMoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/settings', [SettingController::class, 'index']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {

    // ========================================
    // AUTHENTICATION
    // ========================================
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/logout-all', [AuthController::class, 'logoutAll']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);

    // ========================================
    // NOTIFICATIONS
    // ========================================
    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'index']);
        Route::get('/unread-count', [NotificationController::class, 'unreadCount']);
        Route::get('/recent', [NotificationController::class, 'recent']);
        Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead']);
        Route::post('/{id}/read', [NotificationController::class, 'markAsRead']);
        Route::delete('/{id}', [NotificationController::class, 'destroy']);
    });

    // ========================================
    // USERS - For assignment purposes (HD_RSS, RSS, Manager)
    // ========================================
    Route::middleware('role:hd_rss,rss,manager_operasional_rss')->group(function () {
        Route::get('/users/engineers', [AuthController::class, 'getEngineers']);
    });

    // ========================================
    // SITES - All authenticated users can view
    // ========================================
    Route::prefix('sites')->group(function () {
        Route::get('/', [SiteController::class, 'index']);
        Route::get('/areas', [SiteController::class, 'areas']);
        Route::get('/regions', [SiteController::class, 'regions']);
        Route::get('/{id}', [SiteController::class, 'show']);
    });

    // ========================================
    // TICKET TYPES
    // ========================================
    Route::get('/ticket-types', [TicketTypeController::class, 'index']);

    // ========================================
    // TROUBLE TICKETS
    // ========================================
    Route::prefix('tickets')->group(function () {
        // All authenticated users can view tickets
        Route::get('/', [TroubleTicketController::class, 'index']);
        Route::get('/dashboard', [TroubleTicketController::class, 'dashboard']);
        Route::get('/{id}', [TroubleTicketController::class, 'show']);

        // HD RSS can create tickets
        Route::middleware('role:hd_rss')->group(function () {
            Route::post('/', [TroubleTicketController::class, 'store']);
        });

        // HD RSS, RSS, Manager can assign tickets
        Route::middleware('role:hd_rss,rss,manager_operasional_rss')->group(function () {
            Route::post('/{id}/assign', [TroubleTicketController::class, 'assign']);
        });

        // Only engineer can update tickets
        Route::middleware('role:engineer')->group(function () {
            Route::post('/{id}/status', [TroubleTicketController::class, 'updateStatus']);
            Route::post('/{id}/start-work', [TroubleTicketController::class, 'startWork']);
            Route::post('/{id}/photos', [TroubleTicketController::class, 'uploadPhotos']);
        });
    });

    // ========================================
    // PREVENTIVE MAINTENANCE - ASET LUMPSUM
    // Engineer only
    // ========================================
    Route::prefix('aset-lumpsum')->middleware('role:engineer')->group(function () {
        Route::get('/', [AsetLumpsumController::class, 'index']);
        Route::get('/dashboard', [AsetLumpsumController::class, 'dashboard']);
        Route::post('/', [AsetLumpsumController::class, 'store']);
        Route::get('/{id}', [AsetLumpsumController::class, 'show']);
        Route::put('/{id}', [AsetLumpsumController::class, 'update']);
        Route::delete('/{id}', [AsetLumpsumController::class, 'destroy']);
    });

    // ========================================
    // LUMPSUM ITEMS
    // All authenticated users can view
    // ========================================
    Route::prefix('lumpsum-items')->group(function () {
        Route::get('/', [LumpsumItemController::class, 'index']);
        Route::get('/{id}', [LumpsumItemController::class, 'show']);
    });

    // ========================================
    // SHOPPING LIST ITEMS
    // All authenticated users can view
    // ========================================
    Route::prefix('shopping-list-items')->group(function () {
        Route::get('/', [ShoppingListItemController::class, 'index']);
        Route::get('/regionals', [ShoppingListItemController::class, 'getRegionals']);
        Route::get('/{id}', [ShoppingListItemController::class, 'show']);
    });

    // ========================================
    // BUDGET REQUESTS
    // Engineer can create and view their own
    // ========================================
    Route::prefix('budget-requests')->group(function () {
        // Engineer can create and view their own
        Route::middleware('role:engineer')->group(function () {
            Route::get('/', [BudgetRequestController::class, 'index']);
            Route::get('/dashboard', [BudgetRequestController::class, 'dashboard']);
            Route::post('/', [BudgetRequestController::class, 'store']);
            Route::post('/lumpsum', [BudgetRequestController::class, 'storeLumpsum']);
            Route::post('/shopping-list', [BudgetRequestController::class, 'storeShoppingList']);
            Route::get('/{id}', [BudgetRequestController::class, 'show']);
            Route::post('/{id}/photos', [BudgetRequestController::class, 'uploadPhotos']);
        });

        // RSS/Manager/Admin can approve/reject
        Route::middleware('role:rss,manager_operasional_rss,admin')->group(function () {
            Route::post('/{id}/approve', [BudgetRequestController::class, 'approve']);
            Route::post('/{id}/reject', [BudgetRequestController::class, 'reject']);
        });
    });

    // ========================================
    // BUDGET OPERASIONAL
    // Engineer can view their budget
    // ========================================
    Route::prefix('budget-operasional')->middleware('role:engineer')->group(function () {
        Route::get('/', [BudgetOperasionalController::class, 'index']);
        Route::get('/dashboard', [BudgetOperasionalController::class, 'dashboard']);
        Route::get('/{id}', [BudgetOperasionalController::class, 'show']);
    });

    // ========================================
    // BUDGET REALISASI
    // Engineer can create and manage budget realization
    // ========================================
    Route::prefix('budget-realisasi')->middleware('role:engineer')->group(function () {
        Route::get('/', [BudgetRealisasiController::class, 'index']);
        Route::get('/dashboard', [BudgetRealisasiController::class, 'dashboard']);
        Route::post('/', [BudgetRealisasiController::class, 'store']);
        Route::get('/{id}', [BudgetRealisasiController::class, 'show']);
        Route::put('/{id}', [BudgetRealisasiController::class, 'update']);
        Route::delete('/{id}', [BudgetRealisasiController::class, 'destroy']);
    });

    // ========================================
    // RSS BUDGET MANAGEMENT
    // RSS and Manager Operasional RSS can review and approve budgets
    // ========================================
    Route::prefix('rss/budget')->middleware('role:rss,manager_operasional_rss')->group(function () {
        Route::get('/requests', [RssBudgetController::class, 'index']);
        Route::get('/requests/{id}', [RssBudgetController::class, 'show']);
        Route::post('/requests/{id}/review', [RssBudgetController::class, 'review']);
        Route::post('/requests/{id}/transfer', [RssBudgetController::class, 'transfer']);
        Route::get('/transfers', [RssBudgetController::class, 'transfers']);
        Route::get('/dashboard', [RssBudgetController::class, 'dashboard']);
    });

    // ========================================
    // ENGINEER BUDGET MANAGEMENT
    // ========================================
    // Engineers can view their own balance
    Route::prefix('engineer/budget')->middleware('role:engineer')->group(function () {
        Route::get('/balance', [EngineerBudgetController::class, 'getBalance']);
    });

    // RSS, Manager, Admin can transfer budget to engineers
    Route::prefix('engineer/budget')->middleware('role:rss,hd_rss,manager_operasional_rss,admin')->group(function () {
        Route::post('/transfer', [EngineerBudgetController::class, 'transferBudget']);
        Route::get('/{engineerId}/balance', [EngineerBudgetController::class, 'getEngineerBalance']);
    });

    // ========================================
    // MOBILE BACKUP POWER (MBP)
    // ========================================
    Route::prefix('mbp')->group(function () {
        // All can view (filtered by role)
        Route::get('/', [MbpController::class, 'index']);
        Route::get('/dashboard', [MbpController::class, 'dashboard']);
        Route::get('/{id}', [MbpController::class, 'show']);

        // HD RSS can create and assign MBP requests
        Route::middleware('role:hd_rss')->group(function () {
            Route::post('/', [MbpController::class, 'store']);
            Route::post('/{id}/assign', [MbpController::class, 'assign']);
        });

        // Engineer can update status and upload documentation
        Route::middleware('role:engineer')->group(function () {
            Route::post('/{id}/status', [MbpController::class, 'updateStatus']);
            Route::post('/{id}/start-work', [MbpController::class, 'startWork']);
            Route::post('/{id}/documentation', [MbpController::class, 'uploadDocumentation']);
        });
    });

    // ========================================
    // SPECIAL TEAMS
    // Manager Operasional RSS can assign special teams
    // ========================================
    Route::prefix('special-teams')->group(function () {
        // All authenticated users can view teams
        Route::get('/', [SpecialTeamController::class, 'index']);
        Route::get('/{id}', [SpecialTeamController::class, 'show']);

        // All can view assignments (filtered by role)
        Route::get('/assignments/list', [SpecialTeamController::class, 'assignments']);
        Route::get('/assignments/{id}', [SpecialTeamController::class, 'showAssignment']);
        Route::get('/assignments/dashboard', [SpecialTeamController::class, 'dashboard']);

        // Manager Operasional RSS can assign and manage
        Route::middleware('role:manager_operasional_rss')->group(function () {
            Route::post('/assignments', [SpecialTeamController::class, 'assignToTicket']);
            Route::put('/assignments/{id}/status', [SpecialTeamController::class, 'updateAssignmentStatus']);
        });
    });

    // ========================================
    // MAINTENANCE ORDERS
    // Engineer can view and work on maintenance orders
    // ========================================
    Route::prefix('maintenance-orders')->group(function () {
        // All can view (filtered by role)
        Route::get('/', [MaintenanceOrderController::class, 'index']);
        Route::get('/dashboard', [MaintenanceOrderController::class, 'dashboard']);
        Route::get('/{id}', [MaintenanceOrderController::class, 'show']);

        // HD RSS can create and assign maintenance orders
        Route::middleware('role:hd_rss')->group(function () {
            Route::post('/', [MaintenanceOrderController::class, 'store']);
        });

        // Engineer can update status and upload evidence
        Route::middleware('role:engineer')->group(function () {
            Route::post('/{id}/start-work', [MaintenanceOrderController::class, 'startWork']);
            Route::post('/{id}/evidence', [MaintenanceOrderController::class, 'uploadEvidence']);
            Route::post('/{id}/evidence/{evidenceId}/sync', [MaintenanceOrderController::class, 'syncEvidence']);
            Route::put('/{id}/sow-items/{sowItemId}', [MaintenanceOrderController::class, 'updateSowItem']);
            Route::post('/{id}/complete', [MaintenanceOrderController::class, 'complete']);
        });
    });

    // ========================================
    // REQUEST CORRECTIVE MO
    // Engineer can create request from trouble ticket
    // ========================================
    Route::prefix('request-corr-mo')->group(function () {
        // All can view (filtered by role)
        Route::get('/', [RequestCorrMoController::class, 'index']);
        Route::get('/{id}', [RequestCorrMoController::class, 'show']);
        Route::get('/trouble-ticket/{troubleTicketId}', [RequestCorrMoController::class, 'byTroubleTicket']);

        // Engineer can create request
        Route::middleware('role:engineer')->group(function () {
            Route::post('/', [RequestCorrMoController::class, 'store']);
            Route::post('/{id}/photo', [RequestCorrMoController::class, 'uploadPhoto']);
        });

        // RSS/Manager can approve/reject
        Route::middleware('role:rss,manager_operasional_rss,hd_rss')->group(function () {
            Route::post('/{id}/approve', [RequestCorrMoController::class, 'approve']);
            Route::post('/{id}/reject', [RequestCorrMoController::class, 'reject']);
        });
    });
});
