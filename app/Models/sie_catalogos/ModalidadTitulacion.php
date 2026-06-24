<?php

namespace App\Models\sie_catalogos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModalidadTitulacion extends Model
{
    use HasFactory;

    protected $connection = 'sie_egresados';

    protected $table = 'modalidad_titulacion';

    protected $fillable = [
        'nombre',
    ];

    protected $casts = [
        'updated_at' => 'datetime',
    ];

    const CREATED_AT = null;
}