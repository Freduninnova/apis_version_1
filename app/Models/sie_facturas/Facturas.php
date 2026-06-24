<?php

namespace App\Models\sie_facturas;

use App\Models\sie_catalogos\Estado;
use App\Models\sie_catalogos\Municipios;
use App\Models\sie_catalogos\Pais;
use App\Models\sie_catalogos\RegimenFiscal;
use App\Models\sie_catalogos\UsoCfdi;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Facturas extends Model
{
    use HasFactory;

    protected $connection = 'sie_facturas';

    protected $table = 'facturacion';

    protected $fillable = [
        'curp',
        'rfc',
        'nombre',
        'rfc_receptor',
        'razon_receptor',
        'regimen_receptor',
        'uso_cfdi',
        'estatus_id',
        'cp',
        'colonia',
        'calle',
        'num_exterior',
        'pais_id',
        'estado_id',
        'municipio_id',
    ];

    protected $casts = [
        'estatus_id' => 'integer',
        'pais_id' => 'integer',
        'estado_id' => 'integer',
        'municipio_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function pais(): BelongsTo
    {
        return $this->belongsTo(Pais::class, 'pais_id');
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(Estado::class, 'estado_id');
    }

    public function municipio(): BelongsTo
    {
        return $this->belongsTo(Municipios::class, 'municipio_id');
    }

    public function cfdi(): BelongsTo
    {
        return $this->belongsTo(UsoCfdi::class, 'uso_cfdi');
    }

    public function regimen(): BelongsTo
    {
        return $this->belongsTo(RegimenFiscal::class, 'regimen_receptor');
    }
}