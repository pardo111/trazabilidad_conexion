<?php

namespace App\Models\productos_module;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tratamientos extends Model
{
    protected $table = 'tratamientos';
    protected $primaryKey = 'id';
    protected $fillable = [
        'tratamiento',
        'tipo',
        'estado'
    ];
    protected $casts = [
        'estado' => 'string',
        'tipo' => 'string',
        'tratamiento' => 'string'
    ];
    protected $visible = [
        'id',
        'tratamiento',
        'tipo'
    ];


    public function scopeActivo($query)
    {
        return $query->where('estado', 'activo');
    }

    public function tratamientosLotes()
    {
        return $this->hasMany(tratamientosLotes::class, 'tratamiento_id', 'id');
    }


    /** @use HasFactory<\Database\Factories\TratamientosFactory> */
    use HasFactory;
}
