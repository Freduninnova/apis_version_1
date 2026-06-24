<?php

namespace App\Models\sie_administracion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notificacion extends Model
{
    use HasFactory;

    protected $connection = 'sie_administracion';

    protected $table = 'notificaciones';

    protected $fillable = [
        'sistema_emisor',
        'modulo_emisor',
        'emisor_id',
        'sistema_receptor',
        'modulo_receptor',
        'receptor_id',
        'asunto',
        'parametros',
    ];

    protected $casts = [
        'emisor_id' => 'integer',
        'receptor_id' => 'integer',
        'parametros' => 'array',
    ];
}