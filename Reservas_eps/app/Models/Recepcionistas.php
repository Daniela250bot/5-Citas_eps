<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recepcionistas extends Model
{
    use HasFactory;

    // Nombre de la tabla
    protected $table = 'recepcionistas';

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'nombre',
        'email',
        'telefono',
    ];

    // Relación con citas
    public function citas()
    {
        return $this->hasMany(Citas::class, 'idRecepcionista');
    }
}