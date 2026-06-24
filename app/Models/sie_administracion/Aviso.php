<?php

namespace App\Models\sie_administracion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aviso extends Model
{
    use HasFactory;

    protected $connection = 'sie_administracion';

    protected $table = 'avisos';

    protected $fillable = [
        'titulo',
        'contenido',
        'tipo_aviso',
        'fecha_inicio',
        'fecha_fin',
        'estatus_id',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'estatus_id' => 'integer',
    ];
}