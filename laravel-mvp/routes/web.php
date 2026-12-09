<?php

use App\Http\Controllers\AlertaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BrigadaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncidenteController;
use App\Http\Controllers\PortalPublicoController;
use App\Http\Controllers\PrediccionController;
use App\Http\Controllers\ReporteCiudadanoController;
use Illuminate\Support\Facades\Route;

// Autenticación
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Landing Page / Portal Público, Mapa Táctico y Reporte Ciudadano abierto
Route::get('/', [PortalPublicoController::class, 'index'])->name('home');
Route::get('/mapa', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/reportes/nuevo', [ReporteCiudadanoController::class, 'create'])->name('reportes.create');
Route::post('/reportes', [ReporteCiudadanoController::class, 'store'])->name('reportes.store');

// Módulos protegidos del Centro de Mando
Route::middleware('auth')->group(function (): void {
    Route::post('/firms/sync', [DashboardController::class, 'syncFirms'])->name('firms.sync');

    Route::resource('incidentes', IncidenteController::class);

    Route::get('/reportes', [ReporteCiudadanoController::class, 'index'])->name('reportes.index');
    Route::patch('/reportes/{reporte}/estado', [ReporteCiudadanoController::class, 'cambiarEstado'])->name('reportes.estado');

    Route::get('/brigadas', [BrigadaController::class, 'index'])->name('brigadas.index');
    Route::post('/brigadas', [BrigadaController::class, 'store'])->name('brigadas.store');
    Route::patch('/brigadas/{brigada}', [BrigadaController::class, 'update'])->name('brigadas.update');
    Route::delete('/brigadas/{brigada}', [BrigadaController::class, 'destroy'])->name('brigadas.destroy');

    Route::get('/alertas', [AlertaController::class, 'index'])->name('alertas.index');
    Route::post('/alertas', [AlertaController::class, 'store'])->name('alertas.store');
    Route::patch('/alertas/{alerta}/resolver', [AlertaController::class, 'resolver'])->name('alertas.resolver');

    Route::get('/predicciones', [PrediccionController::class, 'index'])->name('predicciones.index');
    Route::post('/predicciones', [PrediccionController::class, 'store'])->name('predicciones.store');
});
