<?php

namespace App\Models\sie_institucion;

use App\Models\sie_alumnos\AlumnoCiclo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Administrativo extends Model
{
    use HasFactory;

    protected $connection = 'sie_institucion';

    protected $table = 'administrativos';

    protected $fillable = [
        'google_avatar_url',
        'curp',
        'rfc',
        'nss',
        'prefijo',
        'nombre',
        'apellidos',
        'nombre_renapo',
        'paterno',
        'materno',
        'email',
        'puesto',
        'oficina',
        'organigrama_id',
        'telefono_trabajo',
        'telefono_personal',
        'fecha_nacimiento',
        'estatus_id',
        'orden',
        'titular_id',
        'uuid',
        'firma_key_s3',
        'fotografia_key_s3',
        'revisor',
        'categoria_id',
        'seuninova_id',
    ];

    protected $casts = [
        'organigrama_id' => 'integer',
        'fecha_nacimiento' => 'date',
        'estatus_id' => 'integer',
        'orden' => 'integer',
        'titular_id' => 'integer',
        'revisor' => 'integer',
        'categoria_id' => 'integer',
        'seuninova_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function alumnosCiclos(): HasMany
    {
        return $this->hasMany(AlumnoCiclo::class, 'usuario_id');
    }
}