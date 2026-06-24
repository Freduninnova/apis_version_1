<?php

namespace App\Models\sie_institucion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organigrama extends Model
{
    use HasFactory;

    protected $connection = 'sie_institucion';

    protected $table = 'organigrama';

    protected $fillable = [
        'padre_id',
        'nombre',
        'nombre_corto',
        'orden',
        'titular',
        'correo',
        'estatus_id',
        'visible_id',
    ];

    protected $casts = [
        'padre_id' => 'integer',
        'orden' => 'integer',
        'estatus_id' => 'integer',
        'visible_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function administrativos(): HasMany
    {
        return $this->hasMany(Administrativo::class, 'organigrama_id', 'id');
    }
}