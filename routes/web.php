<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public & Auth Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{service}', [ServiceController::class, 'show'])->name('services.show');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| User / Member Routes (Middleware: auth)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function (): void {
    Route::get('/reservations/create/{service}', [ReservationController::class, 'create'])
        ->name('reservations.create');
    Route::post('/reservations', [ReservationController::class, 'store'])
        ->name('reservations.store');
    Route::get('/my-reservations', [ReservationController::class, 'index'])
        ->name('reservations.index');
    Route::get('/reservations/{reservation}/pdf', [ReservationController::class, 'downloadPdf'])
        ->name('reservations.pdf');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Middleware: auth, admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function (): void {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/services', [AdminServiceController::class, 'index'])
            ->name('services.index');
        Route::get('/services/create', [AdminServiceController::class, 'create'])
            ->name('services.create');
        Route::post('/services', [AdminServiceController::class, 'store'])
            ->name('services.store');
        Route::get('/services/{service}/edit', [AdminServiceController::class, 'edit'])
            ->name('services.edit');
        Route::put('/services/{service}', [AdminServiceController::class, 'update'])
            ->name('services.update');
        Route::delete('/services/{service}', [AdminServiceController::class, 'destroy'])
            ->name('services.destroy');

        Route::patch('/reservations/{reservation}/status', [AdminReservationController::class, 'updateStatus'])
            ->name('reservations.status');
    });
