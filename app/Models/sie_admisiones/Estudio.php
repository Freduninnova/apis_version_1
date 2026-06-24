<?php

namespace App\Models\sie_admisiones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estudio extends Model
{
    use HasFactory;

    protected $connection = 'sie_admisiones';

    protected $table = 'estudios';

    protected $fillable = [
        'linea',
        'curp',
        'tipo',
        'nivel_id',
        'ciclo_id',
        'area_id',
        'grado_id',
        'grupo_id',
        'turno_id',
        'estatus_id',
        'tipo_alumno_id',
        'email',
        'usuario_id',
    ];

    protected $casts = [
        'linea' => 'integer',
        'nivel_id' => 'integer',
        'ciclo_id' => 'integer',
        'area_id' => 'integer',
        'grado_id' => 'integer',
        'grupo_id' => 'integer',
        'turno_id' => 'integer',
        'estatus_id' => 'integer',
        'tipo_alumno_id' => 'integer',
        'usuario_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}