<?php

namespace App\Models\rastreo_module;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\productos_module\Lotes;
use App\Models\personas_module\User;

class MovimientosInventarios extends Model
{

    protected $table = 'movimientos_inventarios';
    protected $primaryKey = 'id';
    protected $fillable = [
        'lote_id',
        'establecimiento_origen_id',
        'establecimiento_destino_id',
        'cantidad_movida',
        'fecha_movimiento',
        'tipo_movimiento',
        'observaciones',
        'estado',
        'usuario_id',
        'fecha_llego',
        'codigo_rastreo'
    ];

    protected $casts = [
        'fecha_movimiento' => 'date',
        'fecha_llego' => 'datetime',
    ];

    protected $visible = [
        'id',
        'lote_id',
        'establecimiento_origen_id',
        'establecimiento_destino_id',
        'cantidad_movida',
        'fecha_movimiento',
        'tipo_movimiento',
        'observaciones',
        'estado',
        'usuario_id',
        'fecha_llego',
        'lote',
        'establecimientoOrigen',
        'establecimientoDestino',
        'usuario',
        'codigo_rastreo'
    ];

    public function lote()
    {
        return $this->belongsTo(Lotes::class, 'lote_id');
    }
    public function establecimientoOrigen()
    {
        return $this->belongsTo(Establecimientos::class, 'establecimiento_origen_id');
    }
    public function establecimientoDestino()
    {
        return $this->belongsTo(Establecimientos::class, 'establecimiento_destino_id');
    }
    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    /** @use HasFactory<\Database\Factories\MovimientosInventariosFactory> */
    use HasFactory;
}
