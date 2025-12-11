<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\KtpController;
use App\Http\Controllers\KiaController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');

Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

Route::get('/dashboard', [DashboardController::class, 'showDashboard'])->name('dashboard');

Route::get('/ktp', [KtpController::class, 'showKtp'])->name('ktp');
Route::post('/ktp/store', [KtpController::class, 'store'])->name('ktp.store');
Route::get('/ktp/{id}/edit', [KtpController::class, 'edit'])->name('ktp.edit');
Route::put('/ktp/{id}', [KtpController::class, 'update'])->name('ktp.update');
Route::delete('/ktp/{id}', [KtpController::class, 'destroy'])->name('ktp.destroy');
Route::get('/ktp/{id}', [KtpController::class, 'show'])->name('ktp.show');

Route::get('/kia', [KiaController::class, 'showKia'])->name('kia');
Route::post('/kia/store', [KiaController::class, 'store'])->name('kia.store');
Route::get('/kia/{id}/edit', [KiaController::class, 'edit'])->name('kia.edit');
Route::put('/kia/{id}', [KiaController::class, 'update'])->name('kia.update');
Route::delete('/kia/{id}', [KiaController::class, 'destroy'])->name('kia.destroy');
Route::get('/kia/{id}', [KiaController::class, 'show'])->name('kia.show');

Route::get('/form', [FormController::class, 'showForm'])->name('form');

Route::get('/profile', [ProfileController::class, 'showProfile'])->name('profile');
Route::post('/profile/update', [ProfileController::class, 'updateProfile'])->name('profile.update');
Route::post('/profile/update-photo', [ProfileController::class, 'updatePhoto'])->name('profile.update.photo');

Route::get('/dashboard/search', [DashboardController::class, 'search'])->name('dashboard.search');

Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('/reports/kia', [ReportController::class, 'cetakKia'])->name('reports.cetak.kia');
Route::get('/reports/ktp', [ReportController::class, 'cetakKtp'])->name('reports.cetak.ktp');
Route::get('/reports/gabungan', [ReportController::class, 'cetakGabungan'])->name('reports.cetak.gabungan');