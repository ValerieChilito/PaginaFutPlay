<?php

use App\Http\Controllers\ControladorAdministrador;
use App\Http\Controllers\ControladorArbitro;
use App\Http\Controllers\ControladorEntrenador;
use App\Http\Controllers\ControladorJugador;
use App\Http\Controllers\ControladorOrganizador;
use App\Http\Controllers\ControladorReporte;
use App\Http\Controllers\ControladorTarifa;
use App\Http\Controllers\ControladorUsuario;
use Illuminate\Support\Facades\Route;

Route::get('/', [ControladorUsuario::class, 'inicio'])->name('inicio');

Route::view('/movil', 'movil.index')->name('movil');

Route::get('/login', [ControladorUsuario::class, 'mostrarLogin'])->name('login');
Route::post('/login', [ControladorUsuario::class, 'login'])->name('login.enviar');

Route::get('/registro', [ControladorUsuario::class, 'mostrarRegistro'])->name('registro');
Route::post('/registro', [ControladorUsuario::class, 'registro'])->name('registro.enviar');

Route::get('/recuperar', [ControladorUsuario::class, 'mostrarRecuperar'])->name('recuperar');
Route::post('/recuperar', [ControladorUsuario::class, 'recuperar'])->name('recuperar.enviar');

Route::get('/panel', [ControladorUsuario::class, 'panel'])->name('panel');
Route::post('/salir', [ControladorUsuario::class, 'salir'])->name('salir');

Route::middleware('rol:jugador')->prefix('jugador')->group(function () {
    Route::get('/', [ControladorJugador::class, 'panel'])->name('panel.jugador');
    Route::post('/torneos/{torneo}/inscribir', [ControladorJugador::class, 'inscribir'])->name('jugador.inscribir');
});

Route::middleware('rol:organizador')->prefix('organizador')->group(function () {
    Route::get('/', [ControladorOrganizador::class, 'panel'])->name('panel.organizador');
    Route::post('/torneos', [ControladorOrganizador::class, 'guardarTorneo'])->name('torneos.store');
    Route::delete('/torneos/{torneo}', [ControladorOrganizador::class, 'eliminarTorneo'])->name('torneos.destroy');
    Route::post('/convocatorias', [ControladorOrganizador::class, 'crearConvocatoria'])->name('convocatorias.store');
    Route::post('/postulaciones/{postulacion}', [ControladorOrganizador::class, 'responderPostulacion'])->name('postulaciones.responder');
});

Route::middleware('rol:arbitro')->prefix('arbitro')->group(function () {
    Route::get('/', [ControladorArbitro::class, 'panel'])->name('panel.arbitro');
    Route::post('/convocatorias/{convocatoria}/postular', [ControladorArbitro::class, 'postular'])->name('arbitro.postular');
    Route::post('/partidos/{partido}/planilla', [ControladorArbitro::class, 'planilla'])->name('arbitro.planilla');
});

Route::middleware('rol:entrenador')->prefix('entrenador')->group(function () {
    Route::get('/', [ControladorEntrenador::class, 'panel'])->name('panel.entrenador');
    Route::post('/disponibilidad', [ControladorEntrenador::class, 'disponibilidad'])->name('entrenador.disponibilidad');
    Route::post('/equipos', [ControladorEntrenador::class, 'crearEquipo'])->name('entrenador.equipos.store');
    Route::delete('/equipos/{equipo}', [ControladorEntrenador::class, 'eliminarEquipo'])->name('entrenador.equipos.destroy');
    Route::post('/ofertas/{torneo}', [ControladorEntrenador::class, 'responderOferta'])->name('entrenador.ofertas.responder');
    Route::delete('/ofertas/{torneo}', [ControladorEntrenador::class, 'reconsiderarOferta'])->name('entrenador.ofertas.reconsiderar');
});

Route::middleware('rol:administrador')->prefix('administrador')->group(function () {
    Route::get('/', [ControladorAdministrador::class, 'panel'])->name('panel.administrador');
    Route::post('/usuarios/{persona}', [ControladorAdministrador::class, 'actualizarUsuario'])->name('admin.usuarios.update');
    Route::delete('/usuarios/{persona}', [ControladorAdministrador::class, 'eliminarUsuario'])->name('admin.usuarios.destroy');
    Route::post('/torneos/{torneo}', [ControladorAdministrador::class, 'actualizarTorneo'])->name('admin.torneos.update');
    Route::delete('/torneos/{torneo}', [ControladorAdministrador::class, 'eliminarTorneo'])->name('admin.torneos.destroy');
    Route::get('/reportes/resumen', [ControladorReporte::class, 'resumen'])->name('admin.reportes.resumen');
    Route::get('/reportes/{tipo}/csv', [ControladorReporte::class, 'csv'])->whereIn('tipo', ['usuarios', 'torneos', 'inscripciones', 'sueldos'])->name('admin.reportes.csv');
});

Route::middleware('rol:arbitro,entrenador')->post('/tarifa', [ControladorTarifa::class, 'guardar'])->name('tarifa.guardar');
