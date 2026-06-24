<?php

namespace App\Models\sie_alumnos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beca extends Model
{
    use HasFactory;

    protected $connection = 'sie_alumnos';

    protected $table = 'becas';

    protected $fillable = [
        'estatus_id',
        'ac_id',
        'curp',
        'nivel_id',
        'ciclo_id',
        'area_id',
        'grado_id',
        'paseautomatico',
        'beca_convenio',
        'beca_tipo_id',
        'beca_porcentaje_id',
        'beca_inscripcion',
        'beca_colegiatura',
        'beca_clasificacion_id',
        'inscripcion_original',
        'colegiatura_original',
        'inscripcion_beca',
        'colegiatura_beca',
        'usuario_id',
    ];

    protected $casts = [
        'estatus_id' => 'integer',
        'ac_id' => 'integer',
        'nivel_id' => 'integer',
        'ciclo_id' => 'integer',
        'area_id' => 'integer',
        'grado_id' => 'integer',
        'paseautomatico' => 'integer',
        'beca_tipo_id' => 'integer',
        'beca_porcentaje_id' => 'integer',
        'beca_inscripcion' => 'integer',
        'beca_colegiatura' => 'integer',
        'beca_clasificacion_id' => 'integer',
        'inscripcion_original' => 'decimal:2',
        'colegiatura_original' => 'decimal:2',
        'inscripcion_beca' => 'decimal:2',
        'colegiatura_beca' => 'decimal:2',
        'usuario_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}