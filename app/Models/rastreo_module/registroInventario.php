<?php

namespace App\Models\rastreo_module;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\personas_module\User ;
use App\Models\rastreo_module\Inventarios;

class registroInventario extends Model
{

    protected $table = 'registro_inventarios';
    protected $primaryKey = 'id';
    protected $fillable = [
        'inventario_id',
        'cantidad_anterior',
        'cantidad_nueva',
        'tipo_cambio',
        'usuario_id',
    ];
    protected $casts = [
        'cantidad_anterior' => 'decimal:2',
        'cantidad_nueva' => 'decimal:2',
    ];
    protected $visible = [
        'id',
        'inventario_id',
        'cantidad_anterior',
        'cantidad_nueva',
        'tipo_cambio',
        'usuario_id',
        'inventario',
        'usuario'
    ];


    public function inventario()
    {
        return $this->belongsTo(Inventarios::class, 'inventario_id','id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id', 'id');
    }
    
    


    /** @use HasFactory<\Database\Factories\RegistroInventarioFactory> */
    use HasFactory;
}
