<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RRHHController;
use App\Http\Controllers\AspiranteController;
use App\Http\Controllers\ReporteController;

/*
|--------------------------------------------------------------------------
| Rutas de Navegación
|--------------------------------------------------------------------------
*/
Route::get('/contacto', function () {
    return view('contacto');
});

Route::get('/nosotros', function () {
    return view('nosotros');
});

Route::get('/productos', function () {
    return view('productos');
});

/*
|--------------------------------------------------------------------------
| Rutas de Autenticación
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('index');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Rutas de Administrador
|--------------------------------------------------------------------------
*/
Route::get('/admin/inicio', [AdminController::class, 'index'])->name('admin.index');
Route::get('/admin/registro', [AdminController::class, 'registroAdmin'])->name('admin.registro');
Route::post('/admin/registro', [AdminController::class, 'agregarAdmin'])->name('admin.registro.guardar');
Route::get('/admin/registro-estado', [AdminController::class, 'registroEstado'])->name('admin.registro.estado');
Route::post('/admin/registro-estado', [AdminController::class, 'agregarEstado'])->name('admin.registro.estado.guardar');

/*
|--------------------------------------------------------------------------
| Rutas de RRHH
|--------------------------------------------------------------------------
*/
Route::get('/rrhh/inicio', [RRHHController::class, 'index'])->name('rrhh.index');
Route::get('/rrhh/registro', [RRHHController::class, 'registroRRHH'])->name('rrhh.registro');
Route::post('/rrhh/registro', [RRHHController::class, 'agregarRRHH'])->name('rrhh.registro.guardar');
Route::get('/rrhh/registro-oferta', [RRHHController::class, 'registroOferta'])->name('rrhh.registro.oferta');
Route::post('/rrhh/registro-oferta', [RRHHController::class, 'agregarOferta'])->name('rrhh.registro.oferta.guardar');
Route::get('/rrhh/cambiar-estado', [RRHHController::class, 'cambiarEstado'])->name('rrhh.cambiar.estado');
Route::post('/rrhh/cambiar-estado', [RRHHController::class, 'actualizarEstado'])->name('rrhh.cambiar.estado.actualizar');

/*
|--------------------------------------------------------------------------
| Rutas de Aspirante
|--------------------------------------------------------------------------
*/
Route::get('/aspirante/inicio', [AspiranteController::class, 'index'])->name('aspirante.index');
Route::get('/aspirante/registro', [AspiranteController::class, 'registro'])->name('aspirante.registro');
Route::post('/aspirante/registro', [AspiranteController::class, 'agregarAspirante'])->name('aspirante.registro.guardar');
Route::get('/aspirante/hoja-vida', [AspiranteController::class, 'registroHojaVida'])->name('aspirante.hojavida');
Route::post('/aspirante/hoja-vida', [AspiranteController::class, 'agregarHojaVida'])->name('aspirante.hojavida.guardar');
Route::get('/aspirante/postularse', [AspiranteController::class, 'postularse'])->name('aspirante.postularse');
Route::post('/aspirante/postularse', [AspiranteController::class, 'agregarPostulacion'])->name('aspirante.postularse.guardar');

/*
|--------------------------------------------------------------------------
| Rutas de Reportes
|--------------------------------------------------------------------------
*/
Route::get('/reportes/usuarios', [ReporteController::class, 'usuarios'])->name('reportes.usuarios');
Route::get('/reportes/usuarios-pdf', [ReporteController::class, 'usuariosPDF'])->name('reportes.usuarios.pdf');
Route::get('/reportes/ofertas', [ReporteController::class, 'ofertas'])->name('reportes.ofertas');
Route::get('/reportes/ofertas-pdf', [ReporteController::class, 'ofertasPDF'])->name('reportes.ofertas.pdf');
Route::get('/reportes/hojas-vida', [ReporteController::class, 'hojasVida'])->name('reportes.hojasvida');
Route::get('/reportes/hojas-vida-pdf', [ReporteController::class, 'hojasVidaPDF'])->name('reportes.hojasvida.pdf');
Route::get('/reportes/postulaciones', [ReporteController::class, 'postulaciones'])->name('reportes.postulaciones');
Route::get('/reportes/postulaciones-pdf', [ReporteController::class, 'postulacionesPDF'])->name('reportes.postulaciones.pdf');
Route::get('/reportes/historial', [ReporteController::class, 'historial'])->name('reportes.historial');
Route::get('/reportes/historial-pdf', [ReporteController::class, 'historialPDF'])->name('reportes.historial.pdf');