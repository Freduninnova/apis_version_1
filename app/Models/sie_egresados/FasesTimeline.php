<?php

namespace App\Models\sie_egresados;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FasesTimeline extends Model
{
    use HasFactory;

    protected $connection = 'sie_egresados';

    protected $table = 'fases_timeline';

    protected $fillable = [
        'matricula',
        'actividad',
        'usuario_id',
        'sistema',
        'fase',
    ];

    protected $casts = [
        'usuario_id' => 'integer',
        'created_at' => 'datetime',
    ];

    const UPDATED_AT = null;
}