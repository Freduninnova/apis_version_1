<?php

namespace App\Models\sie_catalogos;

use App\Models\sie_escolares\Materia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DiplomaQualitas extends Model
{
    use HasFactory;

    protected $connection = 'sie_catalogos';

    protected $table = 'diplomas_qualitas';

    protected $fillable = [
        'nombre',
        'area_id',
        'tipo',
        'path',
        'estatus_id',
    ];

    protected $casts = [
        'area_id' => 'integer',
        'estatus_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function materias(): HasMany
    {
        return $this->hasMany(Materia::class, 'diploma_id', 'id');
    }
}