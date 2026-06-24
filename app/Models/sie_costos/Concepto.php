<?php

namespace App\Models\sie_costos;

use App\Models\sie_ingresos\Ingreso;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Concepto extends Model
{
    use HasFactory;

    protected $connection = 'sie_costos';

    protected $table = 'conceptos';

    protected $fillable = [
        'nombre',
        'descripcion',
        'corto',
        'orden',
        'formato',
        'formato_ejemplo',
        'tipo',
        'estatus_id',
    ];

    protected $casts = [
        'orden' => 'integer',
        'estatus_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function ingresos(): HasMany
    {
        return $this->hasMany(Ingreso::class, 'concepto_id', 'id');
    }

    public function otros(): HasMany
    {
        return $this->hasMany(Otros::class, 'concepto_id', 'id');
    }
}