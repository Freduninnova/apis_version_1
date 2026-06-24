<?php

namespace App\Models\sie_admisiones;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beca extends Model
{
    use HasFactory;
    protected $connection = "sie_admisiones";
    protected $table = 'becas';
}
