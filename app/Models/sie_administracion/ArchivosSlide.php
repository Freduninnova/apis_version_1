<?php

namespace App\Models\sie_administracion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArchivosSlide extends Model
{
    use HasFactory;

    protected $connection = 'sie_administracion';

    protected $table = 'archivos_slides';

    protected $fillable = [
        'nombre',
        'url_s3',
        'estatus_id',
    ];

    protected $casts = [
        'estatus_id' => 'integer',
    ];
}