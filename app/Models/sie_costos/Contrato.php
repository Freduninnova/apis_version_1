<?php

namespace App\Models\sie_costos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contrato extends Model
{
    use HasFactory;

    protected $connection = 'sie_costos';

    protected $table = 'contratos';

    protected $fillable = [
        'nivel_id',
        'ciclo_id',
        'pdf',
        'php',
    ];

    protected $casts = [
        'nivel_id' => 'integer',
        'ciclo_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}