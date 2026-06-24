<?php

namespace App\Models\sie_ingresos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FoliosTransaccion extends Model
{
    use HasFactory;

    protected $connection = 'sie_ingresos';

    protected $table = 'folios_transacciones';

    protected $fillable = [
        'email',
        'ac_id',
        'cancelado_id',
        'justificacion',
    ];

    protected $casts = [
        'ac_id' => 'integer',
        'cancelado_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}