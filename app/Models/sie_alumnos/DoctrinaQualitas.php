<?php

namespace App\Models\sie_alumnos;

use App\Models\sie_catalogos\DiplomaQualitas;
use App\Models\sie_escolares\Materia;
use App\Models\sie_ingresos\Ingreso;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctrinaQualitas extends Model
{
    use HasFactory;

    protected $connection = 'sie_alumnos';

    protected $table = 'doctrina_qualitas';

    protected $fillable = [
        'fecha',
        'area_id',
        'alumno_id',
        'materia_id',
        'ingreso_id',
        'diploma_id',
        'es_diploma',
        'es_certificado',
    ];

    protected $casts = [
        'fecha' => 'date',
        'area_id' => 'integer',
        'alumno_id' => 'integer',
        'materia_id' => 'integer',
        'ingreso_id' => 'integer',
        'diploma_id' => 'integer',
        'es_diploma' => 'integer',
        'es_certificado' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function ingreso(): BelongsTo
    {
        return $this->belongsTo(Ingreso::class, 'ingreso_id', 'id');
    }

    public function diplomaQualitas(): BelongsTo
    {
        return $this->belongsTo(DiplomaQualitas::class, 'diploma_id', 'id');
    }

    public function materias(): BelongsTo
    {
        return $this->belongsTo(Materia::class, 'materia_id', 'id');
    }
}