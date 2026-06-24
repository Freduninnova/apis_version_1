<?php

namespace App\Models\sie_catalogos;

use App\Models\sie_facturas\Facturas;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Municipios extends Model
{
    use HasFactory;

    protected $connection = 'sie_catalogos';

    protected $table = 'municipios';

    protected $fillable = [
        'nombre',
        'clave',
        'estado_id',
    ];

    protected $casts = [
        'clave' => 'integer',
        'estado_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function facturas(): HasMany
    {
        return $this->hasMany(Facturas::class, 'municipio_id');
    }
}