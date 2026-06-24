<?php

namespace App\Models\sie_control;

use App\Models\sie_catalogos\Ciclo;
use App\Models\sie_catalogos\Grado;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Grupos extends Model
{
    use HasFactory;

    protected $connection = 'sie_control';

    protected $table = 'grupos';

    protected $fillable = [
        'nivel_id',
        'ciclo_id',
        'area_id',
        'grado_id',
        'grupo_id',
        'turno_id',
        'periodo_id',
        'nombre',
        'estatus_id',
        'usuario_id',
        'autoriza_id',
        'escolares_id',
        'finanzas_id',
    ];

    protected $casts = [
        'nivel_id' => 'integer',
        'ciclo_id' => 'integer',
        'area_id' => 'integer',
        'grado_id' => 'integer',
        'grupo_id' => 'integer',
        'turno_id' => 'integer',
        'periodo_id' => 'integer',
        'estatus_id' => 'integer',
        'usuario_id' => 'integer',
        'autoriza_id' => 'integer',
        'escolares_id' => 'integer',
        'finanzas_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function ciclo(): BelongsTo
    {
        return $this->belongsTo(Ciclo::class, 'ciclo_id');
    }

    public function grupos(): HasMany
    {
        return $this->hasMany(GrupoMateria::class, 'id_grupo');
    }

    public function grado(): BelongsTo
    {
        return $this->belongsTo(Grado::class, 'grado_id');
    }
}