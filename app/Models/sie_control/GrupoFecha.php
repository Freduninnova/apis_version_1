<?php

namespace App\Models\sie_control;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GrupoFecha extends Model
{
    use HasFactory;

    protected $connection = 'sie_control';

    protected $table = 'grupos_fechas';

    protected $fillable = [
        'gm_id',
        'fecha',
        'horas',
        'horainicial',
        'horafinal',
        'asistencia',
        'horario_real',
        'grabacion',
    ];

    protected $casts = [
        'gm_id' => 'integer',
        'fecha' => 'date',
        'horas' => 'integer',
        'horainicial' => 'datetime:H:i:s',
        'horafinal' => 'datetime:H:i:s',
        'asistencia' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function grupoMateria(): BelongsTo
    {
        return $this->belongsTo(GrupoMateria::class, 'gm_id', 'id');
    }
}