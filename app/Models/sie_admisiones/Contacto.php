<?php

namespace App\Models\sie_admisiones;

use App\Models\sie_catalogos\Estado;
use App\Models\sie_catalogos\Pais;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contacto extends Model
{
    use HasFactory;

    protected $connection = 'sie_admisiones';

    protected $table = 'contactos';

    protected $fillable = [
        'curp',
        'relacion_id',
        'tutor_id',
        'nombre',
        'estadocivil_id',
        'lugar_nacimiento',
        'pais_id',
        'estado_id',
        'municipio_id',
        'localidad_id',
        'direccion',
        'telefono_celular',
        'identificacion_oficial_id',
        'institucion_emite',
        'numero_identificacion',
        'trabajo_empresa',
        'trabajo_email',
        'trabajo_telefono',
        'trabajo_direccion',
    ];

    protected $casts = [
        'relacion_id' => 'integer',
        'tutor_id' => 'integer',
        'estadocivil_id' => 'integer',
        'pais_id' => 'integer',
        'estado_id' => 'integer',
        'municipio_id' => 'integer',
        'localidad_id' => 'integer',
        'identificacion_oficial_id' => 'integer',
    ];

    public function pais(): BelongsTo
    {
        return $this->belongsTo(Pais::class, 'pais_id', 'id');
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(Estado::class, 'estado_id', 'id');
    }
}