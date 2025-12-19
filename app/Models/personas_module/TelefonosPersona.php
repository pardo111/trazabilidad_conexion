<?php

namespace App\Models\personas_module;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TelefonosPersona extends Model
{
    /** @use HasFactory<\Database\Factories\TelefonosPersonaFactory> */
    use HasFactory;

    protected $table = 'telefonos_personas';
    protected $primaryKey = 'id';
    protected $fillable = [
        'telefono',
        'pais',
        'estado',
        'id_persona'
    ];
    protected $visible =  [
        'id',
        'telefono',
        'pais',
        'id_persona'
    ];
    protected $casts  = [
        'telefono' => "string",
        'pais' => 'string',
        'estado' => 'string',
        'id_persona' => 'int'
    ];

    public function persona()
    {
        return $this->belongsTo(Personas::class, 'id_persona', 'id');
    }

    public function scopeActivo($query)
    {
        return $query
            ->where('estado', 'activo');
    }

    public function scopeDatos($query)
    {
        return $query
            ->select('id', 'id_persona', 'telefono', 'pais')
            ->activo();
    }
}



















/*

autor: Ricardo Presentacion

*/