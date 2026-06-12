<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController; // Asegúrate de importar tu DashboardController aquí

Route::get('/', function () {
    return view('welcome');
});

// Reemplazo de la ruta dashboard nativa por la tuya con lógica match
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

// Grupo de rutas protegidas y validadas por el Middleware de Roles
Route::middleware('auth')->group(function () {

    Route::view('/admin', 'panels.admin')
        ->middleware('role:admin')->name('admin.panel');

    Route::view('/docente', 'panels.docente')
        ->middleware('role:admin,docente')->name('docente.panel');

    Route::view('/estudiante', 'panels.estudiante')
        ->middleware('role:admin,docente,estudiante')->name('estudiante.panel');

    // Rutas de perfil nativas de Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php'; // 👈 Mantén siempre esta línea al final