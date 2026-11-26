<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\LoginController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\CursoController;
use App\Http\Controllers\Web\InscripcionController;
use App\Http\Controllers\Web\AlumnoController;
use App\Http\Controllers\Web\ProductoController;
use App\Http\Controllers\Web\VentaController;
use App\Http\Controllers\Web\PagoSocioController;
use App\Http\Controllers\Web\FeriaController;
use App\Http\Controllers\Web\ReporteController;
use App\Http\Controllers\Web\AdminController;
use App\Http\Controllers\Web\CategoriaController;
use App\Http\Controllers\Web\SocioController;
use App\Http\Controllers\Web\PublicController;
use App\Http\Controllers\Web\PerfilController;
use App\Http\Controllers\Web\PasswordResetController;
use App\Http\Controllers\Web\BackupController;

/*
|--------------------------------------------------------------------------
| Rutas Públicas (Sin Login)
|--------------------------------------------------------------------------
*/

Route::get('/', [PublicController::class, 'home']);

// Login
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout']);
Route::get('/password/reset/{token}', [PasswordResetController::class, 'create'])->name('password.reset');
Route::post('/password/reset', [PasswordResetController::class, 'store'])->name('password.update');

// Vitrina pública de solo lectura
Route::get('/vitrina/cursos', [PublicController::class, 'cursos'])->name('public.cursos');
Route::get('/vitrina/productos', [PublicController::class, 'productos'])->name('public.productos');
Route::get('/vitrina/ferias', [PublicController::class, 'ferias'])->name('public.ferias');

