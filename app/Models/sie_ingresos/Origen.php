<?php

namespace App\Models\sie_ingresos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Origen extends Model
{
    use HasFactory;

    protected $connection = 'sie_ingresos';

    protected $table = 'origenes';

    protected $fillable = [
        'nombre',
        'estatus_id',
    ];

    protected $casts = [
        'estatus_id' => 'integer',
    ];
}