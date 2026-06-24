<?php

namespace App\Models\sie_egresados;

use App\Models\sie_costos\CostosPagosHacienda;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CatalogoComprobanteTitulacion extends Model
{
    use HasFactory;

    protected $connection = 'sie_egresados';

    protected $table = 'comprobantes';

    protected $fillable = [
        'anio',
        'concepto_id',
        'nombre',
        'descripcion',
        'fase',
        'importe',
    ];

    protected $casts = [
        'anio' => 'integer',
        'concepto_id' => 'integer',
        'fase' => 'integer',
        'importe' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function costosPagosHacienda(): HasOne
    {
        return $this->hasOne(CostosPagosHacienda::class, 'concepto_id', 'concepto_id');
    }
}