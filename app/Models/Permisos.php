<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\UsuariosPermisos;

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
}
