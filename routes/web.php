<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;

Route::get('/', function () {
    return redirect()->route('clientes.index');
});

// Rutas para clientes
Route::resource('clientes', ClienteController::class);

// Ruta adicional para API de clientes activos
Route::get('/api/clientes-activos', [ClienteController::class, 'getClientesActivos'])->name('api.clientes.activos');
