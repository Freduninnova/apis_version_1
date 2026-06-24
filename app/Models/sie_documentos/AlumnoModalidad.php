<?php

namespace App\Models\sie_documentos;

use App\Models\sie_catalogos\Area;
use App\Models\sie_catalogos\Modalidad;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlumnoModalidad extends Model
{
    use HasFactory;

    protected $connection = 'sie_documentos';

    protected $table = 'alumnos_modalidad';

    protected $fillable = [
        'curp',
        'area_id',
        'modalidad_id',
        'submodalidad_id',
        'fecha_firma',
        'fecha_limite',
    ];

    protected $casts = [
        'area_id' => 'integer',
        'modalidad_id' => 'integer',
        'submodalidad_id' => 'integer',
        'fecha_firma' => 'date',
        'fecha_limite' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class, 'area_id');
    }

    public function modalidad(): BelongsTo
    {
        return $this->belongsTo(Modalidad::class, 'modalidad_id');
    }

    public function submodalidad(): BelongsTo
    {
        return $this->belongsTo(Modalidad::class, 'submodalidad_id');
    }
}