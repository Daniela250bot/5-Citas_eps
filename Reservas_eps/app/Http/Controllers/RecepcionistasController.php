<?php

namespace App\Http\Controllers;

use App\Models\Recepcionistas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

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
            'Email'    => 'required|string|email|unique:Recepcionistas,Email|unique:users,email',
            'Password' => 'required|string|min:6',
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
                'role' => 'Recepcionista'
            ]);

            // Crear recepcionista en la tabla recepcionistas
            $data['Password'] = $hashedPassword;
            $recepcionista = Recepcionistas::create($data);

            // Crear token para el usuario recién creado
            $token = $user->createToken('api-token')->plainTextToken;

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Recepcionista registrado correctamente',
                'user' => $user,
                'token' => $token,
                'recepcionista' => $recepcionista
            ], 201);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['message' => 'Error al crear recepcionista: ' . $e->getMessage()], 500);
        }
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
            'Email'    => 'string|email|max:255|unique:Recepcionistas,Email,' . $id . '|unique:users,email,' . $id,
            'Password' => 'string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $data = $validator->validated();
        $hashedPassword = null;
        if (isset($data['Password'])) {
            $hashedPassword = Hash::make($data['Password']);
            $data['Password'] = $hashedPassword;
        }

        DB::beginTransaction();
        try {
            // Actualizar recepcionista
            $recepcionista->update($data);

            // Actualizar usuario correspondiente
            $user = User::where('email', $recepcionista->Email)->first();
            if ($user) {
                $userData = [];
                if (isset($data['Nombre']) || isset($data['Apellido'])) {
                    $nombre = $data['Nombre'] ?? $recepcionista->Nombre;
                    $apellido = $data['Apellido'] ?? $recepcionista->Apellido;
                    $userData['name'] = $nombre . ' ' . $apellido;
                }
                if (isset($data['Email'])) {
                    $userData['email'] = $data['Email'];
                }
                if ($hashedPassword) {
                    $userData['password'] = $hashedPassword;
                }
                
                if (!empty($userData)) {
                    $user->update($userData);
                }
            }

            DB::commit();
            return response()->json($recepcionista);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['message' => 'Error al actualizar recepcionista: ' . $e->getMessage()], 500);
        }
    }

    public function destroy(string $id)
    {
        $recepcionista = Recepcionistas::find($id);

        if (!$recepcionista) {
            return response()->json(['message' => 'Recepcionista no encontrado para eliminar'], 404);
        }

        DB::beginTransaction();
        try {
            // Eliminar usuario correspondiente
            $user = User::where('email', $recepcionista->Email)->first();
            if ($user) {
                $user->delete();
            }

            // Eliminar recepcionista
            $recepcionista->delete();

            DB::commit();
            return response()->json(['message' => 'Recepcionista eliminado con éxito']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['message' => 'Error al eliminar recepcionista: ' . $e->getMessage()], 500);
        }
    }
}
