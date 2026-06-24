<?php

namespace App\Models\sie_documentos;

use App\Models\sie_alumnos\AlumnoCiclo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlumnoCicloComentario extends Model
{
    use HasFactory;

    protected $connection = 'sie_documentos';

    protected $table = 'documentos_comentarios';

    protected $fillable = [
        'ac_id',
        'documento_id',
        'comentarios',
        'usuario_id',
    ];

    protected $casts = [
        'ac_id' => 'integer',
        'documento_id' => 'integer',
        'usuario_id' => 'integer',
        'created_at' => 'datetime',
    ];

    const UPDATED_AT = null;

    public function alumnoCiclo(): BelongsTo
    {
        return $this->belongsTo(AlumnoCiclo::class, 'ac_id', 'id');
    }

    public function documento(): BelongsTo
    {
        return $this->belongsTo(Documento::class, 'documento_id', 'id');
    }
}