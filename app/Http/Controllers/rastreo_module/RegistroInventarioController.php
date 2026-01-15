<?php

namespace App\Http\Controllers\rastreo_module;

use App\Http\Controllers\Controller;
use App\Models\registroInventario;
use App\Services\rastreo_module\RegistroInventarios;
use Illuminate\Http\Request;

class RegistroInventarioController extends Controller
{
   private RegistroInventarios $service;

   public function __construct(RegistroInventarios $service){
        $this->service= $service;
   }


   function getAll()
    {
        return $this->service->getAll();
    }

    function getPage()
    {
        return $this->service->getPage();
    }

}
