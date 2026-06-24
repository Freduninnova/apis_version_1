<?php

namespace App\Models\sie_ingresos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IngresoDetalle extends Model
{
    use HasFactory;

    protected $connection = 'sie_ingresos';

    protected $table = 'ingresos_detalles';

    protected $fillable = [
        'ac_id',
        'concepto_id',
        'concepto',
        'subconcepto',
        'importe',
        'cantidad',
        'fecha',
        'tiporecibo_id',
    ];

    protected $casts = [
        'ac_id' => 'integer',
        'concepto_id' => 'integer',
        'concepto' => 'integer',
        'importe' => 'float',
        'cantidad' => 'integer',
        'fecha' => 'date',
        'tiporecibo_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}