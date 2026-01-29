<?php

namespace App\Http\Controllers;

use App\Models\Departamentos;
use App\Models\Distrito;
use App\Models\Municipio;
use Illuminate\Http\Request;

class DireccionController extends Controller
{
    
    public function getAllDepartamentos(){
        return Departamentos::all();
    }

    public function getByDepartamento(int $id){
        return Municipio::with(['departamento'])->where('departamento_id',$id)->get();
    }
  public function getByMunicipio(int $id){
        return Distrito::with(['municipio'])->where('municipio_id',$id)->get();
    }
    
}
