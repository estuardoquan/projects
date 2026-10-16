<?php

use App\Http\Controllers\OAuth\ApproveAuthorizationController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Orders\CheckoutController;
use App\Http\Controllers\Landing\HomeController;
use App\Http\Controllers\Settings\AddressController;
use App\Http\Controllers\Settings\PasswordController;
use App\Http\Controllers\Settings\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::name('home')
    ->get('/', [
        HomeController::class,
        'render'
    ]);

Route::name('dashboard')
    ->middleware(['auth', 'verified'])
    ->get('dashboard', function () {
        return Inertia::render('Dashboard', [
            'auth' => [
                'user' => Auth::user(),
            ],
        ]);
    });

Route::name('register')
    ->get('/register', [
        RegisteredUserController::class,
        'render'
    ]);

Route::name('register')
    ->post('/register', [
        RegisteredUserController::class,
        'store'
    ]);

Route::name('login')
    ->get('/login', [
        AuthenticatedSessionController::class,
        'render',
    ]);

Route::name('auth.store')
    ->middleware('guest')
    ->post('/login', [
        AuthenticatedSessionController::class,
        'store',
    ]);

Route::name('passport.authorizations.approve')
    ->post('/oauth/authorize', [
        ApproveAuthorizationController::class,
        'approve'
    ]);

Route::middleware('auth')->group(function () {
    // Route::get('settings/addresses', [AddressController::class, 'render']);

    // Route::post('settings/addresses', [AddressController::class, 'store']);

    Route::redirect('settings', '/settings/profile');

    Route::get('settings/profile', [
        ProfileController::class,
        'render'
    ])->name('profile.render');

    Route::patch('settings/profile', [
        ProfileController::class,
        'update'
    ])->name('profile.update');

    Route::delete('settings/profile', [
        ProfileController::class,
        'destroy'
    ])->name('profile.destroy');

    Route::get('settings/password', [
        PasswordController::class,
        'render'
    ])->name('password.render');

    Route::put('settings/password', [
        PasswordController::class,
        'update'
    ])->name('password.update');

    Route::get('settings/appearance', function () {
        return Inertia::render('settings/Appearance');
    })->name('appearance');

    // Checkout controller could be an invoke...
    Route::get('checkout/{order}', [CheckoutController::class, 'checkout'])
        ->name('checkout.render');

    Route::post('checkout/{order}/address', [CheckoutController::class, 'store_address'])
        ->name('checkout.address.store');

    Route::patch('checkout/{order}/address', [CheckoutController::class, 'update_order_address'])
        ->name('checkout.address.update');

    Route::patch('checkout/{order}/payment', [CheckoutController::class, 'update_order_payment'])
        ->name('checkout.payment.update');

    Route::patch('checkout/{order}/approve', [CheckoutController::class, 'approve'])
        ->name('checkout.approve');

    Route::get('orders', function () {

        return Inertia::render('orders/Orders', [
            'orders' => request()->user()->orders,
        ]);
    })->name('orders');

    Route::name('logout')->post('logout', [
        AuthenticatedSessionController::class,
        'destroy'
    ]);

    //     Route::get('verify-email', EmailVerificationPromptController::class)
    //         ->name('verification.notice');

    //     Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
    //         ->middleware(['signed', 'throttle:6,1'])
    //         ->name('verification.verify');

    //     Route::post('email/verification-notification', [
    //         EmailVerificationNotificationController::class,
    //         'store'
    //     ])->middleware('throttle:6,1')
    //         ->name('verification.send');

    //     Route::get('confirm-password', [
    //         ConfirmablePasswordController::class,
    //         'show'
    //     ])->name('password.confirm');

    //     Route::post('confirm-password', [
    //         ConfirmablePasswordController::class,
    //         'store'
    //     ])->middleware('throttle:6,1');
});
