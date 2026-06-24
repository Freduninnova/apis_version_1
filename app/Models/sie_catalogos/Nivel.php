<?php

namespace App\Models\sie_catalogos;

use App\Models\sie_admisiones\EstudiosAnteriore;
use App\Models\sie_costos\Otros;
use App\Models\sie_documentos\Documento;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Nivel extends Model
{
    use HasFactory;

    protected $connection = 'sie_catalogos';

    protected $table = 'niveles';

    protected $fillable = [
        'nombre',
        'estatus_id',
        'estudios_id',
    ];

    protected $casts = [
        'estatus_id' => 'integer',
        'estudios_id' => 'integer',
    ];

    public function otros(): HasMany
    {
        return $this->hasMany(Otros::class, 'nivel_id', 'id');
    }

    public function documentos(): HasMany
    {
        return $this->hasMany(Documento::class, 'nivel_id', 'id');
    }

    public function estudiosAnteriores(): HasMany
    {
        return $this->hasMany(EstudiosAnteriore::class, 'nivel_id', 'id');
    }
}