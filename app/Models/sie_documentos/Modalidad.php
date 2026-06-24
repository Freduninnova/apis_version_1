<?php

namespace App\Models\sie_documentos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Modalidad extends Model
{
    use HasFactory;

    protected $connection = 'sie_documentos';

    protected $table = 'modalidad';

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function alumnoModalidades(): HasMany
    {
        return $this->hasMany(AlumnoModalidad::class, 'modalidad_id', 'id');
    }

    public function submodalidades(): HasMany
    {
        return $this->hasMany(AlumnoModalidad::class, 'submodalidad_id', 'id');
    }

    public function documentosNiveles(): HasMany
    {
        return $this->hasMany(DocumentoNivel::class, 'modalidad_id', 'id');
    }
}