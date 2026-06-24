<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserActivityLogDocente extends Model
{
    use HasFactory;

    protected $connection = 'sie_seguridad';

    protected $table = 'user_activity_logs_docentes';

    protected $fillable = [
        'user_id',
        'accion',
        'modulo',
        'ip_address',
        'detalles',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'detalles' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}