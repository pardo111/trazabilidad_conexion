<?php

namespace App\Models\personas_module;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\personas_module\UsuariosPermisos;

class Permisos extends Model
{
    /** @use HasFactory<\Database\Factories\PermisosFactory> */
    use HasFactory;
    protected $table = 'permisos';
    protected $fillable = [
        'permisos',
        'estado'
    ];
    protected $visible = [
        "permisos",
        "id"
    ];
    protected $casts = [
        'permisos' => 'string',
        'estado' => 'string'
    ];
    protected $primaryKey = 'id';


    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'usuarios_permisos',
            'id_permisos',
            'id_user'
        );
    }
    public function scopeDatos($query)
    {
        return $query->select('id', 'permisos')->activos();
    }


    public function scopeActivos($query)
    {
        return $query->where('estado', 'activo');
    }
}

















/*

autor: Ricardo Presentacion

*/