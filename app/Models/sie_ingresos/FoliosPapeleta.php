<?php

namespace App\Models\sie_ingresos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FoliosPapeleta extends Model
{
    use HasFactory;

    protected $connection = 'sie_ingresos';

    protected $table = 'folios_papeleta';

    protected $fillable = [
        'fecha',
        'origen_id',
        'tipo',
        'tiporecibo_id',
        'papeleta',
        'numero',
        'factura',
        'transaccion_id',
        'nivel_id',
        'ac_id',
        'email',
        'cancelado_id',
    ];

    protected $casts = [
        'origen_id' => 'integer',
        'tiporecibo_id' => 'integer',
        'numero' => 'integer',
        'transaccion_id' => 'integer',
        'nivel_id' => 'integer',
        'ac_id' => 'integer',
        'cancelado_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}