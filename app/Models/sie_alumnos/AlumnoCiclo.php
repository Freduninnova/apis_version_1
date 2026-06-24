<?php

namespace App\Models\sie_alumnos;

use App\Models\sie_alumnos\ProcesoTitulacion;
use App\Models\sie_catalogos\Area;
use App\Models\sie_catalogos\Ciclo;
use App\Models\sie_catalogos\Grado;
use App\Models\sie_catalogos\Grupo;
use App\Models\sie_catalogos\Nivel;
use App\Models\sie_catalogos\Periodo;
use App\Models\sie_catalogos\Turno;
use App\Models\sie_egresados\AlumnosEgresados;
use App\Models\sie_escolares\Calificacion;
use App\Models\sie_facturas\DetallesFaturas;
use App\Models\sie_ingresos\Ingreso;
use App\Models\sie_institucion\Administrativo;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AlumnoCiclo extends Model
{
    use HasFactory;

    protected $connection = 'sie_alumnos';

    protected $table = 'alumnos_ciclos';

    protected $fillable = [
        'nivel_id',
        'ciclo_id',
        'area_id',
        'grado_id',
        'grupo_id',
        'turno_id',
        'periodo_id',
        'matricula',
        'alumno_id',
        'estatus_id',
        'subestatus',
        'email',
        'fecha_ingreso',
        'tipo_ingreso',
        'usuario_id',
        'uuid',
        '_visto',
        '_revisar',
        '_beca',
        'neo_id',
        'comentarios',
        'promedio',
        'reprobadas',
        'esbeca',
        'repite',
        'materias',
    ];

    protected $casts = [
        'nivel_id' => 'integer',
        'ciclo_id' => 'integer',
        'area_id' => 'integer',
        'grupo_id' => 'integer',
        'turno_id' => 'integer',
        'periodo_id' => 'integer',
        'alumno_id' => 'integer',
        'estatus_id' => 'integer',
        'usuario_id' => 'integer',
        '_visto' => 'integer',
        '_revisar' => 'integer',
        '_beca' => 'integer',
        'promedio' => 'decimal:1',
        'reprobadas' => 'integer',
        'esbeca' => 'integer',
        'repite' => 'integer',
        'materias' => 'integer',
        'fecha_ingreso' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function periodo(): BelongsTo
    {
        return $this->belongsTo(Periodo::class, 'periodo_id');
    }

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class, 'area_id');
    }

    public function grupo(): BelongsTo
    {
        return $this->belongsTo(Grupo::class, 'grupo_id');
    }

    public function nivel(): BelongsTo
    {
        return $this->belongsTo(Nivel::class, 'nivel_id');
    }

    public function grado(): BelongsTo
    {
        return $this->belongsTo(Grado::class, 'grado_id');
    }

    public function alumno(): BelongsTo
    {
        return $this->belongsTo(Alumno::class, 'alumno_id');
    }

    public function ciclo(): BelongsTo
    {
        return $this->belongsTo(Ciclo::class, 'ciclo_id');
    }

    public function turno(): BelongsTo
    {
        return $this->belongsTo(Turno::class, 'turno_id');
    }

    public function facturas(): HasMany
    {
        return $this->hasMany(DetallesFaturas::class, 'ac_id');
    }

    public function ingresos(): HasMany
    {
        return $this->hasMany(Ingreso::class, 'ac_id', 'id');
    }

    public function calificaciones(): HasMany
    {
        return $this->hasMany(Calificacion::class, 'matricula', 'matricula');
    }

    public function administrativo(): BelongsTo
    {
        return $this->belongsTo(Administrativo::class, 'usuario_id');
    }

    public function procesoTitulacion(): HasOne
    {
        return $this->hasOne(ProcesoTitulacion::class, 'matricula', 'matricula');
    }

    public function userAlumno(): BelongsTo
    {
        return $this->belongsTo(User::class, 'email', 'email');
    }

    public function alumnoEgresado(): HasOne
    {
        return $this->hasOne(AlumnosEgresados::class, 'matricula', 'matricula');
    }
}