<?php

namespace App\Models\sie_egresados;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComprobantePagoTitulacion extends Model
{
    use HasFactory;

    protected $connection = 'sie_egresados';

    protected $table = 'comprobantes_pago';

    protected $fillable = [
        'matricula',
        'comprobante_id',
        'folio',
        'key_s3',
        'uuid',
        'fecha_pago',
        'estatus_id',
        'origen_id',
    ];

    protected $casts = [
        'comprobante_id' => 'integer',
        'fecha_pago' => 'date',
        'estatus_id' => 'integer',
        'origen_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}