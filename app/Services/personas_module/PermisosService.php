<?php

namespace App\Services\personas_module;

use App\Models\personas_module\Permisos;

class PermisosService
{

    private $model;

    /**
     * Servicio para gestionar los permisos.
     */
    public function __construct(Permisos $model)
    {
        $this->model = $model;
    }




    /**
     * Crea un nuevo permiso.
     *
     * @param string $data
     * @return Permisos
     * @throws \Exception Si el permiso ya existe.
     * 
     * 
     * @tested 2025-11-30
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 201 correctamente.
     * 
     */
    public function create(string $data)
    {
        $permisos = $this->model::where('permisos', $data)->first();
        if ($permisos) {
            if ($permisos->estado === 'inactivo') {
                $permisos->update([
                    'estado' => 'activo'
                ]);
                return $permisos;
            }
            throw new \Exception("El permiso ya existe");
        }

        return $this->model::create(["permisos" => $data])->datos()->first();
    }






    /**
     * Actualiza un permiso por ID.
     *
     * @should_to_do debo de cambiar que todos los parametros dejen de ser array... que perra weba
     * 
     * @param int $id
     * @param array $data
     * @return Permisos
     * 
     * 
     * @tested 2025-11-30
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     */
    public function update(int $id, array $data)
    {
        $permisos = $this->model::findOrFail($id);
        $permisos->update($data);
        return $permisos->refresh()->datos()->first();
    }





    /**
     * Desactiva un permiso por ID.
     *
     * @param int $id
     * @return void
     * 
     * 
     * @tested 2025-12-01
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 204 correctamente.
     */
    public function desactivate(int $id)
    {
        $permiso = $this->model::findOrFail($id);
        $permiso->update(['estado' => 'inactivo']);
    }


    /**
     * Restaura un permiso desactivado por ID.
     *
     * @param int $id
     * @return Permisos
     * 
     * @tested 2025-12-01
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     * 
     */
    public function activate(string $permiso)
    {
        $permiso_restaurado = $this->model::where('permisos', $permiso)->firstOrFail();
        $permiso_restaurado->update(['estado' => 'activo']);
        return $permiso_restaurado->refresh()->datos()->first();
    }


    /**
     * Obtiene todos los permisos activos.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     * 
     * @tested 2025-11-30
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     * 
     */
    public function getAllPermisos()
    {
        return $this->model::datos()->get();
    }







    /**
     * Obtiene un permiso por ID.
     *
     * @param int $id
     * @return Permisos
     * 
     * 
     * @tested 2025-12-01
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     * 
     */
    public function getById(int $id)
    {
        return $this->model::datos()->where('id', $id)->firstOrFail();
    }
}





















/*

autor: Ricardo Presentacion

*/
