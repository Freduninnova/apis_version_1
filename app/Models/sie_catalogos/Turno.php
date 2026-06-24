<?php

namespace App\Models\sie_catalogos;

use App\Models\sie_alumnos\AlumnoCiclo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Turno extends Model
{
    use HasFactory;

    protected $connection = 'sie_catalogos';

    protected $table = 'turnos';

    protected $fillable = [
        'nombre',
        'estatus_id',
        'formal',
        'continua',
    ];

    protected $casts = [
        'estatus_id' => 'integer',
        'formal' => 'integer',
        'continua' => 'integer',
    ];

    public function alumnosCiclos(): HasMany
    {
        return $this->hasMany(AlumnoCiclo::class, 'turno_id');
    }
}