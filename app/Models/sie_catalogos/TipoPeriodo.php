<?php

namespace App\Models\sie_catalogos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoPeriodo extends Model
{
    use HasFactory;

    protected $connection = 'sie_catalogos';

    protected $table = 'tipo_periodo';

    protected $fillable = [
        'nombre',
        'otro',
        'icono',
        'estatus_id',
        'tab',
    ];

    protected $casts = [
        'estatus_id' => 'integer',
        'tab' => 'integer',
        'updated_at' => 'datetime',
    ];

    const CREATED_AT = null;
}