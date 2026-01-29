<?php

namespace App\Services\rastreo_module;

use App\Models\rastreo_module\registroInventario;

class RegistroInventarios
{


    private registroInventario  $model;
    public function __construct(registroInventario $model)
    {
        $this->model = $model;
    }



    function create ($data){
        return $this->model->create($data);
    }

    function update (int $id , $data){
        $registro = $this->model->findOrFail($id);
        $registro->update($data);
    }

    // function delete(int $id){
    //     $registro = $this->model->findOrFail($id);
    //     $registro->update([]);
    // }

    function getAll()
    {
        return $this->model->all();
    }

    function getPage()
    {
        return $this->model::with(['inventario', 'usuario.persona'])->paginate(10);
    }
}
