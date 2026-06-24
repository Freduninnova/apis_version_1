<?php

namespace App\Models\sie_egresados;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlumnosEgresados extends Model
{
    use HasFactory;

    protected $connection = 'sie_egresados';

    protected $table = 'alumnos_egresados';

    protected $fillable = [
        'matricula',
        'preegreso',
        'constancia',
        'certificado',
        'acta',
        'titulo',
        'modalidad_titulacion',
        'folio_certificado',
        'tramite_administrativo',
        'pago_titulacion',
        'periodo',
        'generacion',
        'email_estatus',
    ];

    protected $casts = [
        'preegreso' => 'integer',
        'constancia' => 'integer',
        'certificado' => 'integer',
        'acta' => 'integer',
        'titulo' => 'integer',
        'tramite_administrativo' => 'decimal:2',
        'pago_titulacion' => 'decimal:2',
        'generacion' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}