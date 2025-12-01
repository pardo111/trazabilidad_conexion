<?php

namespace App\Models\personas_module;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsuariosPermisos extends Model
{
    /** @use HasFactory<\Database\Factories\UsuariosPermisosFactory> */
    use HasFactory;

    protected $table = 'usuarios_permisos';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id_user',
        'id_permisos',
        'estado'
    ];
    protected $casts = [
        'id_user' => 'int',
        'id_permisos' => 'int',
        'estado' => 'string'
    ];


    public function permiso()
    {
        return $this->belongsTo(Permisos::class, 'id_permisos', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
}


































/*

autor: Ricardo Presentacion

*/