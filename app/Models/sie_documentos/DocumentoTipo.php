<?php

namespace App\Models\sie_documentos;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocumentoTipo extends Model
{
    use HasFactory;

    protected $connection = 'sie_documentos';

    protected $table = 'documentos_tipos';

    protected $fillable = [
        'nombre',
        'descripcion',
        'nombre_archivo',
        'docentes',
        'alumnos',
        'temporal_id',
        'egresados',
    ];

    protected $casts = [
        'docentes' => 'integer',
        'alumnos' => 'integer',
        'temporal_id' => 'integer',
        'egresados' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function documentos(): HasMany
    {
        return $this->hasMany(Documento::class, 'documento_id', 'id');
    }

    public function documentosNivel(): HasMany
    {
        return $this->hasMany(DocumentoNivel::class, 'documento_id', 'id');
    }
}