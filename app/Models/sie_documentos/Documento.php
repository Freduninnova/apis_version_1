<?php

namespace App\Models\sie_documentos;

use App\Models\sie_alumnos\Alumno;
use App\Models\sie_catalogos\Area;
use App\Models\sie_catalogos\Ciclo;
use App\Models\sie_catalogos\Nivel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Documento extends Model
{
    use HasFactory;

    protected $connection = 'sie_documentos';

    protected $table = 'documentos';

    protected $fillable = [
        'nivel_id',
        'ciclo_id',
        'area_id',
        'documento_id',
        'key_s3',
        'alumno_id',
        'efirma_id',
        'uuid',
        'autorizado_id',
        'origen_id',
        'comentarios',
        'descargado',
        'firmado_id',
    ];

    protected $casts = [
        'nivel_id' => 'integer',
        'ciclo_id' => 'integer',
        'area_id' => 'integer',
        'documento_id' => 'integer',
        'alumno_id' => 'integer',
        'autorizado_id' => 'integer',
        'origen_id' => 'integer',
        'descargado' => 'integer',
        'firmado_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function tipo(): BelongsTo
    {
        return $this->belongsTo(DocumentoTipo::class, 'documento_id', 'id');
    }

    public function alumno(): BelongsTo
    {
        return $this->belongsTo(Alumno::class, 'alumno_id', 'id');
    }

    public function nivel(): BelongsTo
    {
        return $this->belongsTo(Nivel::class, 'nivel_id');
    }

    public function ciclo(): BelongsTo
    {
        return $this->belongsTo(Ciclo::class, 'ciclo_id');
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class, 'area_id');
    }

    public function comentarios(): HasMany
    {
        return $this->hasMany(AlumnoCicloComentario::class, 'documento_id', 'id');
    }
}