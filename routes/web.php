<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InternController;
use App\Http\Controllers\CriteriaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EvaluationController;

// Rute untuk Tamu (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Rute Terproteksi Auth (Sudah Login)
Route::middleware('auth')->group(function () {
    
    // Rute Umum & Bersama (Bisa diakses oleh Admin & Mentor)
    Route::get('/', function () {
        return redirect('/dashboard');
    });
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Hasil Perankingan & Cetak Laporan (Admin & Mentor berhak melihat/mencetak)
    Route::get('/rankings', [EvaluationController::class, 'rankings'])->name('rankings.index');
    Route::get('/rankings/print', [EvaluationController::class, 'printReport'])->name('rankings.print');
    Route::get('/rankings/print/{id}', [EvaluationController::class, 'printIndividual'])->name('rankings.print_individual');


    // ========================================================
    // KELOMPOK 1: KHUSUS ADMINISTRATOR TUNGGAL
    // ========================================================
    Route::middleware('role:admin')->group(function () {
        // Route Data Peserta
        Route::resource('interns', InternController::class);

        // Route Kriteria (ROC)
        Route::resource('criterias', CriteriaController::class);
    });


    // ========================================================
    // KELOMPOK 2: KHUSUS PEMBIMBING LAPANGAN / MENTOR
    // ========================================================
    Route::middleware('role:mentor')->group(function () {
        // Route Input & Edit Penilaian Kinerja
        Route::get('/evaluations', [EvaluationController::class, 'index'])->name('evaluations.index');
        Route::get('/evaluations/{id}/edit', [EvaluationController::class, 'edit'])->name('evaluations.edit');
        Route::put('/evaluations/{id}', [EvaluationController::class, 'update'])->name('evaluations.update');
    });

});