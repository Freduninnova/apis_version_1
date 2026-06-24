<?php

namespace App\Models\sie_costos;

use App\Models\sie_catalogos\Ciclo;
use App\Models\sie_catalogos\Nivel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Otros extends Model
{
    use HasFactory;

    protected $connection = 'sie_costos';

    protected $table = 'otros';

    protected $fillable = [
        'nivel_id',
        'ciclo_id',
        'concepto_id',
        'importe',
        'orden',
        'estatus_id',
    ];

    protected $casts = [
        'nivel_id' => 'integer',
        'ciclo_id' => 'integer',
        'concepto_id' => 'integer',
        'importe' => 'decimal:2',
        'orden' => 'integer',
        'estatus_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function concepto(): BelongsTo
    {
        return $this->belongsTo(Concepto::class, 'concepto_id');
    }

    public function nivel(): BelongsTo
    {
        return $this->belongsTo(Nivel::class, 'nivel_id');
    }

    public function ciclo(): BelongsTo
    {
        return $this->belongsTo(Ciclo::class, 'ciclo_id');
    }
}