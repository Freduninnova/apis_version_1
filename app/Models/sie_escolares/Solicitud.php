<?php

namespace App\Models\sie_escolares;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Solicitud extends Model
{
    use HasFactory;

    protected $connection = 'sie_escolares';

    protected $table = 'solicitudes';

    protected $fillable = [
        'ac_id',
        'concepto_id',
        'transaccion_id',
        'usuario_id',
        'fecha',
        'folio',
        'documento',
    ];

    protected $casts = [
        'ac_id' => 'integer',
        'concepto_id' => 'integer',
        'transaccion_id' => 'integer',
        'usuario_id' => 'integer',
        'fecha' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}