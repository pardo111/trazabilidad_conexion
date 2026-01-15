<?php

namespace App\Models\productos_module;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lotes extends Model
{

    protected $table = 'lotes';
    protected $primaryKey = 'id';
    protected $fillable = [
        'estado',
        'unidad_medida',
        'cantidad',
        'fecha_siembra',
        'fecha_cosecha',
        'producto_id',
        'persona_id',
    ];
    protected $casts = [
        'fecha_siembra' => 'date',
        'fecha_cosecha' => 'date',
        'cantidad' => 'decimal:2',
        'estado' => 'string',
        'unidad_medida' => 'string',
        'producto_id' => 'integer',
        'persona_id' => 'integer',
    ];
    protected $visible = [
        'id',
        'estado',
        'unidad_medida',
        'cantidad',
        'fecha_siembra',
        'fecha_cosecha',
        'producto_id',
        'persona_id',
        'tratamientos_lotes',
        'persona',
        'producto',
        'tratamientos'
    ];


    public function scopeActivo ($query){
        return $query->where('estado', 'activo');
    }

    public function producto()
    {
        return $this->belongsTo(Productos::class, 'producto_id', 'id');
    }   

    public function persona()
    {
        return $this->belongsTo(\App\Models\personas_module\Personas::class, 'persona_id', 'id');
    }
    public function tratamientos()
    {
        return $this->hasMany(TratamientosLotes::class, 'lote_id', 'id');
    }


    /** @use HasFactory<\Database\Factories\LotesFactory> */
    use HasFactory;
}
