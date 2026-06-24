<?php

namespace App\Models\sie_escolares;

use App\Models\sie_alumnos\AlumnoCiclo;
use App\Models\sie_docentes\Docente;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Calificacion extends Model
{
    use HasFactory;

    protected $connection = 'sie_escolares';

    protected $table = 'calificaciones';

    protected $fillable = [
        'ac_id',
        'ciclo_id',
        'matricula',
        'materia',
        'materia_id',
        'docente_id',
        'faltas',
        'calificacion',
        'comentarios',
        'estatus_id',
    ];

    protected $casts = [
        'ac_id' => 'integer',
        'ciclo_id' => 'integer',
        'materia_id' => 'integer',
        'docente_id' => 'integer',
        'faltas' => 'integer',
        'calificacion' => 'integer',
        'estatus_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function docente(): BelongsTo
    {
        return $this->belongsTo(Docente::class, 'docente_id', 'id');
    }

    public function materiaAlumno(): BelongsTo
    {
        return $this->belongsTo(Materia::class, 'materia_id', 'id');
    }

    // Accessor para obtener la relación materia cuando hay conflicto con columna
    // Si existe una columna 'materia' en la tabla, este accessor fuerza el uso de la relación
    public function getMateriaAttribute()
    {
        // Usar getRelationValue para obtener la relación, evitando conflictos con atributos
        $relation = $this->getRelationValue('materiaAlumno');

        // Si la relación no está cargada, cargarla
        if ($relation === null && ! $this->relationLoaded('materiaAlumno')) {
            $this->load('materiaAlumno');
            $relation = $this->getRelationValue('materiaAlumno');
        }

        return $relation;
    }

    public function alumnoCiclo(): BelongsTo
    {
        return $this->belongsTo(AlumnoCiclo::class, 'matricula', 'matricula');
    }
}