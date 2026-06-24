<?php

namespace App\Models\sie_control;

use App\Models\sie_docentes\Docente;
use App\Models\sie_escolares\Materia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GrupoMateria extends Model
{
    use HasFactory;

    protected $connection = 'sie_control';

    protected $table = 'grupos_materias';

    protected $fillable = [
        'id_grupo',
        'materia_id',
        'docente_id',
        'paralelo',
        'neo_id',
        'enlace',
        'usuario_id',
        'estatus_id',
        'activo_id',
        'acta_id',
        'mes_id',
    ];

    protected $casts = [
        'id_grupo' => 'integer',
        'materia_id' => 'integer',
        'docente_id' => 'integer',
        'paralelo' => 'integer',
        'neo_id' => 'integer',
        'usuario_id' => 'integer',
        'estatus_id' => 'integer',
        'activo_id' => 'integer',
        'acta_id' => 'integer',
        'mes_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function gruposFechas(): HasMany
    {
        return $this->hasMany(GrupoFecha::class, 'gm_id');
    }

    public function materia(): BelongsTo
    {
        return $this->belongsTo(Materia::class, 'materia_id');
    }

    public function docente(): BelongsTo
    {
        return $this->belongsTo(Docente::class, 'docente_id');
    }

    public function grupo(): BelongsTo
    {
        return $this->belongsTo(Grupos::class, 'id_grupo');
    }
}