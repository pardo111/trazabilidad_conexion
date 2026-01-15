<?php

namespace App\Models\productos_module;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoriasProductos extends Model
{

    protected $table = 'categorias_productos';
    protected $fillable = [
        'categoria_id',
        'producto_id',
        "estado"
    ];

    protected $casts = [
        'categoria_id' => 'integer',
        'producto_id' => 'integer',
        'estado' => 'string',
    ];

    protected $primaryKey = 'id';
    protected $visible = [
        'id',
        'categoria_id',
        'producto_id',
        "estado"
    ];

    public function categorias()
    {
        return $this->belongsTo(Categorias::class, 'categoria_id', 'id');
    }        

    public function productos()
    {
        return $this->belongsTo(Productos::class, 'producto_id', 'id');
    }





    public function activoScope($query)
    {
        return $query->where('estado', 'activo');
    }
    /** @use HasFactory<\Database\Factories\CategoriasProductosFactory> */
    use HasFactory;
}
