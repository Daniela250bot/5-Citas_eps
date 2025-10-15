<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PacientesController;
use App\Http\Controllers\MedicosController;
use App\Http\Controllers\RecepcionistasController;
use App\Http\Controllers\CitasController;
use App\Http\Controllers\EspecialidadesController;
use App\Http\Controllers\ConsultoriosController;
use App\Http\Middleware\RoleMiddleware;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

/*
 Rutas de Autenticación
*/
Route::post('registrar', [AuthController::class, 'registrar']);
Route::post('login', [AuthController::class, 'login']);

// Rutas protegidas por token Sanctum
Route::group(['middleware' => 'auth:sanctum'], function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);

    /*
     Rutas exclusivas de ADMIN
    */
    Route::group(['middleware' => RoleMiddleware::class . ':Administrador'], function () {
        // Recepcionistas
        Route::post("crearRecepcionista", [RecepcionistasController::class, "store"]);
        Route::delete("eliminarRecepcionista/{id}", [RecepcionistasController::class, "destroy"]);

    });

    /*
     Rutas para ADMIN y RECEPCIONISTA
    */
    Route::group(['middleware' => RoleMiddleware::class . ':Administrador|Recepcionista'], function () {
        // Pacientes
        Route::post("crearPaciente", [PacientesController::class, "store"]);

        // Médicos
        Route::post("crearMedico", [MedicosController::class, "store"]);
        Route::put("actualizarMedico/{id}", [MedicosController::class, "update"]);
        Route::delete("eliminarMedico/{id}", [MedicosController::class, "destroy"]);

        // Consultorios
        Route::post("crearConsultorio", [ConsultoriosController::class, "store"]);
        Route::delete("eliminarConsultorio/{id}", [ConsultoriosController::class, "destroy"]);

        // Especialidades
        Route::post("crearEspecialidad", [EspecialidadesController::class, "store"]);
        Route::put("actualizarEspecialidad/{id}", [EspecialidadesController::class, "update"]);
        Route::delete("eliminarEspecialidad/{id}", [EspecialidadesController::class, "destroy"]);

        // Citas
        Route::post("crearCita", [CitasController::class, "store"]);
    });

    /*
     Rutas accesibles a usuarios autenticados (pacientes, médicos, recepcionistas)
    */
    // Pacientes
    Route::get("listarPacientes", [PacientesController::class, "index"]);
    Route::get("paciente/{id}", [PacientesController::class, "show"]);
    Route::put("actualizarPaciente/{id}", [PacientesController::class, "update"]);
    Route::delete("eliminarPaciente/{id}", [PacientesController::class, "destroy"]);

    // Médicos
    Route::get("listarMedicos", [MedicosController::class, "index"]);
    Route::get("medico/{id}", [MedicosController::class, "show"]);

    // Recepcionistas
    Route::get("listarRecepcionistas", [RecepcionistasController::class, "index"]);
    Route::get("mostrarRecepcionista/{id}", [RecepcionistasController::class, "show"]);
    Route::put("actualizarRecepcionista/{id}", [RecepcionistasController::class, "update"]);

    // Especialidades
    Route::get("listarEspecialidades", [EspecialidadesController::class, "index"]);
    Route::get("especialidad/{id}", [EspecialidadesController::class, "show"]);
    Route::put("actualizarEspecialidad/{id}", [EspecialidadesController::class, "update"]);

    // Consultorios
    Route::get("listarConsultorios", [ConsultoriosController::class, "index"]);
    Route::get("consultorio/{id}", [ConsultoriosController::class, "show"]);
    Route::put("actualizarConsultorio/{id}", [ConsultoriosController::class, "update"]);

    // Citas
    Route::get("listarCitas", [CitasController::class, "index"]);
    Route::get("cita/{id}", [CitasController::class, "show"]);
    
    // Admin, Recepcionista y Médico pueden actualizar y eliminar citas
    Route::group(['middleware' => RoleMiddleware::class . ':Administrador|Recepcionista|Medico'], function () {
        Route::put("actualizarCita/{id}", [CitasController::class, "update"]);
        Route::delete("eliminarCita/{id}", [CitasController::class, "destroy"]);
    });
});
