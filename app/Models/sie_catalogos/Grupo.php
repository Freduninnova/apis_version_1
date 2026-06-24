<?php

namespace App\Models\sie_catalogos;

use App\Models\sie_alumnos\AlumnoCiclo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Grupo extends Model
{
    use HasFactory;

    protected $connection = 'sie_catalogos';

    protected $table = 'grupos';

    protected $fillable = [
        'nombre',
        'activo_id',
    ];

    protected $casts = [
        'activo_id' => 'integer',
    ];

    public function alumnos(): HasMany
    {
        return $this->hasMany(AlumnoCiclo::class, 'grupo_id');
    }
}