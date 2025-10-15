<?php

namespace App\Http\Controllers;

use App\Models\Consultorios;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ConsultoriosController extends Controller
{
    public function index()
    {
        // Listar todos los consultorios con sus médicos relacionados
        $consultorios = Consultorios::with('medicos')->get();
        return response()->json($consultorios);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'Nombre'    => 'required|string|max:255',
            'Direccion' => 'required|string|max:255',
            'Ciudad'    => 'required|string|max:100',
            'Telefono'  => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $consultorio = Consultorios::create($validator->validated());
        return response()->json($consultorio, 201);
    }

    public function show(string $id)
    {
        $consultorio = Consultorios::with('medicos')->find($id);

        if (!$consultorio) {
            return response()->json(['message' => 'Consultorio no encontrado'], 404);
        }

        return response()->json($consultorio);
    }

    public function update(Request $request, string $id)
    {
        $consultorio = Consultorios::find($id);

        if (!$consultorio) {
            return response()->json(['message' => 'Consultorio no encontrado para editar'], 404);
        }

        $validator = Validator::make($request->all(), [
            'Nombre'    => 'string|max:255',
            'Direccion' => 'string|max:255',
            'Ciudad'    => 'string|max:100',
            'Telefono'  => 'string|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $consultorio->update($validator->validated());
        return response()->json($consultorio);
    }

    public function destroy(string $id)
    {
        $consultorio = Consultorios::find($id);

        if (!$consultorio) {
            return response()->json(['message' => 'Consultorio no encontrado para eliminar'], 404);
        }

        $consultorio->delete();
        return response()->json(['message' => 'Consultorio eliminado con éxito']);
    }
}
