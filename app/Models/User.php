<?php

namespace App\Models;

use App\Models\sie_alumnos\AlumnoCiclo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Jetstream\HasTeams;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use HasRoles;
    use HasTeams;
    use Notifiable;
    use TwoFactorAuthenticatable;

    protected $connection = 'sie_seguridad';

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'estatus_proceso_inicial',
        'informacion',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    protected $appends = [
        'profile_photo_url',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            //se agrega para que al momento de crear un usuario, el password se encripte automaticamente
            'password' => 'hashed',
        ];
    }

    public function alumnoCiclo(): HasOne
    {
        return $this->hasOne(AlumnoCiclo::class, 'email', 'email')
            ->whereIn('estatus_id', [0, 1])
            ->whereIn('ciclo_id', function ($query) {
                $query->select('id')
                    ->from('sie_catalogos.ciclos')
                    ->where('activo_id', 1);
            })
            ->latestOfMany('ciclo_id');
    }
}