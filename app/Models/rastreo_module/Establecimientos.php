<?php

namespace App\Models\rastreo_module;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Establecimientos extends Model
{
    protected $table = 'establecimientos';
    protected $primaryKey = 'id';
    protected $fillable = [
        'latitud',
        'longitud',
        'establecimiento',
        'direccion',
        'estado',
        'tipo',
        'pais'
    ];
    protected $casts = [
        'latitud' => 'decimal:7',
        'longitud' => 'decimal:7',
        'estado' => 'string',
        'tipo' => 'string',
        'pais' => 'string',
        'establecimiento' => 'string',
        'direccion' => 'string',
    ];
    protected $visible = [
        'id',
        'latitud',
        'longitud',
        'establecimiento',
        'direccion',
        'estado',
        'tipo',
        'pais',
    ];


    public function scopeActivo($query)
    {
        return $query->where('estado', 'ACTIVO');
    }


    public function inventarios()
    {
        return $this->hasMany(Inventarios::class, 'establecimiento_id', 'id');
    }

    public function movimientosInventarios()
    {
        return $this->hasMany(MovimientosInventarios::class, 'establecimiento_origen_id', 'id')
                    ->orWhere('establecimiento_destino_id', $this->id);
    }


    /** @use HasFactory<\Database\Factories\EstablecimientosFactory> */
    use HasFactory;
}
