<?php

namespace App\Models\sie_catalogos;

use App\Models\sie_alumnos\AlumnoCiclo;
use App\Models\sie_control\GrupoMateria;
use App\Models\sie_documentos\Documento;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ciclo extends Model
{
    use HasFactory;

    protected $connection = 'sie_catalogos';

    protected $table = 'ciclos';

    protected $fillable = [
        'nombre',
        'periodo_id',
        'nivel_id',
        'periodo_mes',
        'periodo_anio',
        'abreviatura',
        'inicia',
        'finaliza',
        'fecha_inicio',
        'fecha_finaliza',
        'generacion_id',
        'estatus_id',
        'activo_id',
        'inscripciones_id',
        'reinscripciones_id',
        'docentes_id',
        'visible_id',
        'inscritos_id',
        'egresados_id',
        'alumnos_id',
    ];

    protected $casts = [
        'periodo_id' => 'integer',
        'nivel_id' => 'integer',
        'fecha_inicio' => 'date',
        'fecha_finaliza' => 'date',
        'generacion_id' => 'integer',
        'estatus_id' => 'integer',
        'activo_id' => 'integer',
        'inscripciones_id' => 'integer',
        'reinscripciones_id' => 'integer',
        'docentes_id' => 'integer',
        'visible_id' => 'integer',
        'inscritos_id' => 'integer',
        'egresados_id' => 'integer',
        'alumnos_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function otros(): HasMany
    {
        return $this->hasMany(Ciclo::class, 'ciclo_id', 'id');
    }

    public function alumnosCiclos(): HasMany
    {
        return $this->hasMany(AlumnoCiclo::class, 'ciclo_id', 'id');
    }

    public function documentos(): HasMany
    {
        return $this->hasMany(Documento::class, 'ciclo_id', 'id');
    }

    public function grupos(): HasMany
    {
        return $this->hasMany(GrupoMateria::class, 'ciclo_id', 'id');
    }
}