<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PrincipalController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/info', function () {
    return view('info');
});

Route::get('/dashboard', function () {

    if (auth()->user()->role === 'Gestor') {
        return view('dashboard_gestor');
    }

    return view('dashboard_consultor');

})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/principal', [PrincipalController::class, 'index']);
    Route::get('/principal/create', [PrincipalController::class, 'create']);
    Route::post('/principal', [PrincipalController::class, 'store']);
    Route::get('/principal/pdf', [PrincipalController::class, 'pdf']);
    Route::get('/principal/{id}/pdf', [PrincipalController::class, 'pdfOne']);
    Route::get('/principal/{id}/edit', [PrincipalController::class, 'edit']);
    Route::put('/principal/{id}', [PrincipalController::class, 'update']);
    Route::delete('/principal/{id}', [PrincipalController::class, 'destroy']);
    Route::get('/principal/{id}', [PrincipalController::class, 'show']);

    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/create', [UserController::class, 'create']);
    Route::post('/users', [UserController::class, 'store']);
    Route::get('/users/pdf', [UserController::class, 'pdf']);
    Route::get('/users/{id}/edit', [UserController::class, 'edit']);
    Route::put('/users/{id}', [UserController::class, 'update']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);

});

require __DIR__.'/auth.php';