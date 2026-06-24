<?php

namespace App\Models\sie_catalogos;

use App\Models\sie_admisiones\Contacto;
use App\Models\sie_alumnos\Alumno;
use App\Models\sie_facturas\Facturas;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pais extends Model
{
    use HasFactory;

    protected $connection = 'sie_catalogos';

    protected $table = 'paises';

    protected $fillable = [
        'clave',
        'nombre',
        'activo_id',
        'nacionalidad',
    ];

    protected $casts = [
        'activo_id' => 'integer',
    ];

    public function alumnos(): HasMany
    {
        return $this->hasMany(Alumno::class, 'pais_id');
    }

    public function contactos(): HasMany
    {
        return $this->hasMany(Contacto::class, 'pais_id');
    }

    public function facturas(): HasMany
    {
        return $this->hasMany(Facturas::class, 'pais_id');
    }
}