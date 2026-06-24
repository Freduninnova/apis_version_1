<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImpersonationLog extends Model
{
    use HasFactory;

    protected $connection = 'sie_seguridad';
    public $timestamps = false;
    protected $table = 'impersonation_logs_alumnos';

    protected $fillable = [
        'impersonator_user_id',
        'ac_idG',
        'started_at',
        'ended_at',
        'ip',
        'user_agent',
    ];

    protected $casts = [
        'started_at' => 'immutable_datetime',
        'ended_at' => 'immutable_datetime',
    ];

    public function impersonator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'impersonator_user_id');
    }

    public function getIsActiveAttribute(): bool
    {
        return is_null($this->ended_at);
    }
}