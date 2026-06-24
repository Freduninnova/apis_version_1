<?php

namespace App\Models\sie_catalogos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campus extends Model
{
    use HasFactory;

    protected $connection = 'sie_catalogos';

    protected $table = 'campus';

    protected $fillable = [
        'nombre',
        'clave',
        'clave_escuela',
        'localidad',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}