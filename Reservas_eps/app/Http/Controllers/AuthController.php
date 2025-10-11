<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Registrar un nuevo usuario
     */
    public function registrar(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role'     => 'string|in:Administrador,Recepcionista,Medico,Paciente',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        // Redirigir a controladores específicos según el rol
        $role = $request->role;
        
        if ($role === 'Recepcionista') {
            $recepcionistaController = new \App\Http\Controllers\RecepcionistasController();
            $recepcionistaData = [
                'Nombre' => $request->name,
                'Apellido' => $request->apellido ?? '',
                'Turno' => $request->turno ?? 'Mañana',
                'Telefono' => $request->telefono ?? '',
                'Email' => $request->email,
                'Password' => $request->password,
            ];
            $newRequest = new Request($recepcionistaData);
            return $recepcionistaController->store($newRequest);
        }
        
        if ($role === 'Medico') {
            $medicoController = new \App\Http\Controllers\MedicosController();
            $medicoData = [
                'Nombre' => $request->name,
                'Apellido' => $request->apellido ?? '',
                'Documento' => $request->documento ?? '',
                'Telefono' => $request->telefono ?? '',
                'Email' => $request->email,
                'Password' => $request->password,
                'idConsultorio' => $request->idConsultorio ?? 1, // valor por defecto
                'idEspecialidad' => $request->idEspecialidad ?? 1, // valor por defecto
            ];
            $newRequest = new Request($medicoData);
            return $medicoController->store($newRequest);
        }
        
        if ($role === 'Paciente') {
            $pacienteController = new \App\Http\Controllers\PacientesController();
            $pacienteData = [
                'Nombre' => $request->name,
                'Apellido' => $request->apellido ?? '',
                'Documento' => $request->documento ?? '',
                'Telefono' => $request->telefono ?? '',
                'Email' => $request->email,
                'Fecha_nacimiento' => $request->fechaNacimiento ?? '1990-01-01',
                'Genero' => $request->genero ?? 'M', // M o F según enum
                'RH' => $request->rh ?? 'O+',
                'Nacionalidad' => $request->nacionalidad ?? 'Colombiana',
                'Password' => $request->password,
            ];
            $newRequest = new Request($pacienteData);
            return $pacienteController->store($newRequest);
        }

        // Para Administrador o si no se especifica rol, crear solo en users
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role ?? 'Paciente',
        ]);

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Usuario registrado correctamente',
            'user'    => $user,
            'token'   => $token,
        ], 201);
    }

    /**
     * Iniciar sesión
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'    => 'required|string',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'success' => false,
                'message' => 'Credenciales inválidas',
            ], 401);
        }

        $user  = User::where('email', $request->email)->first();
        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Inicio de sesión exitoso',
            'user'    => $user,
            'token'   => $token,
        ]);
    }

    /**
     * Cerrar sesión
     */
    public function logout(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'No autenticado',
            ], 401);
        }

        $user->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => $user->name . ' ha cerrado sesión correctamente',
        ]);
    }

    /**
     * Obtener datos del usuario autenticado
     */
    public function me(Request $request)
    {
        return response()->json([
            'success' => true,
            'user'    => $request->user(),
        ]);
    }
}
