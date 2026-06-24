<?php

namespace App\Models\sie_ingresos;

use App\Models\sie_alumnos\AlumnoCiclo;
use App\Models\sie_alumnos\DoctrinaQualitas;
use App\Models\sie_costos\Concepto;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ingreso extends Model
{
    use HasFactory;

    protected $connection = 'sie_ingresos';

    protected $table = 'ingresos';

    protected $fillable = [
        'transaccion_id',
        'ac_id',
        'concepto_id',
        'orden',
        'importe',
        'importe_final',
        'fecha_corte',
        'pagado',
        'fecha_pago',
        'total_pagado',
        'total_descuentos',
        'total_recargos',
        'tiporecibo_id',
        'folio_tiporecibo',
        'folio_papeleta',
        'usuario_id',
        'comentarios',
        'referencia1',
        'referencia2',
        'uuid',
        'id_factura_emitida',
        'folio_factura',
        'atendido',
        'csv_id',
        'csv_registro_id',
    ];

    protected $casts = [
        'transaccion_id' => 'integer',
        'ac_id' => 'integer',
        'concepto_id' => 'integer',
        'orden' => 'integer',
        'importe' => 'float',
        'importe_final' => 'float',
        'fecha_corte' => 'date',
        'fecha_pago' => 'date',
        'total_pagado' => 'float',
        'total_descuentos' => 'float',
        'total_recargos' => 'float',
        'tiporecibo_id' => 'integer',
        'usuario_id' => 'integer',
        'atendido' => 'integer',
        'csv_id' => 'integer',
        'csv_registro_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function concepto(): BelongsTo
    {
        return $this->belongsTo(Concepto::class, 'concepto_id', 'id');
    }

    public function alumnoCiclo(): BelongsTo
    {
        return $this->belongsTo(AlumnoCiclo::class, 'ac_id');
    }

    public function doctrinaQualitas(): HasMany
    {
        return $this->hasMany(DoctrinaQualitas::class, 'ingreso_id', 'id');
    }
}