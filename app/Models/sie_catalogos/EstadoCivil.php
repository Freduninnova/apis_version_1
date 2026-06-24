<?php

namespace App\Models\sie_catalogos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadoCivil extends Model
{
    use HasFactory;

    protected $connection = 'sie_catalogos';

    protected $table = 'estado_civil';

    protected $fillable = [
        'nombre',
        'activo_id',
    ];

    protected $casts = [
        'activo_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];
}