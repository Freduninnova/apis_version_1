<?php

namespace App\Models\sie_costos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Colegiatura extends Model
{
    use HasFactory;

    protected $connection = 'sie_costos';

    protected $table = 'colegiaturas';

    protected $fillable = [
        'nivel_id',
        'ciclo_id',
        'concepto_id',
        'importe',
        'fecha',
        'orden',
        'estatus_id',
    ];

    protected $casts = [
        'nivel_id' => 'integer',
        'ciclo_id' => 'integer',
        'concepto_id' => 'integer',
        'importe' => 'decimal:2',
        'fecha' => 'date',
        'orden' => 'integer',
        'estatus_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}