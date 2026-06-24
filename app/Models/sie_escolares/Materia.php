<?php

namespace App\Models\sie_escolares;

use App\Models\sie_catalogos\DiplomaQualitas;
use App\Models\sie_control\GrupoMateria;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Materia extends Model
{
    use HasFactory;

    protected $connection = 'sie_escolares';

    protected $table = 'materias';

    protected $fillable = [
        'area_id',
        'grado_id',
        'orden',
        'codigo',
        'clave',
        'nombre',
        'creditos10',
        'creditos',
        'modulos',
        'hora_doc',
        'hora_ind',
        'estatus_id',
        'revisado_id',
        'seriado',
        'diploma_id',
    ];

    protected $casts = [
        'area_id' => 'integer',
        'grado_id' => 'integer',
        'orden' => 'integer',
        'codigo' => 'integer',
        'creditos10' => 'decimal:3',
        'modulos' => 'integer',
        'hora_doc' => 'decimal:2',
        'hora_ind' => 'decimal:2',
        'estatus_id' => 'integer',
        'revisado_id' => 'integer',
        'diploma_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function calificaciones(): HasMany
    {
        return $this->hasMany(Calificacion::class, 'materia_id', 'id');
    }

    public function grupoMaterias(): HasMany
    {
        return $this->hasMany(GrupoMateria::class, 'materia_id', 'id');
    }

    public function permisos(): HasMany
    {
        return $this->hasMany(Permisos::class, 'materia_id', 'id');
    }

    public function documentoQualitas(): BelongsTo
    {
        return $this->belongsTo(DiplomaQualitas::class, 'diploma_id');
    }
}