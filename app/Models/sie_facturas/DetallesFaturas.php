<?php

namespace App\Models\sie_facturas;

use App\Models\sie_alumnos\AlumnoCiclo;
use App\Models\sie_catalogos\RegimenFiscal;
use App\Models\sie_catalogos\UsoCfdi;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetallesFaturas extends Model
{
    use HasFactory;

    protected $connection = 'sie_facturas';

    protected $table = 'facturacion_detalles';

    protected $fillable = [
        'regimen_id',
        'cfdi_id',
        'ac_id',
    ];

    protected $casts = [
        'regimen_id' => 'integer',
        'cfdi_id' => 'integer',
        'ac_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function regimen(): BelongsTo
    {
        return $this->belongsTo(RegimenFiscal::class, 'regimen_id', 'id');
    }

    public function cfdi(): BelongsTo
    {
        return $this->belongsTo(UsoCfdi::class, 'cfdi_id', 'id');
    }

    public function alumnoCiclo(): BelongsTo
    {
        return $this->belongsTo(AlumnoCiclo::class, 'ac_id', 'id');
    }
}