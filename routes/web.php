<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\User;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/beranda', [User\DashboardController::class, 'index'])->name('user.dashboard');

    Route::get('/setor-sampah', [User\DepositController::class, 'create'])->name('deposits.create');
    Route::post('/setor-sampah', [User\DepositController::class, 'store'])->name('deposits.store');
    Route::get('/setoran', [User\DepositController::class, 'index'])->name('deposits.index');
    Route::get('/setoran/{deposit}', [User\DepositController::class, 'show'])->name('deposits.show');

    Route::get('/katalog-hadiah', [User\RewardController::class, 'index'])->name('rewards.index');

    Route::get('/penukaran', [User\RedemptionController::class, 'index'])->name('redemptions.index');
    Route::post('/penukaran', [User\RedemptionController::class, 'store'])->name('redemptions.store');

    Route::get('/pembelian', [User\PurchaseController::class, 'index'])->name('purchases.index');
    Route::post('/pembelian', [User\PurchaseController::class, 'store'])->name('purchases.store');
    Route::get('/pembelian/{purchase}', [User\PurchaseController::class, 'show'])->name('purchases.show');

    Route::get('/event', [User\EventController::class, 'index'])->name('events.index');
    Route::get('/event/{event}', [User\EventController::class, 'show'])->name('events.show');
    Route::post('/event/{event}/daftar', [User\EventRegistrationController::class, 'store'])->name('events.register');
    Route::delete('/event/{event}/daftar', [User\EventRegistrationController::class, 'destroy'])->name('events.cancel');

    Route::get('/poin', [User\PointController::class, 'index'])->name('points.index');

    Route::get('/pengaturan', [User\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/pengaturan', [User\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/pengaturan', [User\ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function (): void {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', Admin\WasteCategoryController::class)
        ->except(['show'])
        ->parameters(['categories' => 'category']);

    Route::get('/deposits', [Admin\DepositController::class, 'index'])->name('deposits.index');
    Route::get('/deposits/{deposit}', [Admin\DepositController::class, 'show'])->name('deposits.show');
    Route::post('/deposits/{deposit}/approve', [Admin\DepositController::class, 'approve'])->name('deposits.approve');
    Route::post('/deposits/{deposit}/reject', [Admin\DepositController::class, 'reject'])->name('deposits.reject');

    Route::resource('rewards', Admin\RewardController::class)->except(['show']);

    Route::get('/redemptions', [Admin\RedemptionController::class, 'index'])->name('redemptions.index');
    Route::post('/redemptions/{redemption}/approve', [Admin\RedemptionController::class, 'approve'])->name('redemptions.approve');
    Route::post('/redemptions/{redemption}/reject', [Admin\RedemptionController::class, 'reject'])->name('redemptions.reject');

    Route::get('/purchases', [Admin\PurchaseController::class, 'index'])->name('purchases.index');
    Route::post('/purchases/{purchase}/approve', [Admin\PurchaseController::class, 'approve'])->name('purchases.approve');
    Route::post('/purchases/{purchase}/reject', [Admin\PurchaseController::class, 'reject'])->name('purchases.reject');

    Route::resource('events', Admin\EventController::class);
    Route::post('/events/{event}/participants/{registration}/attend', [Admin\EventParticipantController::class, 'attend'])
        ->name('events.participants.attend');

    Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [Admin\UserController::class, 'create'])->name('users.create');
    Route::post('/users', [Admin\UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [Admin\UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [Admin\UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');
});
