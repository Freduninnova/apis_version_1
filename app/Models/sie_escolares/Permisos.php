<?php

namespace App\Models\sie_escolares;

use App\Models\sie_catalogos\TiposPermiso;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Permisos extends Model
{
    use HasFactory;

    protected $connection = 'sie_escolares';

    protected $table = 'permisos';

    protected $fillable = [
        'ac_id',
        'materia_id',
        'fecha',
        'motivo',
        'justificante_drive_id',
        'tipo_permiso_id',
    ];

    protected $casts = [
        'ac_id' => 'integer',
        'materia_id' => 'integer',
        'fecha' => 'date',
        'tipo_permiso_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function materia(): BelongsTo
    {
        return $this->belongsTo(Materia::class, 'materia_id');
    }

    public function tipoPermiso(): BelongsTo
    {
        return $this->belongsTo(TiposPermiso::class, 'tipo_permiso_id');
    }
}