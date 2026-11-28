<?php

use App\Http\Controllers\CarritoController;
use App\Http\Controllers\IntegranteController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\ResumenController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/productos');

// Rutas de autenticación para visitantes sin sesión (guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

// Catálogo abierto para todos los visitantes
Route::get('/productos', [ProductoController::class, 'index']);

// Lista de Integrantes abierta para todos los visitantes
Route::get('/integrantes', [IntegranteController::class, 'index']);

// Tablero de progreso del proyecto
Route::get('/resumen', [ResumenController::class, 'index']);

// Ruta para agregar al carrito
Route::get('/carrito/{id}', [CarritoController::class, 'agregar']);

// Rutas protegidas: solo empleados con sesión iniciada (auth)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy']);

    // CRUD protegido de Productos
    Route::get('/productos/create', [ProductoController::class, 'create']);
    Route::post('/productos', [ProductoController::class, 'store']);
    Route::get('/productos/{id}/edit', [ProductoController::class, 'edit']);
    Route::put('/productos/{id}', [ProductoController::class, 'update']);
    Route::delete('/productos/{id}', [ProductoController::class, 'destroy']);

    // CRUD protegido de Integrantes
    Route::get('/integrantes/create', [IntegranteController::class, 'create']);
    Route::post('/integrantes', [IntegranteController::class, 'store']);
    Route::get('/integrantes/{id}/edit', [IntegranteController::class, 'edit']);
    Route::put('/integrantes/{id}', [IntegranteController::class, 'update']);
    Route::delete('/integrantes/{id}', [IntegranteController::class, 'destroy']);

    // Reporte del Gerente protegido
    Route::get('/reporte', [ReporteController::class, 'index']);
});

// Detalle de Producto e Integrante por ID (al final para no capturar /create)
Route::get('/productos/{id}', [ProductoController::class, 'show']);
Route::get('/integrantes/{id}', [IntegranteController::class, 'show']);
