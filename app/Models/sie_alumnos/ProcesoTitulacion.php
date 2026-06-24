<?php

namespace App\Models\sie_alumnos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProcesoTitulacion extends Model
{
    use HasFactory;

    protected $connection = 'sie_egresados';

    protected $table = 'proceso_titulacion';

    protected $fillable = [
        'ciclo_id',
        'matricula',
        'modalidad_id',
        'individual',
        'matricula_bina',
        'asesor',
        'fecha',
        'estatus_id',
        'key_s3',
        'promedio',
        'alumno_regular',
        'comentarios',
    ];

    protected $casts = [
        'ciclo_id' => 'integer',
        'matricula' => 'integer',
        'modalidad_id' => 'integer',
        'individual' => 'integer',
        'matricula_bina' => 'integer',
        'fecha' => 'date',
        'estatus_id' => 'integer',
        'promedio' => 'integer',
        'alumno_regular' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function cicloTitulacion(): BelongsTo
    {
        return $this->belongsTo(CicloTitulacion::class, 'ciclo_id', 'ciclo_id');
    }
}