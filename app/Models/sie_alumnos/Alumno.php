<?php

namespace App\Models\sie_alumnos;

use App\Models\sie_catalogos\Estado;
use App\Models\sie_catalogos\Pais;
use App\Models\sie_documentos\Documento;
use App\Models\sie_facturas\Facturas;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alumno extends Model
{
    use HasFactory;

    protected $connection = 'sie_alumnos';

    protected $table = 'alumnos';

    protected $fillable = [
        'curp',
        'curp_temporal',
        'rfc',
        'nombreescolar',
        'nombrecompleto',
        'nombre',
        'paterno',
        'materno',
        'fechanacimiento',
        'sexo',
        'estado_id',
        'estado',
        'municipio_id',
        'nacionalidad',
        'numeroextranjero',
        'estatus_id',
        'uuid',
        'origen',
    ];

    protected $casts = [
        'fechanacimiento' => 'date',
        'estado_id' => 'integer',
        'estatus_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function pais(): BelongsTo
    {
        return $this->belongsTo(Pais::class, 'pais_id', 'id');
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(Estado::class, 'estado_id', 'id');
    }

    public function documentos(): HasMany
    {
        return $this->hasMany(Documento::class, 'alumno_id', 'id');
    }

    public function facturas(): HasMany
    {
        return $this->hasMany(Facturas::class, 'curp', 'curp');
    }
}