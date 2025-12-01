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
    protected $casts = [
        'permisos' =>'string',
        'estado'=>'string'
    ];
    protected $primaryKey = 'id';

    public function usuarios_permisos(){
        return $this->hasMany(UsuariosPermisos::class, 'id_permisos', 'id');
    }


    public function scopeDatos($query){
        return $query->select('id', 'permisos')->activos();
    }


    public function scopeActivos($query){
        return $query->where('estado', 'activo');
    }
}

















/*

autor: Ricardo Presentacion

*/