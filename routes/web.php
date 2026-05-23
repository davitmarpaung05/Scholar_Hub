<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Mahasiswa\ApplicationController as MahasiswaApplicationController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;
use App\Http\Controllers\Mahasiswa\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\ScholarshipController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\StatisticController;
use Illuminate\Support\Facades\Route;

// ========== PUBLIC ROUTES ==========
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [HomeController::class, 'about'])->name('about');
Route::get('/beasiswa', [HomeController::class, 'scholarships'])->name('scholarships');
Route::get('/beasiswa/{slug}', [HomeController::class, 'scholarshipDetail'])->name('scholarship.detail');

// ========== AUTH ROUTES ==========
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ========== MAHASISWA ROUTES ==========
Route::prefix('mahasiswa')->middleware(['auth', 'role:mahasiswa'])->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', [MahasiswaDashboardController::class, 'index'])->name('dashboard');

    Route::get('/daftar', [MahasiswaApplicationController::class, 'create'])->name('apply');
    Route::post('/daftar', [MahasiswaApplicationController::class, 'store'])->name('apply.store');
    Route::get('/pengajuan', [MahasiswaApplicationController::class, 'index'])->name('applications');
    Route::get('/pengajuan/{id}', [MahasiswaApplicationController::class, 'show'])->name('applications.show');

    Route::get('/profil', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// ========== ADMIN ROUTES ==========
Route::prefix('admin')->middleware(['auth', 'role:admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Applications
    Route::get('/pengajuan', [AdminApplicationController::class, 'index'])->name('applications.index');
    Route::get('/pengajuan/{id}', [AdminApplicationController::class, 'show'])->name('applications.show');
    Route::put('/pengajuan/{id}/status', [AdminApplicationController::class, 'updateStatus'])->name('applications.updateStatus');
    Route::post('/pengajuan/{id}/approve', [AdminApplicationController::class, 'approve'])->name('applications.approve');
    Route::post('/pengajuan/{id}/reject', [AdminApplicationController::class, 'reject'])->name('applications.reject');
    Route::delete('/pengajuan/{id}', [AdminApplicationController::class, 'destroy'])->name('applications.destroy');

    // Scholarships
    Route::get('/beasiswa', [ScholarshipController::class, 'index'])->name('scholarships.index');
    Route::get('/beasiswa/tambah', [ScholarshipController::class, 'create'])->name('scholarships.create');
    Route::post('/beasiswa', [ScholarshipController::class, 'store'])->name('scholarships.store');
    Route::get('/beasiswa/{id}/edit', [ScholarshipController::class, 'edit'])->name('scholarships.edit');
    Route::put('/beasiswa/{id}', [ScholarshipController::class, 'update'])->name('scholarships.update');
    Route::delete('/beasiswa/{id}', [ScholarshipController::class, 'destroy'])->name('scholarships.destroy');

    // Users
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    // Statistics
    Route::get('/statistik', [StatisticController::class, 'index'])->name('statistics');
});
