<?php

namespace App\Models\sie_egresados;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CatalogoEnvioFoto extends Model
{
    use HasFactory;

    protected $connection = 'sie_egresados';

    protected $table = 'envio_fotografias';

    protected $fillable = [
        'nombre',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}