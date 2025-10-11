<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Recepcionistas;
use App\Models\Medicos;
use App\Models\Pacientes;
use Illuminate\Support\Facades\DB;

class UpdateUserRoles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:user-roles';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Actualiza los roles de los usuarios en la tabla users basándose en las tablas específicas';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Actualizando roles de usuarios...');

        // Actualizar roles para Médicos
        $medicos = Medicos::all();
        foreach ($medicos as $medico) {
            User::where('email', $medico->Email)->update(['role' => 'Medico']);
            $this->info("Rol actualizado para médico: {$medico->Email}");
        }

        // Actualizar roles para Recepcionistas
        $recepcionistas = Recepcionistas::all();
        foreach ($recepcionistas as $recepcionista) {
            User::where('email', $recepcionista->Email)->update(['role' => 'Recepcionista']);
            $this->info("Rol actualizado para recepcionista: {$recepcionista->Email}");
        }

        // Actualizar roles para Pacientes
        $pacientes = Pacientes::all();
        foreach ($pacientes as $paciente) {
            User::where('email', $paciente->Email)->update(['role' => 'Paciente']);
            $this->info("Rol actualizado para paciente: {$paciente->Email}");
        }

        // Para administradores, asumir que ya tienen role 'Administrador' o setearlo si no
        $admins = User::where('role', 'Administrador')->orWhere('role', null)->get();
        // Esto es opcional, dependiendo de cómo se manejen los admins

        $this->info('✅ Roles actualizados exitosamente!');
    }
}