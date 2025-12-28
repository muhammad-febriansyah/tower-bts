<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/', function () {
    return redirect()->route('login');
})->name('home');

Route::get('dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');

    // Appearance - Disabled (Light mode enforced)
    // Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    // Two-Factor Authentication - Disabled
    // Volt::route('settings/two-factor', 'settings.two-factor')
    //     ->middleware(
    //         when(
    //             Features::canManageTwoFactorAuthentication()
    //                 && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
    //             ['password.confirm'],
    //             [],
    //         ),
    //     )
    //     ->name('two-factor.show');

    // Notifications (Web)
    Route::prefix('web/notifications')->group(function () {
        Route::post('/{id}/read', function ($id) {
            $notification = \App\Models\Notification::forUser(auth()->id())->findOrFail($id);
            $notification->markAsRead();
            return response()->json(['success' => true]);
        });

        Route::post('/mark-all-read', function () {
            $notificationService = new \App\Services\NotificationService();
            $notificationService->markAllAsRead(auth()->id());
            return response()->json(['success' => true]);
        });
    });
});
