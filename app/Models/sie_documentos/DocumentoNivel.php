<?php

namespace App\Models\sie_documentos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentoNivel extends Model
{
    use HasFactory;

    protected $connection = 'sie_documentos';

    protected $table = 'documentos_nivel';

    protected $fillable = [
        'nivel_id',
        'ciclo_id',
        'modalidad_id',
        'documento_id',
        'obligatorio',
    ];

    protected $casts = [
        'nivel_id' => 'integer',
        'ciclo_id' => 'integer',
        'modalidad_id' => 'integer',
        'documento_id' => 'integer',
        'obligatorio' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function tipoDoc(): BelongsTo
    {
        return $this->belongsTo(DocumentoTipo::class, 'documento_id');
    }
}