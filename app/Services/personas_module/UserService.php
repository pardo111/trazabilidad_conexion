<?php

namespace App\Services\personas_module;

use App\Models\personas_module\User;
use App\Services\personas_module\PersonasService;


class UserService
{

    private $model;

    /**
     * Servicio para gestionar los usuarios.
     */
    public function __construct(User $model)
    {
        $this->model = $model;
    }




    /**
     * Crea un nuevo usuario.
     *
     * @param array $data
     * @return User
     */
    public function create(array $data)
    {

        $user = $this->model::where('name', $data['name'])->first();
        if ($user) {
            if ($user->estado === 'inactivo') {
                $user->update([
                    'estado' => 'activo',
                    ...$data
                ]);
                return $user;
            }
            throw new \Exception("El nombre de usuario ya existe");
        }
        return $this->model::create($data);
    }





    /**
     * Actualiza un usuario por ID.
     *
     * @param int $id
     * @param array $data
     * @return User
     */
    public function update(int $id, array $data)
    {
        $user = $this->model::findOrFail($id);
        $user->update($data);
        return $user;
    }




    /**
     * Desactiva un usuario (soft delete manual).
     *
     * @param int $id
     * @return void
     */
    public function desactivate(int $id)
    {
        $user = $this->model::findOrFail($id);
        $user->update([
            'estado' => 'inactivo'
        ]);
    }




    /**
     * Restaura un usuario desactivado.
     *
     * @param int $id
     * @return User
     */
    public function activate(int $id)
    {
        $user_restaurado = $this->model::findOrFail($id);
        $user_restaurado->update(['estado' => 'activo']);
        return $user_restaurado;
    }


    /**
     * Obtiene un usuario por ID.
     *
     * @param int $id
     * @return User
     */
    public function getById(int $id)
    {
        return $this->model::findOrFail($id);
    }



    /**
     * Obtiene todos los usuarios.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll()
    {
        return $this->model::all();
    }



    /**
     * Obtiene una página de usuarios.
     *
     * @param int $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getUserPage(int $perPage)
    {
        //ok aqui me toco averigar como funcionan los web sockets en laravel para emitir eventos
        //en efecto me toco usar ia para entender y aprender rapido
        $usersPage = $this->model::paginate($perPage);
        broadcast(new \App\Events\UserList($usersPage));
        return $usersPage;
    }





    //faltaria agregar filtros de busqueda
}





















/*

autor: Ricardo Presentacion

*/