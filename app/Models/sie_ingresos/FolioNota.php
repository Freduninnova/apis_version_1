<?php

namespace App\Models\sie_ingresos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FolioNota extends Model
{
    use HasFactory;

    protected $connection = 'sie_ingresos';

    protected $table = 'folios_nota_venta';

    protected $fillable = [
        'fecha',
        'tipo',
        'papeleta',
        'numero',
        'ac_id',
        'cancelado_id',
    ];

    protected $casts = [
        'numero' => 'integer',
        'ac_id' => 'integer',
        'cancelado_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}