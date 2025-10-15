<?php

namespace App\Http\Controllers;

use App\Models\Medicos;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class MedicosController extends Controller
{
    public function index()
    {
        // Listar todos los médicos con sus relaciones
        $medicos = Medicos::with('especialidad', 'consultorio')->get();
        return response()->json($medicos);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'Nombre'          => 'required|string|max:255',
            'Apellido'        => 'required|string|max:255',
            'Documento'       => 'required|string|max:50|unique:medicos',
            'Telefono'        => 'required|string|max:20',
            'Email'           => 'required|string|email|max:255|unique:medicos|unique:users,email',
            'Password'        => 'required|string|min:6',
            'idConsultorio'  => 'required|exists:consultorios,id',
            'idEspecialidad' => 'required|exists:especialidades,id',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $data = $validator->validated();
        $hashedPassword = Hash::make($data['Password']);

        DB::beginTransaction();
        try {
            // Crear usuario en la tabla users
            $user = User::create([
                'name' => $data['Nombre'] . ' ' . $data['Apellido'],
                'email' => $data['Email'],
                'password' => $hashedPassword,
                'role' => 'Medico'
            ]);

            // Crear médico en la tabla medicos
            $data['Password'] = $hashedPassword;
            $medico = Medicos::create($data);

            // Crear token para el usuario recién creado
            $token = $user->createToken('api-token')->plainTextToken;

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Médico registrado correctamente',
                'user' => $user,
                'token' => $token,
                'medico' => $medico
            ], 201);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['message' => 'Error al crear médico: ' . $e->getMessage()], 500);
        }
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
            'idConsultorio'   => 'exists:consultorios,id',
            'idEspecialidad'  => 'exists:especialidades,id',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $data = $validator->validated();
        if (isset($data['Password'])) {
            $data['Password'] = Hash::make($data['Password']);
        }
        $medico->update($data);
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
