<?php
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class,'index'])->name('home');
Route::get('/menu', [MenuController::class,'index'])->name('menus.index');

// Satu halaman login untuk admin dan pelanggan. Tujuan setelah login
// ditentukan oleh role akun. Registrasi hanya membuat akun pelanggan.
// Beranda dan Menu tetap dapat dibuka tanpa login. Status Reservasi
// berada di grup pelanggan di bawah agar setiap pelanggan hanya dapat
// melihat reservasi yang dibuat dari akunnya sendiri.
Route::get('/login', [CustomerAuthController::class,'showLogin'])->name('login');
Route::post('/login', [CustomerAuthController::class,'login'])
    ->middleware('throttle:10,1')->name('login.store');
Route::get('/register', [CustomerAuthController::class,'showRegister'])->name('register');
Route::post('/register', [CustomerAuthController::class,'register'])
    ->middleware('throttle:10,1')->name('register.store');
Route::post('/logout', [CustomerAuthController::class,'logout'])
    ->middleware('auth')->name('logout');

Route::middleware(['auth','customer'])->group(function () {
    Route::get('/reservasi', [ReservationController::class,'create'])->name('reservations.create');
    Route::post('/reservasi', [ReservationController::class,'store'])->name('reservations.store');
    Route::get('/status-reservasi', [ReservationController::class,'status'])->name('reservations.status');
});

Route::prefix('admin')->name('admin.')->group(function () {
    // URL lama tetap bekerja, tetapi diarahkan ke halaman login gabungan.
    Route::redirect('/login', '/login')->name('login');
    Route::middleware(['auth','admin'])->group(function () {
        Route::post('/logout', [AuthController::class,'logout'])->name('logout');
        Route::get('/ganti-password', [AuthController::class,'showChangePassword'])->name('password.edit');
        Route::put('/ganti-password', [AuthController::class,'updatePassword'])->name('password.update');
        Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');
        Route::resource('menus', AdminMenuController::class)->names('menus');
        Route::get('/reservations', [AdminReservationController::class,'index'])->name('reservations.index');
        Route::get('/reservations/{reservation}', [AdminReservationController::class,'show'])->name('reservations.show');
        Route::post('/reservations/{reservation}/approve-payment', [AdminReservationController::class,'approvePayment'])->name('reservations.approve-payment');
        Route::post('/reservations/{reservation}/reject-payment', [AdminReservationController::class,'rejectPayment'])->name('reservations.reject-payment');
        Route::patch('/reservations/{reservation}/status', [AdminReservationController::class,'updateStatus'])->name('reservations.update-status');
    });
});
