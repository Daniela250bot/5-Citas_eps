<?php

namespace App\Http\Controllers;

use App\Models\Citas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CitasController extends Controller
{
    public function index()
    {
        // Listar todas las citas con sus relaciones
        $citas = Citas::with(['paciente', 'medico', 'recepcionista'])->get();
        return response()->json($citas);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'idPaciente'      => 'required|integer|exists:pacientes,id',
            'idMedico'        => 'required|integer|exists:medicos,id',
            'idResepcionista' => 'required|integer|exists:recepcionistas,id',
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
        $cita = Citas::with(['paciente', 'medico', 'recepcionista'])->find($id);

        if (!$cita) {
            return response()->json(['message' => 'Cita no encontrada'], 404);
        }

        return response()->json($cita);
    }

    public function update(Request $request, string $id)
    {
        $cita = Citas::find($id);

        if (!$cita) {
            return response()->json(['message' => 'Cita no encontrada para editar'], 404);
        }

        $validator = Validator::make($request->all(), [
            'idPaciente'      => 'integer|exists:pacientes,id',
            'idMedico'        => 'integer|exists:medicos,id',
            'idResepcionista' => 'integer|exists:recepcionistas,id',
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
        $cita = Citas::find($id);

        if (!$cita) {
            return response()->json(['message' => 'Cita no encontrada para eliminar'], 404);
        }

        $cita->delete();
        return response()->json(['message' => 'Cita eliminada con éxito']);
    }
}