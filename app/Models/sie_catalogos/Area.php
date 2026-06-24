<?php

namespace App\Models\sie_catalogos;

use App\Models\sie_alumnos\AlumnoCiclo;
use App\Models\sie_documentos\AlumnoModalidad;
use App\Models\sie_documentos\Documento;
use App\Models\sie_institucion\Organigrama;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Area extends Model
{
    use HasFactory;

    protected $connection = 'sie_catalogos';

    protected $table = 'areas';

    protected $fillable = [
        'tipo',
        'nivel_id',
        'nombre',
        'nombreneo',
        'nombre_corto',
        'campus_id',
        'direccion_id',
        'abreviatura',
        'clave',
        'rvoe',
        'vigencia_rvoe',
        'estatus_id',
        'orden',
        'plan',
        'fecha_autorizacion',
        'acuerdo',
        'gradoinicial',
        'gradofinal',
        'horainicial',
        'horafinal',
        'periodo_id',
        'modalidad_id',
        'activo',
    ];

    protected $casts = [
        'nivel_id' => 'integer',
        'campus_id' => 'integer',
        'direccion_id' => 'integer',
        'estatus_id' => 'integer',
        'orden' => 'integer',
        'gradoinicial' => 'integer',
        'gradofinal' => 'integer',
        'horainicial' => 'datetime:H:i:s',
        'horafinal' => 'datetime:H:i:s',
        'periodo_id' => 'integer',
        'modalidad_id' => 'integer',
        'activo' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function alumnos(): HasMany
    {
        return $this->hasMany(AlumnoCiclo::class, 'area_id');
    }

    public function documentos(): HasMany
    {
        return $this->hasMany(Documento::class, 'area_id', 'id');
    }

    public function alumnoModalidades(): HasMany
    {
        return $this->hasMany(AlumnoModalidad::class, 'area_id', 'id');
    }

    public function modalidad(): BelongsTo
    {
        return $this->belongsTo(Modalidad::class, 'modalidad_id');
    }

    public function diplomaQualitas(): HasMany
    {
        return $this->hasMany(DiplomaQualitas::class, 'area_id', 'id');
    }

    public function organigrama(): BelongsTo
    {
        return $this->belongsTo(Organigrama::class, 'direccion_id', 'id');
    }
}