/*
|--------------------------------------------------------------------------
| Rutas Protegidas (Requieren Login)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->prefix('admin')->group(function () {
    
    // 1. Dashboard (Todos los roles entran, el controlador filtra qué ven)
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::post('/notificaciones/leidas', [AdminController::class, 'marcarNotificacionesLeidas']);

    /*
    |----------------------------------------------------------------------
    | 2. RUTAS EXCLUSIVAS DEL ADMINISTRADOR (TI)
    |----------------------------------------------------------------------
    */
    Route::middleware('role:Administrador')->group(function () {
        // Rutas fijas de usuarios (deben ir antes de las dinímicas)
        Route::get('/usuarios', [AdminController::class, 'usuarios']);
        Route::get('/usuarios/crear', [AdminController::class, 'createUsuario']);
        Route::post('/usuarios', [AdminController::class, 'storeUsuario']);
        Route::get('/usuarios/promover', [AdminController::class, 'promoverSocios']);
        Route::post('/usuarios/promover/{id_socio}', [AdminController::class, 'asignarDirectiva']);
        Route::post('/usuarios/retirar-directiva/{id_socio}', [AdminController::class, 'retirarDirectiva']);

        // Rutas dinímicas de usuarios (con ID)
        Route::get('/usuarios/{id}/editar', [AdminController::class, 'editUsuario']);
        Route::put('/usuarios/{id}', [AdminController::class, 'updateUsuario']);
        Route::delete('/usuarios/{id}', [AdminController::class, 'destroyUsuario']);
        
        // Parímetros y Auditora
        Route::get('/parametros', [AdminController::class, 'parametros']);
        Route::post('/parametros', [AdminController::class, 'updateParametros']);
        Route::post('/parametros/qr', [AdminController::class, 'uploadQr']); // RUTA DEL QR AGREGADA
        Route::get('/auditoria', [AdminController::class, 'auditoria']);
        Route::get('/auditoria/pdf', [AdminController::class, 'auditoriaPdf']);

        // Respaldos
        Route::get('/backups', [BackupController::class, 'index']);
        Route::post('/backups', [BackupController::class, 'create']);
        Route::get('/backups/download/{filename}', [BackupController::class, 'download'])
            ->where('filename', '[A-Za-z0-9._-]+\.zip');
        Route::delete('/backups/{filename}', [BackupController::class, 'destroy'])
            ->where('filename', '[A-Za-z0-9._-]+\.zip');
    });

    Route::middleware('role:Administrador,Directiva')->group(function () {
        Route::get('/mi-perfil', [PerfilController::class, 'admin']);
        Route::put('/mi-perfil', [PerfilController::class, 'updateAdmin']);
    });

    Route::middleware('role:Administrador,Directiva')->get('/buscar-alumno/{ci}', [AlumnoController::class, 'buscarPorCi']);

    /*
    |--------------------------------------------------------------------------
    | 3. RUTAS COMPARTIDAS (Directiva, Socio y Alumno)
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:Directiva,Socio/Instructor')->group(function () {
        Route::get('/inscripciones', [InscripcionController::class, 'index']);
    });

    /*
    |----------------------------------------------------------------------
    | 4. RUTAS COMPARTIDAS (Directiva y Socio/Instructor)
    |----------------------------------------------------------------------
    */
    Route::middleware('role:Directiva,Socio/Instructor')->group(function () {
        Route::get('/ferias', [FeriaController::class, 'index']);
        Route::get('/alumnos', [AlumnoController::class, 'index']);
        Route::get('/alumnos/{id}/historial', [AlumnoController::class, 'historial']);
        Route::get('/alumnos/{id}/recibo', [AlumnoController::class, 'recibo']);

        // Listados
        Route::get('/cursos', [CursoController::class, 'index']);
        Route::get('/productos', [ProductoController::class, 'index']);
        Route::get('/ventas', [VentaController::class, 'index']);
        Route::get('/pagos-socios', [PagoSocioController::class, 'index']);

        // Ver alumnos de un curso
        Route::get('/cursos/{id}/alumnos', [CursoController::class, 'showAlumnos']);

        // Perfil del Socio
        Route::get('/mi-perfil-socio', [PerfilController::class, 'socio']);
        Route::put('/mi-perfil-socio', [PerfilController::class, 'updateSocio']);
        Route::put('/mi-perfil-socio/password', [PerfilController::class, 'updatePassword']);
    });

    /*
    |----------------------------------------------------------------------
    | 5. RUTAS OPERATIVAS (Solo Directiva)
    |----------------------------------------------------------------------
    */
    Route::middleware('role:Directiva')->group(function () {
        Route::get('/alumnos/inscribir', [AlumnoController::class, 'create']);
        // (rutas de búsqueda separada eliminadas: el buscador está integrado en el formulario de inscripción)
        Route::post('/alumnos/inscribir', [AlumnoController::class, 'store']);
        Route::get('/alumnos/{id}/editar', [AlumnoController::class, 'edit']);
        Route::put('/alumnos/{id}', [AlumnoController::class, 'update']);
        Route::get('/inscripciones/crear/{id_horario_curso}', [InscripcionController::class, 'create']);
        Route::get('/inscripciones/{id}/recibo', [InscripcionController::class, 'descargarRecibo']);
        Route::post('/inscripciones', [InscripcionController::class, 'store']);
        Route::post('/inscripciones/{id}/confirmar', [InscripcionController::class, 'confirmar']);
        
        // --- Cursos ---
        Route::get('/cursos/crear', [CursoController::class, 'create']);
        Route::post('/cursos', [CursoController::class, 'store']);
        Route::get('/cursos/{id}/resumen', [CursoController::class, 'resumen']);
        Route::get('/cursos/{id}/resumen-pdf', [CursoController::class, 'resumenPdf']);
        Route::post('/cursos/{id}/cerrar', [CursoController::class, 'cerrar']);
        Route::post('/cursos/{id}/reabrir', [CursoController::class, 'reabrir']);
        Route::get('/cursos/{id}/editar', [CursoController::class, 'edit']);
        Route::get('/cursos/{id}/edit', [CursoController::class, 'edit']); // Fallback
        Route::put('/cursos/{id}', [CursoController::class, 'update']);
        Route::delete('/cursos/{id}', [CursoController::class, 'destroy']);

        // --- Productos ---
        Route::get('/productos/crear', [ProductoController::class, 'create']);
        Route::post('/productos', [ProductoController::class, 'store']);
        Route::get('/productos/{id}/editar', [ProductoController::class, 'edit']);
        Route::get('/productos/{id}/edit', [ProductoController::class, 'edit']); // Fallback
        Route::put('/productos/{id}', [ProductoController::class, 'update']);
        Route::post('/productos/{id}/stock', [ProductoController::class, 'addStock']);
        Route::delete('/productos/{id}', [ProductoController::class, 'destroy']);

        // --- Ventas ---
        Route::get('/ventas/crear', [VentaController::class, 'create']);
        Route::get('/ventas/{id_venta}/recibo', [VentaController::class, 'descargarRecibo']);
        Route::post('/ventas', [VentaController::class, 'store']);
        Route::post('/ventas/{id_venta}/confirmar-pago', [VentaController::class, 'confirmarPago']);

        // --- Categorías ---
        Route::get('/categorias', [CategoriaController::class, 'index']);
        Route::get('/categorias/crear', [CategoriaController::class, 'create']);
        Route::post('/categorias', [CategoriaController::class, 'store']);
        Route::get('/categorias/{id}/editar', [CategoriaController::class, 'edit']);
        Route::get('/categorias/{id}/edit', [CategoriaController::class, 'edit']); // Fallback
        Route::put('/categorias/{id}', [CategoriaController::class, 'update']);
        Route::delete('/categorias/{id}', [CategoriaController::class, 'destroy']);

        // --- Ferias ---
        Route::get('/ferias/crear', [FeriaController::class, 'create']); 
        Route::get('/ferias/create', [FeriaController::class, 'create']); // Fallback
        Route::post('/ferias', [FeriaController::class, 'store']);
        Route::get('/ferias/{id_feria}/resumen', [FeriaController::class, 'resumen']);
        Route::get('/ferias/{id_feria}/resumen-pdf', [FeriaController::class, 'resumenPdf']);
        Route::get('/ferias/{id_feria}/participantes', [FeriaController::class, 'participantes']);
        Route::post('/ferias/{id_feria}/participantes', [FeriaController::class, 'agregarParticipante']);
        Route::put('/ferias/{id_feria}/participantes/{id_socio}', [FeriaController::class, 'actualizarEstadoParticipante']);
        Route::get('/ferias/{id}/editar', [FeriaController::class, 'edit']);
        Route::get('/ferias/{id}/edit', [FeriaController::class, 'edit']); // Fallback
        Route::put('/ferias/{id}', [FeriaController::class, 'update']);
        Route::delete('/ferias/{id}', [FeriaController::class, 'destroy']);

        // --- Gestión de Socios ---
        Route::get('/socios', [SocioController::class, 'index']);
        Route::get('/socios/crear', [SocioController::class, 'create']);
        Route::post('/socios', [SocioController::class, 'store']);
        Route::post('/socios/{id_socio}/confirmar-pendientes', [SocioController::class, 'confirmarPendientes']);
        Route::get('/socios/{id}/pago-mensual', [SocioController::class, 'createPagoMensual']);
        Route::post('/socios/{id}/pago-mensual', [SocioController::class, 'storePagoMensual']);
        Route::get('/socios/{id}/historial', [SocioController::class, 'historial']);
        Route::get('/socios/lotes/{id_lote_pago}/recibo', [SocioController::class, 'descargarRecibo']);
        Route::get('/socios/cuotas/{id_cuota}/recibo', [SocioController::class, 'descargarRecibo']);
        
        // Confirmar pago de cuota (QR pendiente)
        Route::post('/socios/confirmar-pago/{id_cuota}', [SocioController::class, 'confirmarPago']);
        
        // --- Pagos a Socios ---
        Route::get('/pagos-socios/crear/{id_usuario_socio}', [PagoSocioController::class, 'create']);
        Route::post('/pagos-socios/crear/{id_usuario_socio}', [PagoSocioController::class, 'store']);
        Route::post('/pagos-socios/{id}/anular', [PagoSocioController::class, 'anular']);
        Route::get('/pagos-socios/{id}/recibo', [PagoSocioController::class, 'descargarRecibo']);

        // --- Reportes ---
        Route::get('/reportes', [ReporteController::class, 'index']);
        Route::get('/reportes/pdf', [ReporteController::class, 'exportPdf']);
        Route::get('/reportes/excel', [ReporteController::class, 'exportCsv']);
    });

});

Route::middleware(['auth', 'role:Socio/Instructor'])
    ->post('/perfil/socio/feria/{id}', [PerfilController::class, 'solicitarParticipacionFeria']);