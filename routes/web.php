<?php

use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AdoptionRequestController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CatController;
use App\Http\Controllers\EntrustmentController;
use App\Http\Controllers\ShelterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // /dashboard mengarahkan user ke dashboard sesuai rolenya
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // =========================
    // DASHBOARD PER ROLE
    // =========================
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->middleware('role:admin')
        ->name('admin.dashboard');

    Route::get('/owner/dashboard', [DashboardController::class, 'owner'])
        ->middleware('role:owner')
        ->name('owner.dashboard');

    Route::get('/adopter/dashboard', [DashboardController::class, 'adopter'])
        ->middleware('role:adopter')
        ->name('adopter.dashboard');
});

Route::middleware('auth')->group(function () {

    // =========================
    // ADMIN: KELOLA PENGGUNA
    // =========================
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
    });

        // =========================
    // DATA KUCING
    // =========================
    // Admin & owner boleh tambah / ubah / hapus (owner dibatasi kucing miliknya di controller).
    // PENTING: harus didaftarkan SEBELUM route cats/{cat}, supaya /cats/create
    // tidak dianggap sebagai ID kucing.
    Route::middleware('role:admin,owner')->group(function () {
        Route::resource('cats', CatController::class)->except(['index', 'show']);
    });

    // Semua role boleh melihat daftar dan detail kucing
    Route::resource('cats', CatController::class)->only(['index', 'show']);
    // =========================
    // PENGAJUAN ADOPSI
    // =========================
    // Semua role melihat daftar sesuai haknya (adopter: miliknya, owner: kucingnya, admin: semua)
    Route::get('/adoptions', [AdoptionRequestController::class, 'index'])
        ->name('adoptions.index');

    // Adopter mengajukan & membatalkan
    Route::middleware('role:adopter')->group(function () {
        Route::post('/cats/{cat}/adoption-requests', [AdoptionRequestController::class, 'store'])
            ->name('adoptions.store');
        Route::delete('/adoptions/{adoptionRequest}', [AdoptionRequestController::class, 'destroy'])
            ->name('adoptions.destroy');
    });

    // Admin menyetujui / menolak
    Route::middleware('role:admin')->group(function () {
        Route::patch('/adoptions/{adoptionRequest}/approve', [AdoptionRequestController::class, 'approve'])
            ->name('adoptions.approve');
        Route::patch('/adoptions/{adoptionRequest}/reject', [AdoptionRequestController::class, 'reject'])
            ->name('adoptions.reject');
    });

    // =========================
    // PENITIPAN KUCING
    // =========================
    // Owner mengajukan penitipan
    Route::middleware('role:owner')->group(function () {
        Route::resource('entrustments', EntrustmentController::class)
            ->only(['create', 'store']);
    });

    // Admin & owner melihat daftar penitipan
    Route::get('/entrustments', [EntrustmentController::class, 'index'])
        ->middleware('role:admin,owner')
        ->name('entrustments.index');

    // =========================
    // LOKASI PENAMPUNGAN (semua role)
    // =========================
    Route::get('/shelters', [ShelterController::class, 'index'])
        ->name('shelters.index');

    // =========================
    // PROFILE
    // =========================
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';