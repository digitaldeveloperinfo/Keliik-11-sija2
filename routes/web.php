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

Route::get('/', [HomeController::class, 'index']);
Route::resource('home', HomeController::class);
Route::resource('services', ServicesController::class);
Route::resource('about', AboutController::class);
Route::resource('contact', ContactController::class);
Route::resource('admin', AdminController::class);
Route::resource('hero', HeroController::class);
Route::resource('dokter', DoctorsController::class);
Route::resource('client', ClientController::class);
Route::resource('service', ServiceController::class);
Route::resource('schedules', ScheduleController::class);
Route::post('/schedules/{id}/add-schedule', [ScheduleController::class, 'addSchedule'])->name('schedules.addSchedule');
Route::get('/service-schedule-report', [LaporanController::class, 'lap_service_schedule_index'])->name('service-schedule-report');
Route::get('/laporan/service_schedule/{pilihan}', [LaporanController::class, 'lap_service_schedule'])->name('laporan.service_schedule');  