<?php

namespace App\Models\sie_catalogos;

use App\Models\sie_admisiones\Contacto;
use App\Models\sie_alumnos\Alumno;
use App\Models\sie_facturas\Facturas;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Estado extends Model
{
    use HasFactory;

    protected $connection = 'sie_catalogos';

    protected $table = 'estados';

    protected $fillable = [
        'estado_id',
        'nombre',
        'pais_id',
    ];

    protected $casts = [
        'estado_id' => 'integer',
        'pais_id' => 'integer',
    ];

    public function alumnos(): HasMany
    {
        return $this->hasMany(Alumno::class, 'estado_id');
    }

    public function contactos(): HasMany
    {
        return $this->hasMany(Contacto::class, 'estado_id');
    }

    public function facturas(): HasMany
    {
        return $this->hasMany(Facturas::class, 'estado_id');
    }
}