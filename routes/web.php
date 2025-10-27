<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PeriodoAcademicoController;
use App\Http\Middleware\CheckRole; // <--- AÑADE ESTA LÍNEA

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    
    // 👇 AÑADIMOS EL MIDDLEWARE DE ROL AQUÍ
    Route::get('/periodos', [PeriodoAcademicoController::class, 'index'])
        ->middleware(['auth', CheckRole::class . ':ADMIN']) // <--- CÁMBIALO A ESTO
        ->name('periodos.index');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
