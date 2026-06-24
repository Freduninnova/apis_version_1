<?php

namespace App\Models\sie_admisiones;

use App\Models\sie_catalogos\Nivel;
use App\Models\sie_catalogos\Promedio;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EstudiosAnteriore extends Model
{
    use HasFactory;

    protected $connection = 'sie_admisiones';

    protected $table = 'estudios_anteriores';

    protected $fillable = [
        'curp',
        'nivel_id',
        'tipo_id',
        'nombre',
        'escuela',
        'promedio_id',
        'titulado_id',
        'cedula',
        'pais_id',
        'estado_id',
        'fecha',
    ];

    protected $casts = [
        'nivel_id' => 'integer',
        'tipo_id' => 'integer',
        'promedio_id' => 'integer',
        'titulado_id' => 'integer',
        'pais_id' => 'integer',
        'estado_id' => 'integer',0
        'fecha' => 'date',
    ];

    public function nivel(): BelongsTo
    {
        return $this->belongsTo(Nivel::class, 'nivel_id');
    }

    public function promedio(): BelongsTo
    {
        return $this->belongsTo(Promedio::class, 'promedio_id');
    }
}