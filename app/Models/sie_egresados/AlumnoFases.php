<?php

namespace App\Models\sie_egresados;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlumnoFases extends Model
{
    use HasFactory;

    protected $connection = 'sie_egresados';

    protected $table = 'fases_alumnos';

    protected $fillable = [
        'matricula',
        'fase_id',
        'paso_id',
        'paquete_id',
        'enviofotografias_id',
        'usuario_id',
        'convocatoria_id',
        'pago_hacendario_id',
        'modalidad_documentos',
    ];

    protected $casts = [
        'fase_id' => 'integer',
        'paso_id' => 'integer',
        'paquete_id' => 'integer',
        'enviofotografias_id' => 'integer',
        'usuario_id' => 'integer',
        'convocatoria_id' => 'integer',
        'pago_hacendario_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}