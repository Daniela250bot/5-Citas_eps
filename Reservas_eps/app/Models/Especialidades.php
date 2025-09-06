<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Especialidades extends Model
{
    use HasFactory;

    protected $table = 'especialidades';

    protected $fillable = [
        'Nombre',
        'Descripcion',
    ];

    // Una especialidad tiene varios médicos
    public function medicos()
    {
        return $this->hasMany(Medicos::class, 'id_especialidad');
    }
}
