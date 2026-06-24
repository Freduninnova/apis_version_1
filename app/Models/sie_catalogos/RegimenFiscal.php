<?php

namespace App\Models\sie_catalogos;

use App\Models\sie_facturas\Facturas;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RegimenFiscal extends Model
{
    use HasFactory;

    protected $connection = 'sie_catalogos';

    protected $table = 'regimenes_fiscales';

    protected $fillable = [
        'codigo',
        'descripcion',
        'nombre',
    ];

    protected $casts = [
        'codigo' => 'integer',
    ];

    public function facturas(): HasMany
    {
        return $this->hasMany(Facturas::class, 'regimen_receptor');
    }
}