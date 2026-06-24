<?php

namespace App\Models\sie_egresados;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CedulaPreegreso extends Model
{
    use HasFactory;

    protected $connection = 'sie_egresados';

    protected $table = 'cedulas_preegreso';

    protected $fillable = [
        'matricula',
        'estatus_id',
    ];

    protected $casts = [
        'estatus_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}