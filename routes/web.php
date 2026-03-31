<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductoController; // <-- No olvides esta línea
use Illuminate\Support\Facades\Route;
use App\Models\ActivityLog;
use App\Http\Controllers\CarritoController;

Route::middleware('auth')->group(function () {
    
    Route::get('/carrito', [CarritoController::class, 'index'])->name('carrito.index');

    Route::post('/carrito/agregar/{producto}', [CarritoController::class, 'agregar'])->name('carrito.agregar');

    Route::patch('/carrito/actualizar/{id}', [CarritoController::class, 'actualizar'])->name('carrito.actualizar');

    Route::delete('/carrito/eliminar/{id}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');

    // En web.php
// Cambia 'Route::delete' por 'Route::post'
Route::post('/carrito/vaciar', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');
    
});
// CORRECCIÓN: Se usa la clase, sin el ".php"
Route::post('/reportes/csv', [\App\Http\Controllers\ProductoController::class, 'exportarCsv'])
    ->middleware('auth')
    ->name('reportes.csv');
Route::get('/actividad', function() {
    // Obtenemos los últimos 50 registros con la información del usuario
    $logs = ActivityLog::with('user')->latest()->take(50)->get();
    
    return view('actividad.index', compact('logs'));
})->middleware(['auth', 'checkRol:admin'])->name('actividad.index');

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
 
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
    
    // Reportes y Notificaciones
    Route::get('/reportes/productos/pdf', [ProductoController::class, 'exportPdf'])->name('reportes.pdf');
    Route::get('/reportes/productos/excel', [ProductoController::class, 'exportExcel'])->name('reportes.excel');
    
    Route::get('/notificaciones', function () {
        $notificaciones = auth()->user()->notifications()->paginate(15);
        auth()->user()->unreadNotifications->markAsRead();
        return view('notificaciones.index', compact('notificaciones'));
    })->name('notificaciones.index');


    Route::middleware('checkRol:admin')->group(function () {
        Route::get('/productos/create', [ProductoController::class, 'create'])->name('productos.create');
        Route::post('/productos', [ProductoController::class, 'store'])->name('productos.store');
        Route::get('/productos/{producto}/edit', [ProductoController::class, 'edit'])->name('productos.edit');
        Route::put('/productos/{producto}', [ProductoController::class, 'update'])->name('productos.update');
        Route::delete('/productos/{producto}', [ProductoController::class, 'destroy'])->name('productos.destroy');
    });

    Route::get('/productos/{producto}', [ProductoController::class, 'show'])->name('productos.show');


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/arreglar-todo', function() {
    \App\Models\Categoria::firstOrCreate(['nombre' => 'Electrónica']);
    \App\Models\Categoria::firstOrCreate(['nombre' => 'Ropa']);
    \App\Models\Categoria::firstOrCreate(['nombre' => 'Hogar']);
    return "Categorías verificadas/creadas con éxito";
});