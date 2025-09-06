<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultorios extends Model
{
    use HasFactory;

    protected $table = 'consultorios';

    protected $fillable = [
        'Nombre',
        'Direccion',
        'Ciudad',
        'Telefono',
    ];

    // Un consultorio tiene varios médicos
    public function medicos()
    {
        return $this->hasMany(Medicos::class, 'id_consultorio');
    }
}
