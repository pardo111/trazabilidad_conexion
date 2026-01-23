<?php

namespace App\Services\personas_module;

use App\Models\personas_module\User;
use App\Services\personas_module\PersonasService;
use Illuminate\Support\Facades\DB;
use App\Services\personas_module\PermisosService;

class UserService
{

    private $model;
    private $permisosService;

    /**
     * Servicio para gestionar los usuarios.
     */
    public function __construct(
        User $model,
        PermisosService $permisosService
    ) {
        $this->model = $model;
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
        //verificar si el usuario ya existe
        $user = $this->model::where('email', $data['email'])->first();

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
        // creacion de password aleatorio
        $caracteres = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()-_=+[]{}<>?';
        $longitud = 16;
        $password = '';
        for ($i = 0; $i < $longitud; $i++) {
            $password .= $caracteres[random_int(0, strlen($caracteres) - 1)];
        }
        $data['password'] = $password;
        $data['password'] = bcrypt($data['password']);
        $user = $this->model->create($data);
        $permisos = $this->permisosService->create($data['permisos']);
        $user->permisos()->attach($permisos->id);
        $user->refresh();

        return $user;
    }





    function generarPassword(
        int $longitud = 12
    ): string {
        $mayusculas = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $minusculas = 'abcdefghijklmnopqrstuvwxyz';
        $numeros    = '0123456789';
        $simbolos   = '!@#$%^&*()-_=+[]{}<>?';

        // Garantizar al menos uno de cada tipo
        $password = [
            $mayusculas[random_int(0, strlen($mayusculas) - 1)],
            $numeros[random_int(0, strlen($numeros) - 1)],
            $simbolos[random_int(0, strlen($simbolos) - 1)],
        ];

        // Pool completo
        $todos = $mayusculas . $minusculas . $numeros . $simbolos;

        // Rellenar el resto
        for ($i = count($password); $i < $longitud; $i++) {
            $password[] = $todos[random_int(0, strlen($todos) - 1)];
        }

        // Mezclar para evitar patrón fijo
        shuffle($password);

        return implode('', $password);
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
        return $this->model->with(['persona.telefono_persona', 'permisos'])->findOrFail($id);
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
        $usersPage = $this->model->with(["persona" => function ($query) {
            $query->select('id', 'nombres', 'apellidos');
        }])->paginate($perPage);
        //broadcast(new \App\Events\UserList($usersPage));
        return $usersPage;
    }



    public function getPermisos(String $email)
    {
        return $this->model->with(['permisos'])->first();
    }



    //faltaria agregar filtros de busqueda
}





















/*

autor: Ricardo Presentacion

*/