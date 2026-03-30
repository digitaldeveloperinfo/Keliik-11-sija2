<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HeroController;
use App\Http\Controllers\DoctorsController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DistributorController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\PurchasingController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ClientAuthController;

// Halaman Utama
Route::get('/', [HomeController::class, 'index']);

// Resource Routes (Halaman Public)
Route::resource('home', HomeController::class);
Route::resource('services', ServicesController::class);
Route::resource('about', AboutController::class);
Route::resource('contact', ContactController::class);

// Resource Routes (Admin/Backend)
Route::resource('admin', AdminController::class);
Route::resource('hero', HeroController::class);
Route::resource('dokter', DoctorsController::class);
Route::resource('service', ServiceController::class);
Route::resource('schedules', ScheduleController::class);
Route::resource('distributor', DistributorController::class);
Route::resource('medicines', MedicineController::class);
Route::resource('purchasing', PurchasingController::class);

// Route Khusus
Route::post('/schedules/{id}/add-schedule', [ScheduleController::class, 'addSchedule'])->name('schedules.addSchedule');

// Laporan Routes
Route::get('/service-schedule-report', [LaporanController::class, 'lap_service_schedule_index'])->name('service-schedule-report');
Route::get('/laporan/service_schedule/{pilihan}', [LaporanController::class, 'lap_service_schedule'])->name('laporan.service_schedule');

// CLIENT AUTHENTICATION ROUTES (dikelompokkan dengan prefix)
Route::prefix('client')->name('client.')->group(function () {
    // Register
    Route::get('register', [RegisterController::class, 'clientForm'])->name('register');
    Route::post('register', [RegisterController::class, 'clientStore'])->name('register.store');
    
    // Login
    Route::get('login', [ClientAuthController::class, 'loginForm'])->name('loginForm');
    Route::post('login', [ClientAuthController::class, 'login'])->name('login');
    Route::post('logout', [ClientAuthController::class, 'logout'])->name('logout');
    
    // Profile (harus login)
    Route::middleware('auth:client')->group(function () {
        Route::get('profile', [ClientController::class, 'show'])->name('profile');
        Route::put('profile', [ClientController::class, 'update'])->name('profile.update');
    });
});

// Resource Client (untuk admin) - letakkan di luar prefix client
Route::resource('client', ClientController::class)->except(['show', 'edit', 'update']);