<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MarcaController;
use App\Http\Controllers\Api\PersonaController;
use App\Http\Controllers\Api\VehiculoController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('v1')->group(function () {
    // Marcas
    Route::get('marcas', [MarcaController::class,'index']);
    Route::post('marcas', [MarcaController::class,'store']);
    Route::get('marcas/{id}', [MarcaController::class,'show']);
    Route::put('marcas/{id}', [MarcaController::class,'update']);
    Route::delete('marcas/{id}', [MarcaController::class,'destroy']);

    // Personas
    Route::get('personas', [PersonaController::class,'index']);
    Route::post('personas', [PersonaController::class,'store']);
    Route::get('personas/{id}', [PersonaController::class,'show']);
    Route::put('personas/{id}', [PersonaController::class,'update']);
    Route::delete('personas/{id}', [PersonaController::class,'destroy']);
    Route::get('personas/{id}/vehiculos', [PersonaController::class,'vehiculos']);

    // Vehiculos
    Route::get('vehiculos', [VehiculoController::class,'index']);
    Route::post('vehiculos', [VehiculoController::class,'store']);
    Route::get('vehiculos/{id}', [VehiculoController::class,'show']);
    Route::put('vehiculos/{id}', [VehiculoController::class,'update']);
    Route::delete('vehiculos/{id}', [VehiculoController::class,'destroy']);
    Route::post('vehiculos/{id}/propietarios', [VehiculoController::class,'addPropietarios']);
    Route::get('vehiculos/{id}/propietarios', [VehiculoController::class,'propietarios']);
});
