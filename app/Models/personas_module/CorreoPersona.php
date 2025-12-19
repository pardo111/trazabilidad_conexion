<?php

namespace App\Models\personas_module;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CorreoPersona extends Model
{
    /** @use HasFactory<\Database\Factories\CorreoPersonaFactory> */
    use HasFactory;


    protected $table = 'correo_personas';
    protected $primaryKey = 'id';
    protected $fillable = [
        'email',
        'estado',
        'id_persona'
    ];
    protected $visible = [
        "id",
        "id_persona",
        "email",
        "persona"
    ];
    protected $casts = [
        'correo' => "string",
        'estado' => "string",
        'id_persona' => "int"
    ];

    public function persona()
    {
        return $this->belongsTo(Personas::class, 'id_persona', 'id');
    }

    //scopes, trucazo que es esta mamada la neta
    public function scopeActivo($query)
    {
        return $query->where('estado', 'activo');
    }

    public function scopeDatos($query)
    {
        return $query
            ->with(['persona'])
            ->activo();
    }
}
























/*

autor: Ricardo Presentacion

*/