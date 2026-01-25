<?php

namespace App\Models\personas_module;

use App\Models\personas_module\CorreoPersona;
use App\Models\personas_module\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personas extends Model
{

    /** @use HasFactory<\Database\Factories\PersonasFactory> */
    use HasFactory;

    protected $table = 'personas';
    protected $fillable = [
        'nombres',
        'apellidos',
        'DUI',
        'direccion',
        'estado',
        'municipio_id'
    ];

    protected $visible = [
        'id',
        'nombres',
        'apellidos',
        'direccion',
        'DUI',
        'telefono_persona',
        'user',
                'municipio_id'

    ];
    protected $casts = [
        'nombres' => 'string',
        'apellidos' => 'string',
        'DUI' => 'string',
        'direccion' => 'string',
        'estado' => 'string'
    ];
    protected $primaryKey = 'id';


    public function user()
    {
        return $this->hasMany(User::class, 'id_persona', 'id');
    }

    public function correo_persona()
    {
        return $this->hasMany(CorreoPersona::class, 'id_persona', 'id')->datos();
    }

    public function telefono_persona()
    {
        return $this->hasMany(TelefonosPersona::class, 'id_persona', 'id')->datos();
    }



    #scopes
    public function scopeActivo($query)
    {
        return $query->where('estado', 'activo');
    }

    public function scopeDatos($query)
    {
        return $query->select(
            'id',
            'nombres',
            'apellidos',
            'direccion',
            'DUI'
        )
            ->with(['correo_persona', 'telefono_persona'])
            ->activo();
    }
}




















/*

autor: Ricardo Presentacion

*/