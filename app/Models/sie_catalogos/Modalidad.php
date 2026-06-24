<?php

namespace App\Models\sie_catalogos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Modalidad extends Model
{
    use HasFactory;

    protected $connection = 'sie_catalogos';

    protected $table = 'modalidades';

    protected $fillable = [
        'nombre',
        'estatus_id',
    ];

    protected $casts = [
        'estatus_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function areas(): HasMany
    {
        return $this->hasMany(Area::class, 'modalidad_id');
    }
}