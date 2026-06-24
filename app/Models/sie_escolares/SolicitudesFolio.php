<?php

namespace App\Models\sie_escolares;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SolicitudesFolio extends Model
{
    use HasFactory;

    protected $connection = 'sie_escolares';

    protected $table = 'solicitudes_folios';

    protected $fillable = [
        'transaccion_id',
        'documento_id',
        'numero',
        'folio',
        'fecha',
        'usuario',
        'estatus_id',
    ];

    protected $casts = [
        'transaccion_id' => 'integer',
        'documento_id' => 'integer',
        'numero' => 'integer',
        'fecha' => 'date',
        'usuario' => 'integer',
        'estatus_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}