<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TelefonosPersona extends Model
{
    /** @use HasFactory<\Database\Factories\TelefonosPersonaFactory> */
    use HasFactory;

    protected $table = 'telefonos_persona';
    protected $primaryKey = 'id';
    protected $fillable = [
        'telefono',
        'pais',
        'estado',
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
            ->select('id', 'persona_id', 'telefono', 'pais')
            ->activo();
    }
}
