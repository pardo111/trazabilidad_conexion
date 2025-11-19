<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CorreoPersona extends Model
{
    /** @use HasFactory<\Database\Factories\CorreoPersonaFactory> */
    use HasFactory;


    protected $table = 'correo_persona';
    protected $primaryKey = 'id';
    protected $fillable = [
        'correo',
        'estado',
        'id_persona'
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
            ->select('id', 'persona_id', 'correo')
            ->activo();
    }
}
