<?php

use App\Http\Controllers\Api\ControladorApiAuth;
use App\Http\Controllers\Api\ControladorApiCatalogo;
use App\Http\Controllers\Api\ControladorApiTorneo;
use Illuminate\Support\Facades\Route;

Route::middleware(['api.json', 'throttle:60,1'])->group(function () {
    Route::post('/login', [ControladorApiAuth::class, 'login']);

    Route::get('/torneos', [ControladorApiTorneo::class, 'index']);
    Route::get('/torneos/{torneo}', [ControladorApiTorneo::class, 'show'])->whereNumber('torneo');
    Route::get('/localidades', [ControladorApiCatalogo::class, 'localidades']);
    Route::get('/categorias', [ControladorApiCatalogo::class, 'categorias']);
    Route::get('/posiciones', [ControladorApiCatalogo::class, 'posiciones']);

    Route::middleware('api.token')->group(function () {
        Route::post('/logout', [ControladorApiAuth::class, 'logout']);
        Route::get('/yo', [ControladorApiAuth::class, 'yo']);
    });

    Route::middleware('api.token:organizador')->group(function () {
        Route::get('/mis-torneos', [ControladorApiTorneo::class, 'mis']);
        Route::post('/torneos', [ControladorApiTorneo::class, 'store']);
    });

    Route::middleware('api.token:organizador,administrador')->group(function () {
        Route::match(['put', 'patch'], '/torneos/{torneo}', [ControladorApiTorneo::class, 'update'])->whereNumber('torneo');
        Route::delete('/torneos/{torneo}', [ControladorApiTorneo::class, 'destroy'])->whereNumber('torneo');
    });

    Route::middleware('api.token:administrador')->get('/reportes/resumen', [ControladorApiCatalogo::class, 'resumen']);
});
