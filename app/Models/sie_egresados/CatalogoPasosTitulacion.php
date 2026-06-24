<?php

namespace App\Models\sie_egresados;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogoPasosTitulacion extends Model
{
    use HasFactory;

    protected $connection = 'sie_egresados';

    protected $table = 'fases_pasos';

    protected $fillable = [
        'fase_id',
        'nombre',
        'actividad',
        'nombre_corto',
    ];

    protected $casts = [
        'fase_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}