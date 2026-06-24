<?php

namespace App\Models\sie_administracion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreguntaFrecuente extends Model
{
    use HasFactory;

    protected $connection = 'sie_administracion';

    protected $table = 'preguntas_frecuentes';

    protected $fillable = [
        'pregunta',
        'respuesta',
        'orden',
        'vistas',
        'estatus_id',
    ];

    protected $casts = [
        'orden' => 'integer',
        'vistas' => 'integer',
        'estatus_id' => 'integer',
    ];
}