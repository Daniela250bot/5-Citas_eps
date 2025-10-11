<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Recepcionistas;
use App\Models\Medicos;
use App\Models\Pacientes;
use Illuminate\Support\Facades\DB;

class MigrateExistingUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrate:existing-users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migra usuarios existentes de la tabla users a sus tablas específicas según su rol';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Iniciando migración de usuarios existentes...');

        DB::beginTransaction();
        try {
            // Migrar Recepcionistas
            $recepcionistas = User::where('role', 'Recepcionista')->get();
            foreach ($recepcionistas as $user) {
                $existeRecepcionista = Recepcionistas::where('Email', $user->email)->first();
                if (!$existeRecepcionista) {
                    $nombres = explode(' ', $user->name, 2);
                    Recepcionistas::create([
                        'Nombre' => $nombres[0] ?? $user->name,
                        'Apellido' => $nombres[1] ?? '',
                        'Turno' => 'Mañana', // valor por defecto
                        'Telefono' => '', // valor por defecto
                        'Email' => $user->email,
                        'Password' => $user->password, // ya está hasheada
                    ]);
                    $this->info("Recepcionista migrado: {$user->email}");
                }
            }

            // Migrar Médicos
            $medicos = User::where('role', 'Medico')->get();
            foreach ($medicos as $user) {
                $existeMedico = Medicos::where('Email', $user->email)->first();
                if (!$existeMedico) {
                    $nombres = explode(' ', $user->name, 2);
                    Medicos::create([
                        'Nombre' => $nombres[0] ?? $user->name,
                        'Apellido' => $nombres[1] ?? '',
                        'Documento' => '', // valor por defecto
                        'Telefono' => '', // valor por defecto
                        'Email' => $user->email,
                        'Password' => $user->password, // ya está hasheada
                        'idConsultorio' => 1, // valor por defecto (debe existir)
                        'idEspecialidad' => 1, // valor por defecto (debe existir)
                    ]);
                    $this->info("Médico migrado: {$user->email}");
                }
            }

            // Migrar Pacientes
            $pacientes = User::where('role', 'Paciente')->get();
            foreach ($pacientes as $user) {
                $existePaciente = Pacientes::where('Email', $user->email)->first();
                if (!$existePaciente) {
                    $nombres = explode(' ', $user->name, 2);
                    Pacientes::create([
                        'Nombre' => $nombres[0] ?? $user->name,
                        'Apellido' => $nombres[1] ?? '',
                        'Documento' => '', // valor por defecto
                        'Telefono' => '', // valor por defecto
                        'Email' => $user->email,
                        'Fecha_nacimiento' => '1990-01-01', // valor por defecto
                        'Genero' => 'M', // valor por defecto (M o F según enum)
                        'RH' => 'O+', // valor por defecto
                        'Nacionalidad' => 'Colombiana', // valor por defecto
                        'Password' => $user->password, // ya está hasheada
                    ]);
                    $this->info("Paciente migrado: {$user->email}");
                }
            }

            DB::commit();
            $this->info('✅ Migración completada exitosamente!');
            
        } catch (\Exception $e) {
            DB::rollback();
            $this->error('❌ Error durante la migración: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
