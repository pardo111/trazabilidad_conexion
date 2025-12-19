<?php

namespace App\Services\personas_module;

use App\Models\personas_module\User;
use App\Services\personas_module\PersonasService;
use Illuminate\Support\Facades\DB;


class UserService
{

    private $model;
    private $personasService;
    private $permisosService;

    /**
     * Servicio para gestionar los usuarios.
     */
    public function __construct(
        User $model,
        PersonasService $personasService,
        PermisosService $permisosService
    ) {
        $this->model = $model;
        $this->personasService = $personasService;
        $this->permisosService = $permisosService;
    }




    /**
     * Crea un nuevo usuario.
     * inserta en user, usuarios_permisos, permisos, persona, personas_telefonos, personas_correos
     *
     * @param array $data
     * @return User
     */
    public function create(array $data)
    {

        return DB::transaction(function () use ($data) {
            $user = $this->model::where('name', $data['name'])->first();
            if ($user) {
                if ($user->estado === 'inactivo') {
                    $user->update([
                        'estado' => 'activo',
                        ...$data
                    ]);
                    return $user->refresh()->datos()->first();
                }
                throw new \Exception("El nombre de usuario ya existe");
            }
            $data['password'] = bcrypt($data['password']);
            $permisos = $this->permisosService->create($data['permisos']);
            $user->permisos()->attach($permisos->id);
            $user = $this->model->create($data)->datos()->first();
            $user->refresh();
            return $user;
        });
    }


    public function createUserWithPersonaFully($data)
    {
        $persona=$this->personasService->createFully($data);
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
        return $user->refresh()->datos()->first();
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
        return $user_restaurado->refresh()->datos()->first();
    }


    /**
     * Obtiene un usuario por ID.
     *
     * @param int $id
     * @return User
     */
    public function getById(int $id)
    {
        return $this->model->datos()->findOrFail($id);
    }



    /**
     * Obtiene todos los usuarios.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll()
    {
        return $this->model->datos()->all();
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
        $usersPage = $this->model->datos->paginate($perPage);
        //broadcast(new \App\Events\UserList($usersPage));
        return $usersPage;
    }





    //faltaria agregar filtros de busqueda
}





















/*

autor: Ricardo Presentacion

*/