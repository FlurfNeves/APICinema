<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TipoController;
use App\Http\Controllers\EquipamentoController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/equipamentos', [EquipamentoController::class, 'index']);
Route::get('/equipamentos/{id}', [EquipamentoController::class, 'show']);
Route::get('/tipos', [TipoController::class, 'index']);

// Rotas protegidas (Requisito 3)
Route::middleware('auth:api')->group(function () {
    Route::post('/equipamentos', [EquipamentoController::class, 'store']);
    Route::put('/equipamentos/{id}', [EquipamentoController::class, 'update']);
    Route::delete('/equipamentos/{id}', [EquipamentoController::class, 'destroy']);
    Route::post('/tipos', [TipoController::class, 'store']);
});
