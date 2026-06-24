<?php

namespace App\Models\sie_admisiones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Emergencia extends Model
{
    use HasFactory;

    protected $connection = 'sie_admisiones';

    protected $table = 'emergencias';

    protected $fillable = [
        'curp',
        'nombre1',
        'celular1',
        'parentesco1',
        'direccion1',
        'nombre2',
        'celular2',
        'parentesco2',
        'direccion2',
    ];
}