<?php

namespace App\Http\Controllers;

use App\Models\Recepcionistas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class RecepcionistasController extends Controller
{
    public function index()
    {
        $recepcionistas = Recepcionistas::all();
        return response()->json($recepcionistas);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'Nombre'   => 'required|string|max:255',
            'Apellido' => 'required|string|max:255',
            'Turno'    => 'required|string|max:50',
            'Telefono' => 'required|string|max:20',
            'Email'    => 'required|string|email|unique:recepcionistas,Email',
            'Password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $data = $validator->validated();
        $data['Password'] = Hash::make($data['Password']);

        $recepcionista = Recepcionistas::create($data);
        return response()->json($recepcionista, 201);
    }

    public function show(string $id)
    {
        $recepcionista = Recepcionistas::with('citas')->find($id);

        if (!$recepcionista) {
            return response()->json(['message' => 'Recepcionista no encontrado'], 404);
        }

        return response()->json($recepcionista);
    }

    public function update(Request $request, string $id)
    {
        $recepcionista = Recepcionistas::find($id);

        if (!$recepcionista) {
            return response()->json(['message' => 'Recepcionista no encontrado para editar'], 404);
        }

        $validator = Validator::make($request->all(), [
            'Nombre'   => 'string|max:255',
            'Apellido' => 'string|max:255',
            'Turno'    => 'string|max:50',
            'Telefono' => 'string|max:20',
            'Email'    => 'string|email|max:255|unique:recepcionistas,Email,' . $id,
            'Password' => 'string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $data = $validator->validated();
        if (isset($data['Password'])) {
            $data['Password'] = Hash::make($data['Password']);
        }

        $recepcionista->update($data);
        return response()->json($recepcionista);
    }

    public function destroy(string $id)
    {
        $recepcionista = Recepcionistas::find($id);

        if (!$recepcionista) {
            return response()->json(['message' => 'Recepcionista no encontrado para eliminar'], 404);
        }

        $recepcionista->delete();
        return response()->json(['message' => 'Recepcionista eliminado con éxito']);
    }
}
