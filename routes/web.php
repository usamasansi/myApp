<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\PayPalController;
use App\Http\Controllers\Admin\PayPalIpnController;
use App\Http\Controllers\Admin\VA_testController;

// ============================================
// PUBLIC ROUTES
// ============================================
Route::get('/', fn() => view('welcome'));

Route::get('/dashboard', fn() => view('dashboard'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ============================================
// WEBHOOK ROUTES — no auth, server-to-server
// Must be above all middleware groups
// ============================================
Route::post('payments/stripe/webhook', [PaymentController::class, 'webhook'])
    ->name('stripe.webhook');

Route::post('payments/paypal/ipn', [PayPalIpnController::class, 'handle'])
    ->name('paypal.ipn');

// ============================================
// AUTHENTICATED USER ROUTES
// ============================================
Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ── Stripe payments ──────────────────────
    Route::prefix('payments')->name('payment.')->group(function () {
        Route::get('/',         [PaymentController::class, 'index'])->name('index');
        Route::post('/checkout', [PaymentController::class, 'checkout'])->name('checkout');
        Route::get('/success',  [PaymentController::class, 'success'])->name('success');
        Route::get('/cancel',   [PaymentController::class, 'cancel'])->name('cancel');
        Route::post('/stripe/webhook', [\App\Http\Controllers\Admin\WebhookController::class, 'handle'])
            ->name('stripe.webhook');
    });

    // ── PayPal payments ───────────────────────
    Route::prefix('paypal')->name('paypal.')->group(function () {
        Route::post('/show',       [PayPalController::class, 'show'])->name('show');
        Route::post('/save-order', [PayPalController::class, 'saveOrder'])->name('save-order');
        Route::post('/capture',    [PayPalController::class, 'capture'])->name('capture');
        Route::get('/success',     [PayPalController::class, 'success'])->name('success');
        Route::get('/cancel',      [PayPalController::class, 'cancel'])->name('cancel');
    });

    Route::get('/vatest', [VA_testController::class, 'index'])->name('vatest');
    Route::get('/vatestt', [VA_testController::class, 'vatestt'])->name('vatestt');
    Route::get('/vatesttt', [VA_testController::class, 'vatesttt'])->name('vatesttt');


    Route::get('/vatestdeep', [VA_testController::class, 'vatestdeep'])->name('vatestdeep');
});

// ============================================
// ADMIN ROUTES — role + permission protected
// ============================================
Route::middleware(['auth', 'role:admin|editor'])->group(function () {

    Route::get('users', [UserController::class, 'index'])
        ->name('users.index')
        ->middleware('permission:user.view');

    Route::get('users/create', [UserController::class, 'create'])
        ->name('users.create')
        ->middleware('permission:user.create');

    Route::post('users', [UserController::class, 'store'])
        ->name('users.store')
        ->middleware('permission:user.create');

    Route::get('users/{user}/edit', [UserController::class, 'edit'])
        ->name('users.edit')
        ->middleware('permission:user.edit');

    Route::put('users/{user}', [UserController::class, 'update'])
        ->name('users.update')
        ->middleware('permission:user.edit');

    Route::delete('users/{user}', [UserController::class, 'destroy'])
        ->name('users.destroy')
        ->middleware('permission:user.delete');

    Route::put('users/{user}/permissions', [UserController::class, 'updatePermissions'])
        ->name('users.permissions')
        ->middleware('permission:manage permissions');
});

require __DIR__ . '/auth.php';
