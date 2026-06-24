<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserStatusChange extends Model
{
    use HasFactory;

    protected $connection = 'sie_seguridad';

    protected $table = 'user_status_changes';

    protected $fillable = [
        'user_id',
        'from_status',
        'to_status',
        'changed_at',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'changed_at' => 'datetime',
    ];
}