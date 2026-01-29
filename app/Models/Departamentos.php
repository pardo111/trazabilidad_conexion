<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Departamentos extends Model
{
    //

    protected $table = 'departamentos';
    protected $hidden = ['estado'];


    public function municipio (){
       return $this->HasMany(Municipio::class,'departamento_id','id'); 
    }
}
