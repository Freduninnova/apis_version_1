<?php

namespace App\Models\sie_documentos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentoTitulacion extends Model
{
    use HasFactory;

    protected $connection = 'sie_documentos';

    protected $table = 'documentos_titulacion';

    protected $fillable = [
        'fase_id',
        'nivel_id',
        'documento_id',
        'valor',
        'orden',
    ];

    protected $casts = [
        'fase_id' => 'integer',
        'nivel_id' => 'integer',
        'documento_id' => 'integer',
        'valor' => 'integer',
        'orden' => 'integer',
        'updated_at' => 'datetime',
    ];

    const CREATED_AT = null;

    public function detalleDocumento(): BelongsTo
    {
        return $this->belongsTo(DocumentoTipo::class, 'documento_id', 'id');
    }
}