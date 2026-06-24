<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserActivityLog extends Model
{
    use HasFactory;

    protected $connection = 'sie_seguridad';

    protected $table = 'user_activity_logs';

    protected $fillable = [
        'user_id',
        'accion',
        'modulo',
        'ip_address',
        'detalles',
        'suplantacion',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'detalles' => 'array',
        'suplantacion' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}