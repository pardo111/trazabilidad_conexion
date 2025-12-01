<?php

namespace App\Services\personas_module;

use App\Models\personas_module\UsuariosPermisos;

class UsuariosPermisosService
{

    private $model;

    /**
     * Servicio para gestionar los permisos de los usuarios.
     */
    public function __construct(UsuariosPermisos $model)
    {
        $this->model = $model;
    }



    /**
     * Crea un nuevo permiso de usuario.
     *
     * @param array $data
     * @return UsuariosPermisos
     */
    public function create(array $data)
    {

        $userario_permiso = $this->model::where('id_usuario', $data['id_usuario'])
            ->where('id_permisos', $data['id_permisos'])
            ->first();

        if ($userario_permiso) {
            if ($userario_permiso->estado === 'inactivo') {
                $userario_permiso->update([
                    'estado' => 'activo',
                    ...$data
                ]);
                return $userario_permiso;
            }
            throw new \Exception("El permiso ya está asignado a este usuario");
        }
        return $this->model::create($data);
    }

    /**
     * Elimina un permiso de usuario por ID.
     *
     * @param int $id
     * @return void
     */
    public function desactivate(int $id)
    {
        $usuario_permiso = $this->model::findOrFail($id);
        $usuario_permiso->update(['estado' => 'inactivo']);
    }


    /**
     * Restaura un permiso de usuario por ID.
     *
     * @param int $id
     * @return void
     */
    public function activate(int $id)
    {
        $usuario_permiso_restaurado = $this->model::findOrFail($id);
        $usuario_permiso_restaurado->update(['estado' => 'activo']);
    }



   
}


/*

autor: Ricardo Presentacion

*/