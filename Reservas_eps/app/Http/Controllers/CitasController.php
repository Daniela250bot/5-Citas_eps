<?php

namespace App\Http\Controllers;

use App\Models\Citas;
use App\Models\Pacientes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class CitasController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'Paciente') {
            // Buscar el paciente por email
            $paciente = Pacientes::where('Email', $user->email)->first();
            if ($paciente) {
                $citas = Citas::with(['paciente', 'medico', 'recepcionista'])->where('idPaciente', $paciente->id)->get();
            } else {
                $citas = collect(); // Colección vacía si no se encuentra el paciente
            }
        } elseif ($user->role === 'Medico') {
            // Buscar el médico por email
            $medico = \App\Models\Medicos::where('Email', $user->email)->first();
            if ($medico) {
                $citas = Citas::with(['paciente', 'medico', 'recepcionista'])->where('idMedico', $medico->id)->get();
            } else {
                $citas = collect(); // Colección vacía si no se encuentra el médico
            }
        } else {
            // Para Administradores y Recepcionistas, listar todas las citas
            $citas = Citas::with(['paciente', 'medico', 'recepcionista'])->get();
        }

        return response()->json($citas);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        
        // Los médicos no pueden crear citas
        if ($user->role === 'Medico') {
            return response()->json(['message' => 'Los médicos no pueden crear citas'], 403);
        }

        $validator = Validator::make($request->all(), [
            'idPaciente'      => 'required|integer|exists:pacientes,id',
            'idMedico'        => 'required|integer|exists:medicos,id',
            'idResepcionista' => 'required|integer|exists:Recepcionistas,id',
            'Fecha_cita'      => 'required|date',
            'Hora'            => 'required|string',
            'Estado'          => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $cita = Citas::create($validator->validated());
        return response()->json($cita, 201);
    }

    public function show(string $id)
    {
        $user = Auth::user();
        $cita = Citas::with(['paciente', 'medico', 'recepcionista'])->find($id);

        if (!$cita) {
            return response()->json(['message' => 'Cita no encontrada'], 404);
        }

        // Si es paciente, solo puede ver sus propias citas
        if ($user->role === 'Paciente') {
            $paciente = Pacientes::where('Email', $user->email)->first();
            if (!$paciente || $cita->idPaciente !== $paciente->id) {
                return response()->json(['message' => 'No tienes permisos para ver esta cita'], 403);
            }
        }
        // Si es médico, solo puede ver sus propias citas
        elseif ($user->role === 'Medico') {
            $medico = \App\Models\Medicos::where('Email', $user->email)->first();
            if (!$medico || $cita->idMedico !== $medico->id) {
                return response()->json(['message' => 'No tienes permisos para ver esta cita'], 403);
            }
        }

        return response()->json($cita);
    }

    public function update(Request $request, string $id)
    {
        $user = Auth::user();
        
        // Los pacientes no pueden editar citas
        if ($user->role === 'Paciente') {
            return response()->json(['message' => 'Los pacientes no pueden editar citas'], 403);
        }

        $cita = Citas::find($id);

        if (!$cita) {
            return response()->json(['message' => 'Cita no encontrada para editar'], 404);
        }

        // Si es médico, solo puede editar sus propias citas
        if ($user->role === 'Medico') {
            $medico = \App\Models\Medicos::where('Email', $user->email)->first();
            if (!$medico || $cita->idMedico !== $medico->id) {
                return response()->json(['message' => 'Solo puedes editar tus propias citas'], 403);
            }
        }

        $validator = Validator::make($request->all(), [
            'idPaciente'      => 'integer|exists:pacientes,id',
            'idMedico'        => 'integer|exists:medicos,id',
            'idResepcionista' => 'integer|exists:Recepcionistas,id',
            'Fecha_cita'      => 'date',
            'Hora'            => 'string',
            'Estado'          => 'string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $cita->update($validator->validated());
        return response()->json($cita);
    }

    public function destroy(string $id)
    {
        $user = Auth::user();
        
        // Los pacientes no pueden eliminar citas
        if ($user->role === 'Paciente') {
            return response()->json(['message' => 'Los pacientes no pueden eliminar citas'], 403);
        }

        $cita = Citas::find($id);

        if (!$cita) {
            return response()->json(['message' => 'Cita no encontrada para eliminar'], 404);
        }

        // Si es médico, solo puede eliminar sus propias citas
        if ($user->role === 'Medico') {
            $medico = \App\Models\Medicos::where('Email', $user->email)->first();
            if (!$medico || $cita->idMedico !== $medico->id) {
                return response()->json(['message' => 'Solo puedes eliminar tus propias citas'], 403);
            }
        }

        $cita->delete();
        return response()->json(['message' => 'Cita eliminada con éxito']);
    }
}