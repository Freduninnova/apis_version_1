<?php

namespace App\Models\sie_alumnos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CicloTitulacion extends Model
{
    use HasFactory;
    protected $connection = "sie_egresados";
    protected $table = 'modalidad_titulacion_ciclo_activo';

}
