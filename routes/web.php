<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Rute untuk Tamu (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Rute untuk Admin (Sudah Login)
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect('/dashboard');
    });
    
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    // Route Data Peserta
    Route::resource('interns', \App\Http\Controllers\InternController::class);

    // Route Kriteria (ROC)
    Route::resource('criterias', \App\Http\Controllers\CriteriaController::class);
   
    // Route Penilaian
    Route::get('/evaluations', [\App\Http\Controllers\EvaluationController::class, 'index'])->name('evaluations.index');
    Route::get('/evaluations/{id}/edit', [\App\Http\Controllers\EvaluationController::class, 'edit'])->name('evaluations.edit');
    Route::put('/evaluations/{id}', [\App\Http\Controllers\EvaluationController::class, 'update'])->name('evaluations.update');
    
    Route::get('/rankings', [\App\Http\Controllers\EvaluationController::class, 'rankings'])->name('rankings.index');

    // GANTI ROUTE DASHBOARD LAMA DENGAN INI:
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
    //profile
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    //print
    Route::get('/rankings/print', [\App\Http\Controllers\EvaluationController::class, 'printReport'])->name('rankings.print');
    // print individu
    Route::get('/rankings/print/{id}', [\App\Http\Controllers\EvaluationController::class, 'printIndividual'])->name('rankings.print_individual');
});