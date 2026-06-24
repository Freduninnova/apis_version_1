<?php

namespace App\Models\sie_control;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    use HasFactory;

    protected $connection = 'sie_control';

    protected $table = 'asistencia';

    protected $fillable = [
        'gf_id',
        'tipo',
        'alumno_id',
        'observaciones',
    ];

    protected $casts = [
        'gf_id' => 'integer',
        'tipo' => 'integer',
        'alumno_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}