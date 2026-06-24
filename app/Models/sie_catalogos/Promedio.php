<?php

namespace App\Models\sie_catalogos;

use App\Models\sie_admisiones\EstudiosAnteriore;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Promedio extends Model
{
    use HasFactory;

    protected $connection = 'sie_catalogos';

    protected $table = 'promedios';

    protected $fillable = [
        'nombre',
        'activo_id',
    ];

    protected $casts = [
        'activo_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function estudiosAnteriores(): HasMany
    {
        return $this->hasMany(EstudiosAnteriore::class, 'promedio_id');
    }
}