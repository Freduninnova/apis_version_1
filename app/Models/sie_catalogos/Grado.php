<?php

namespace App\Models\sie_catalogos;

use App\Models\sie_alumnos\AlumnoCiclo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Grado extends Model
{
    use HasFactory;

    protected $connection = 'sie_catalogos';

    protected $table = 'grados';

    protected $fillable = [
        'nombre',
        'alternativo',
        'alternativo2',
        'activo_id',
    ];

    protected $casts = [
        'nombre' => 'integer',
        'activo_id' => 'integer',
    ];

    public function alumnos(): HasMany
    {
        return $this->hasMany(AlumnoCiclo::class, 'grado_id');
    }

    public function grados(): HasMany
    {
        return $this->hasMany(Grado::class, 'grado_id');
    }
}