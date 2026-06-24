<?php

namespace App\Models\sie_docentes;

use App\Models\sie_control\GrupoMateria;
use App\Models\sie_escolares\Calificacion;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Docente extends Model
{
    use HasFactory;

    protected $connection = 'sie_docentes';

    protected $table = 'docentes';

    protected $fillable = [
        'curp',
        'rfc',
        'nss',
        'prefijo',
        'nombre',
        'nombre_renapo',
        'paterno',
        'materno',
        'fecha_nacimiento',
        'email',
        'email_personal',
        'telefono_movil',
        'telefono_fijo',
        'pais_id',
        'estado_id',
        'domicilio',
        'sexo',
        'sexo_id',
        'rea',
        'SNI',
        'SEI',
        'fecha_ingreso',
        'ubicacion_id',
        'motivo_baja',
        'experiencia',
        'estatus_id',
        'finanzas_regimen_id',
        'finanzas_banco',
        'finanzas_cuenta',
        'finanzas_clabe',
        'finanzas_swift',
        'identificacion_emite',
        'identificacion_numero',
        'uuid',
        'renapo',
        's3_firma',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
        'pais_id' => 'integer',
        'estado_id' => 'integer',
        'sexo_id' => 'integer',
        'fecha_ingreso' => 'date',
        'ubicacion_id' => 'integer',
        'estatus_id' => 'integer',
        'finanzas_regimen_id' => 'integer',
        'renapo' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function calificaciones(): HasMany
    {
        return $this->hasMany(Calificacion::class, 'docente_id', 'id');
    }

    public function grupoMaterias(): HasMany
    {
        return $this->hasMany(GrupoMateria::class, 'docente_id', 'id');
    }
}