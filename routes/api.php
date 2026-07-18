<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Importamos tus controladores de la API V1
use App\Http\Controllers\Api\V1\MarcasController;
use App\Http\Controllers\Api\V1\ReparacionController;
use App\Http\Controllers\Api\V1\EstadoReparacionController;
use App\Http\Controllers\Api\V1\TipoProductoController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// TODAS ESTAS RUTAS REQUIEREN QUE REACT ENVÍE EL TOKEN DE SANCTUM
Route::middleware(['auth:sanctum'])->group(function () {

    // Obtener los datos del usuario logueado actualmente
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    //Grupo de rutas bajo el prefijo 'v1'
    Route::prefix('v1')->group(function () {
        
        // Rutas del catálogo de Marcas
        Route::apiResource('marcas', MarcasController::class);

        // Rutas del módulo de Reparaciones
        Route::apiResource('reparaciones', ReparacionController::class);

        // Rutas para los Estados de las Reparaciones
        Route::apiResource('estados-reparacion', EstadoReparacionController::class);

        // Rutas para los Tipos de Productos
        // Usamos apiResource asumiendo que tiene los métodos estándar (index, store, etc.)
        Route::apiResource('tipos-producto', TipoProductoController::class);
        
    });

});