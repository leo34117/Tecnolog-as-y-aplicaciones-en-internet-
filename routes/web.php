<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostAdminController;
use App\Http\Controllers\Admin\AuditController;

Route::resource('posts', PostController::class)->middleware(['auth']);
// Ruta especial para borrar archivos adjuntos (Práctica 3)
Route::delete('/attachments/{attachment}', [PostController::class, 'destroyAttachment'])->name('attachments.destroy')->middleware(['auth']);

Route::get('/', function () {
    return view('welcome');
});

// --- Rutas generales para usuarios logueados (Laravel Breeze por defecto) ---
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// --- Rutas Exclusivas del Panel de Administración (Práctica 5) ---
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Ruta del dashboard principal del admin (su nombre final será 'admin.dashboard')
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Rutas CRUD para que el admin gestione los posts
    Route::resource('/posts', PostAdminController::class);
    
    // Rutas de solo lectura (index y show) para la bitácora de auditoría
    Route::resource('/audits', AuditController::class)->only(['index', 'show']);
});

require __DIR__.'/auth.php';
