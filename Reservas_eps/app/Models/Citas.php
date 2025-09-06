<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Citas extends Model
{
    use HasFactory;

    protected $table = 'citas';

    protected $fillable = [
        'Fecha_cita',
        'Hora',
        'Estado',
        'idPaciente',
        'idMedico',
        'idResepcionista'
    ];

    public function paciente()
    {
        return $this->belongsTo(Pacientes::class, 'idPaciente');
    }

    public function medico()
    {
        return $this->belongsTo(Medicos::class, 'idMedico');
    }

    public function recepcionista()
    {
        return $this->belongsTo(Recepcionistas::class, 'idResepcionista');
    }
}