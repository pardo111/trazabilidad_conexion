<?php

namespace App\Services;

use App\Models\Permisos;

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
     * @param array $data
     * @return Permisos
     */
    public function create(array $data)
    {
        $permisos = $this->model::where('permisos', $data['permisos'])->first();
        if ($permisos) {
            if ($permisos->estado === 'inactivo') {
                $permisos->update([
                    'estado' => 'activo',
                    ...$data
                ]);
                return $permisos;
            }
            throw new \Exception("El permiso ya existe");
        }

        return $this->model::create($data);
    }






    /**
     * Actualiza un permiso por ID.
     *
     * @param int $id
     * @param array $data
     * @return Permisos
     */
    public function update(int $id, array $data)
    {
        $permisos = $this->model::findOrFail($id);
        $permisos->update($data);
        return $permisos;
    }





    /**
     * Desactiva un permiso por ID.
     *
     * @param int $id
     * @return void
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
     */
    public function activate(int $id)
    {
        $permiso_restaurado = $this->model::findOrFail($id);
        $permiso_restaurado->update(['estado' => 'activo']);
        return $permiso_restaurado;
    }


    /**
     * Obtiene todos los permisos activos.
     *
     * @return \Illuminate\Database\Eloquent\Collection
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
     */ 
    public function getById(int $id)
    {
        return $this->model::datos()->where('id', $id)->firstOrFail();
    }
}
