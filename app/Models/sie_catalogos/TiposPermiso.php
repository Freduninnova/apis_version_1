<?php

namespace App\Models\sie_catalogos;

use App\Models\sie_escolares\Permisos;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TiposPermiso extends Model
{
    use HasFactory;

    protected $connection = 'sie_catalogos';

    protected $table = 'tipos_permisos';

    protected $fillable = [
        'nombre',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function permisos(): HasMany
    {
        return $this->hasMany(Permisos::class, 'tipo_permiso_id', 'id');
    }
}