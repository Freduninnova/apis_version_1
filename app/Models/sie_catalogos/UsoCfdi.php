<?php

namespace App\Models\sie_catalogos;

use App\Models\sie_facturas\Facturas;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UsoCfdi extends Model
{
    use HasFactory;

    protected $connection = 'sie_catalogos';

    protected $table = 'uso_cfdi';

    protected $fillable = [
        'codigo',
        'descripcion',
        'nombre',
    ];

    public function facturas(): HasMany
    {
        return $this->hasMany(Facturas::class, 'uso_cfdi');
    }
}