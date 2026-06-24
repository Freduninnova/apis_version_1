<?php

namespace App\Models\sie_costos;

use App\Models\sie_egresados\CatalogoComprobanteTitulacion;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CostosPagosHacienda extends Model
{
    use HasFactory;

    protected $connection = 'sie_costos';

    protected $table = 'costos_pagos_hacendarios';

    protected $fillable = [
        'anio',
        'concepto_id',
        'importe',
        'estatus_id',
    ];

    protected $casts = [
        'anio' => 'integer',
        'concepto_id' => 'integer',
        'importe' => 'decimal:2',
        'estatus_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function concepto(): BelongsTo
    {
        return $this->belongsTo(CatalogoComprobanteTitulacion::class, 'concepto_id', 'concepto_id');
    }
}