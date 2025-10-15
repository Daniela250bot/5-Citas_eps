<?php

namespace App\Http\Controllers;

use App\Models\Especialidades;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EspecialidadesController extends Controller
{
    public function index()
    {
        // Listar todas las especialidades con sus médicos relacionados
        $especialidades = Especialidades::with('medicos')->get();
        return response()->json($especialidades);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'Nombre'      => 'required|string|max:255',
            'Descripcion' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $especialidad = Especialidades::create($validator->validated());
        return response()->json($especialidad, 201);
    }

    public function show(string $id)
    {
        $especialidad = Especialidades::with('medicos')->find($id);

        if (!$especialidad) {
            return response()->json(['message' => 'Especialidad no encontrada'], 404);
        }

        return response()->json($especialidad);
    }

    public function update(Request $request, string $id)
    {
        $especialidad = Especialidades::find($id);

        if (!$especialidad) {
            return response()->json(['message' => 'Especialidad no encontrada para editar'], 404);
        }

        $validator = Validator::make($request->all(), [
            'Nombre'      => 'string|max:255',
            'Descripcion' => 'string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $especialidad->update($validator->validated());
        return response()->json($especialidad);
    }

    public function destroy(string $id)
    {
        $especialidad = Especialidades::find($id);

        if (!$especialidad) {
            return response()->json(['message' => 'Especialidad no encontrada para eliminar'], 404);
        }

        $especialidad->delete();
        return response()->json(['message' => 'Especialidad eliminada con éxito']);
    }
}
