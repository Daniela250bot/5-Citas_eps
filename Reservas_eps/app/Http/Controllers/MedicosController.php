<?php

namespace App\Http\Controllers;

use App\Models\Medicos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MedicosController extends Controller
{
    public function index()
    {
        // Listar todos los médicos con sus relaciones
        $medicos = Medicos::all();
        return response()->json($medicos);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'Nombre'          => 'required|string|max:255',
            'Apellido'        => 'required|string|max:255',
            'Documento'       => 'required|string|max:50|unique:medicos',
            'Telefono'        => 'required|string|max:20',
            'Email'           => 'required|string|email|max:255|unique:medicos',
            'Password'        => 'required|string|min:6',
            'idConsultorio'  => 'required|exists:consultorios,id',
            'idEspecialidad' => 'required|exists:especialidades,id',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $medico = Medicos::create($validator->validated());
        return response()->json($medico, 201);
    }

    public function show(string $id)
    {
        $medico = Medicos::with(['consultorio', 'especialidad', 'citas'])->find($id);

        if (!$medico) {
            return response()->json(['message' => 'Médico no encontrado'], 404);
        }

        return response()->json($medico);
    }

    public function update(Request $request, string $id)
    {
        $medico = Medicos::find($id);

        if (!$medico) {
            return response()->json(['message' => 'Médico no encontrado para editar'], 404);
        }

        $validator = Validator::make($request->all(), [
            'Nombre'          => 'string|max:255',
            'Apellido'        => 'string|max:255',
            'Documento'       => 'string|max:50|unique:medicos,Documento,' . $id,
            'Telefono'        => 'string|max:20',
            'Email'           => 'string|email|max:255|unique:medicos,Email,' . $id,
            'Password'        => 'string|min:6',
            'id_consultorio'  => 'exists:consultorios,id',
            'id_especialidad' => 'exists:especialidades,id',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $medico->update($validator->validated());
        return response()->json($medico);
    }

    public function destroy(string $id)
    {
        $medico = Medicos::find($id);

        if (!$medico) {
            return response()->json(['message' => 'Médico no encontrado para eliminar'], 404);
        }

        $medico->delete();
        return response()->json(['message' => 'Médico eliminado con éxito']);
    }
}
