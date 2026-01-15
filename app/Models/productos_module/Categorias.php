<?php

namespace App\Models\productos_module;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categorias extends Model
{
    protected $fillable = [
        'categoria',
        'estado',
    ];
    protected $casts = [
        'estado' => 'string',
        'categoria' => 'string',
    ];
    protected $table = 'categorias';
    protected $primaryKey = 'id';
    protected $visible = [
        'id',
        "categoria",
        "estado"
    ];



    public function scopeActivo($query)
    {
        return $query->where('estado', 'activo');
    }





    public function productos()
    {
        return $this->belongsToMany(
            Productos::class,
            'categorias_productos',
            'categoria_id',
            'producto_id'
        );
    }




    /** @use HasFactory<\Database\Factories\CategoriasFactory> */
    use HasFactory;
}
