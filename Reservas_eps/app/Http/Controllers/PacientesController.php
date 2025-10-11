<?php

namespace App\Http\Controllers;

use App\Models\Pacientes;
use App\Models\Citas;
use App\Models\Medicos;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PacientesController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'Medico') {
            // Buscar el médico por email
            $medico = Medicos::where('Email', $user->email)->first();
            if ($medico) {
                // Obtener solo los pacientes que tienen citas con este médico
                $pacientesIds = Citas::where('idMedico', $medico->id)
                    ->distinct()
                    ->pluck('idPaciente');
                $pacientes = Pacientes::whereIn('id', $pacientesIds)->get();
            } else {
                $pacientes = collect(); // Colección vacía si no se encuentra el médico
            }
        } else {
            // Para otros roles (Admin, Recepcionista), listar todos los pacientes
            $pacientes = Pacientes::all();
        }

        return response()->json($pacientes);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'Nombre'=> 'required|string',
            'Apellido'=> 'required|string',
            'Documento'=> 'required|string',
            'Telefono'=> 'required|string',
            'Email'=> 'required|string|email|unique:pacientes,Email|unique:users,email',
            'Fecha_nacimiento'=> 'required|date',
            'Genero'=> 'required|string',
            'RH'=> 'required|string',
            'Nacionalidad'=> 'required|string',
            'Password'=> 'required|string|min:6',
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
                'role' => 'Paciente'
            ]);

            // Crear paciente en la tabla pacientes
            $data['Password'] = $hashedPassword;
            $pacientes = Pacientes::create($data);

            // Crear token para el usuario recién creado
            $token = $user->createToken('api-token')->plainTextToken;

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Paciente registrado correctamente',
                'user' => $user,
                'token' => $token,
                'paciente' => $pacientes
            ], 201);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['message' => 'Error al crear paciente: ' . $e->getMessage()], 500);
        }
    }

    public function show(string $id)
    {
        $user = Auth::user();
        $pacientes = Pacientes::find($id);

        if (!$pacientes) {
            return response()->json(['message'=> 'Paciente no encontrado'], 404);
        }

        // Si es médico, solo puede ver pacientes que tienen citas con él
        if ($user->role === 'Medico') {
            $medico = Medicos::where('Email', $user->email)->first();
            if ($medico) {
                $tieneCita = Citas::where('idMedico', $medico->id)
                    ->where('idPaciente', $id)
                    ->exists();
                
                if (!$tieneCita) {
                    return response()->json(['message' => 'No tienes permisos para ver este paciente'], 403);
                }
            } else {
                return response()->json(['message' => 'Médico no encontrado'], 404);
            }
        }

        return response()->json($pacientes);
    }

    public function update(Request $request, string $id)
    {
        $pacientes = Pacientes::find($id);

        if (!$pacientes) {
            return response()->json(['message'=> 'Paciente no encontrado para editar'], 404);
        }

        $validator = Validator::make($request->all(), [
            'Nombre'=> 'string',
            'Apellido'=> 'string',
            'Documento'=> 'string',
            'Telefono'=> 'string',
            'Email'=> 'string',
            'Fecha_nacimiento'=> 'date',
            'Genero'=> 'string',
            'RH'=> 'string',
            'Nacionalidad'=> 'string',
            'Password'=> 'string',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $data = $validator->validated();
        if (isset($data['Password'])) {
            $data['Password'] = Hash::make($data['Password']);
        }
        $pacientes->update($data);
        return response()->json($pacientes);
    }

    public function destroy(string $id)
    {
        $pacientes = Pacientes::find($id);

        if (!$pacientes) {
            return response()->json(['message'=> 'Paciente no encontrado para eliminar'], 404);
        }

        $pacientes->delete();
        return response()->json(['message' => 'Paciente eliminado con éxito']);
    }
}
