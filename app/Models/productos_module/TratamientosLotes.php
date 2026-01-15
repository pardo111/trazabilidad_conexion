<?php

namespace App\Models\productos_module;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TratamientosLotes extends Model
{

    protected $primaryKey = 'id';
    protected $table = 'tratamientos_lotes';
    protected $fillable = [
        'tratamiento_id',
        'lote_id',
        'fecha_aplicacion',
        'estado',
        'cantidad_aplicada',
        'unidad_medida'
    ];
    protected $casts = [
        'fecha_aplicacion' => 'date',
        'cantidad_aplicada' => 'float',
        'estado' => 'string',
        'unidad_medida' => 'string',
        'lote_id' => 'integer',
        'tratamiento_id' => 'integer'
    ];
    protected $visible = [
        'id',
        'tratamiento_id',
        'lote_id',
        'fecha_aplicacion',
        'estado',
        'cantidad_aplicada',
        'unidad_medida',
        'tratamiento'
    ];

    public function activoScope($query){
        return $query->where('estado', 'activo');
    }

    public function tratamiento()
    {
        return $this->belongsTo(Tratamientos::class, 'tratamiento_id', 'id');
    }
    public function lote()
    {
        return $this->belongsTo(Lotes::class, 'lote_id', 'id');
    }

    /** @use HasFactory<\Database\Factories\TratamientosLotesFactory> */
    use HasFactory;
}
