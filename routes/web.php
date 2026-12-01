
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ControladorUsuario;
use App\Http\Controllers\ControladorTarifa;
use App\Http\Controllers\UsuarioCRUDController;
use App\Http\Controllers\ReporteController;
use App\Http\Middleware\RolRequerido;

Route::middleware(['web'])->group(function () {
    
    // 1. Ruta para mostrar el panel del organizador (Carga la vista con los torneos actuales)
    Route::get('/organizador', [ControladorUsuario::class, 'mostrarDashboardOrganizador'])->name('panel.organizador');

    // 2. Ruta para procesar el formulario y guardar el torneo en la base de datos (POST)
    Route::post('/torneos/guardar', [ControladorUsuario::class, 'guardarTorneo'])->name('torneos.store');

});
Route::post('/torneos/guardar', [ControladorUsuario::class, 'guardarTorneo'])->name('torneos.store');
// CRUD de usuarios
Route::resource('usuarios', UsuarioCRUDController::class);

// Reportes
Route::get('/reporte/usuarios', [ReporteController::class, 'usuarios'])
    ->name('reporte.usuarios');

// Página principal
Route::get('/', [ControladorUsuario::class, 'inicio'])
    ->name('inicio');

// Inicio de sesión
Route::get('/login', [ControladorUsuario::class, 'mostrarLogin'])
    ->name('login');

Route::post('/login', [ControladorUsuario::class, 'login'])
    ->name('login.enviar');

// Registro
Route::get('/registro', [ControladorUsuario::class, 'mostrarRegistro'])
    ->name('registro');

Route::post('/registro', [ControladorUsuario::class, 'registro'])
    ->name('registro.enviar');

// Recuperar contraseña
Route::get('/recuperar', [ControladorUsuario::class, 'mostrarRecuperar'])
    ->name('recuperar');

Route::post('/recuperar', [ControladorUsuario::class, 'recuperar'])
    ->name('recuperar.enviar');

// Panel principal
Route::get('/panel', [ControladorUsuario::class, 'panel'])
    ->name('panel');

// Cerrar sesión
Route::post('/salir', [ControladorUsuario::class, 'salir'])
    ->name('salir');

// Panel de jugador
Route::middleware([RolRequerido::class . ':jugador'])->group(function () {
    Route::get('/jugador', [ControladorUsuario::class, 'mostrarPanel'])
        ->defaults('rol', 'jugador')
        ->name('panel.jugador');
});

// Panel de organizador
Route::middleware([RolRequerido::class . ':organizador'])->group(function () {
    Route::get('/organizador', [ControladorUsuario::class, 'mostrarPanel'])
        ->defaults('rol', 'organizador')
        ->name('panel.organizador');
});

// Panel de árbitro
Route::middleware([RolRequerido::class . ':arbitro'])->group(function () {
    Route::get('/arbitro', [ControladorUsuario::class, 'mostrarPanel'])
        ->defaults('rol', 'arbitro')
        ->name('panel.arbitro');
});

// Panel de entrenador
Route::middleware([RolRequerido::class . ':entrenador'])->group(function () {
    Route::get('/entrenador', [ControladorUsuario::class, 'mostrarPanel'])
        ->defaults('rol', 'entrenador')
        ->name('panel.entrenador');
});

// Panel de administrador
Route::middleware([RolRequerido::class . ':administrador'])->group(function () {
    Route::get('/administrador', [ControladorUsuario::class, 'mostrarPanel'])
        ->defaults('rol', 'administrador')
        ->name('panel.administrador');
});

// Guardar tarifa
Route::post('/tarifa', [ControladorTarifa::class, 'guardar'])
    ->name('tarifa.guardar');
