<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicos extends Model
{
    use HasFactory;

    protected $table = 'medicos';

    protected $fillable = [
        'Nombre',
        'Apellido',
        'Documento',
        'Telefono',
        'Email',
        'Password',
        'idConsultorio',
        'idEspecialidad',
    ];

    // Relaciones
    public function consultorio()
    {
        return $this->belongsTo(Consultorios::class, 'idConsultorio');
    }

    public function especialidad()
    {
        return $this->belongsTo(Especialidades::class, 'idEspecialidad');
    }

    public function citas()
    {
        return $this->hasMany(Citas::class, 'id_medico');
    }
}
