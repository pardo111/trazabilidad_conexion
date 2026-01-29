<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Municipio extends Model
{
    protected $table = 'municipios';


    public function departamento()
    {
        return $this->belongsTo(Departamentos::class, 'departamento_id', 'id');
    }
    public function distrito()
    {
        return $this->hasMany(Distrito::class);
    }
}
