<?php

namespace App\Models\sie_costos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Descuento extends Model
{
    use HasFactory;

    protected $connection = 'sie_costos';

    protected $table = 'descuentos';

    protected $fillable = [
        'ciclo_id',
        'concepto_id',
        'importe',
        'estatus_id',
    ];

    protected $casts = [
        'ciclo_id' => 'integer',
        'concepto_id' => 'integer',
        'importe' => 'decimal:2',
        'estatus_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}