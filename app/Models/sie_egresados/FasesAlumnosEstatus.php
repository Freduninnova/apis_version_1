<?php

namespace App\Models\sie_egresados;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FasesAlumnosEstatus extends Model
{
    use HasFactory;

    protected $connection = 'sie_egresados';

    protected $table = 'fases_alumnos_estatus';

    protected $fillable = [
        'matricula',
        'fase_id',
        'informacion_id',
        'tramites_id',
        'cedula_id',
        'documentos_id',
        'fotografia_id',
        'pagoshacendarios_id',
    ];

    protected $casts = [
        'fase_id' => 'integer',
        'informacion_id' => 'integer',
        'tramites_id' => 'integer',
        'cedula_id' => 'integer',
        'documentos_id' => 'integer',
        'fotografia_id' => 'integer',
        'pagoshacendarios_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}