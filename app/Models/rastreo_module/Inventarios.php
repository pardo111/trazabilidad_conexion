<?php

namespace App\Models\rastreo_module;

use App\Models\productos_module\Lotes;
use App\Models\productos_module\Productos;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventarios extends Model
{
    protected $table = 'inventarios';
    protected $primaryKey = 'id';
    protected $fillable = [
        'lote_id',
        'establecimiento_id',
        'cantidad_actual',
        'cantidad_minima',
        'cantidad_maxima',
        'estado'
    ];
    protected $casts = [
        'cantidad_actual' => 'decimal:2',
        'cantidad_minima' => 'decimal:2',
        'cantidad_maxima' => 'decimal:2',
        'estado' => 'string',
    ];
    protected $visible = [
        'id',
        'lote_id',
        'establecimiento_id',
        'cantidad_actual',
        'cantidad_minima',
        'cantidad_maxima',
        'estado',
        'lote',
        'establecimiento',
        'stock'// columna generada en consultas calculadas 
    ];

    public function scopeActivo($query)
    {
        return $query->where('estado', 'activo');
    }

    public function lote()
    {
        return $this->belongsTo(Lotes::class, 'lote_id', 'id');
    }


    public function establecimiento()
    {
        return $this->belongsTo(Establecimientos::class, 'establecimiento_id','id');
    }
    /** @use HasFactory<\Database\Factories\InventariosFactory> */
    use HasFactory;
}
