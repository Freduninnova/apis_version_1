<?php

namespace App\Models\sie_catalogos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Si extends Model
{
    use HasFactory;

    protected $connection = 'sie_catalogos';

    protected $table = 'si';

    protected $fillable = [
        'nombre',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}