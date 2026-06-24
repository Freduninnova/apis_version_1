<?php

namespace App\Models\sie_catalogos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoAlumno extends Model
{
    use HasFactory;

    protected $connection = 'sie_catalogos';

    protected $table = 'tipo_alumno';

    protected $fillable = [
        'nombre',
    ];

    public $timestamps = false;
}