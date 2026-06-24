<?php

namespace App\Models\sie_ingresos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IngresoPago extends Model
{
    use HasFactory;

    protected $connection = 'sie_ingresos';

    protected $table = 'ingresos_pagos';

    protected $fillable = [
        'transaccion_id',
        'tipo',
        'terminal_id',
        'banco_id',
        'digitos',
        'importe',
        'fecha',
        'fecha_transferencia',
        'tiporecibo_id',
        'referencia',
        'autorizacion',
        'id_url',
    ];

    protected $casts = [
        'transaccion_id' => 'integer',
        'importe' => 'decimal:2',
        'fecha' => 'date',
        'fecha_transferencia' => 'date',
        'tiporecibo_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}