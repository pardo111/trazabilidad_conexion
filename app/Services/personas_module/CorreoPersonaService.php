<?php

namespace App\Services\personas_module;

use App\Models\personas_module\CorreoPersona;
use App\Models\personas_module\Personas;

class CorreoPersonaService
{

    private $model;

    /**
     * Constructor de la clase inyectando el modelo CorreoPersona
     */
    public function __construct(CorreoPersona $model)
    {
        $this->model = $model;
    }


    /**
     * Crear un nuevo registro de CorreoPersona
     *
     * @param array $data
     * @return CorreoPersona
     * 
     * 
     * @tested 2025-12-02
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     *
     */
    public function create($data)
    {

        $correo = $this->model::where('email', $data['email'])->first();
        if ($correo) {
            if ($correo->estado === 'inactivo') {
                $correo->update([
                    'estado' => 'activo',
                    ...$data
                ]);
                return $this->model::datos()->findOrFail($correo->id);
            }
            throw new \Exception("El correo ya está asociado a esta persona");
        }
        $correo = $this->model::create($data);


        return $this->model::datos()->findOrFail($correo->id);
    }


    public function createMany(array $data, int $id_persona)
    {
        return $this->model::insert($data['massive']);
    }

    /**
     * Actualizar un registro de CorreoPersona por ID
     *
     * @param int $id
     * @param array $data
     * @return CorreoPersona
     * 
     * 
     *      
     * @tested 2025-12-02
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     *
     */
    public function update(int $id, array $data)
    {
        $correo = $this->model->datos()->firstOrFail($id);
        $correo->update($data);

        return $correo;
    }



    /**
     * Eliminar (desactivar) un registro de CorreoPersona por ID
     *
     * @param int $id
     * @return void
     * 
     * 
     * @tested 2025-12-02
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 204 correctamente.
     */
    public function desactivate(int $id)
    {
        $correo = $this->model::findOrFail($id);
        $correo->estado = 'inactivo';
        $correo->save();
    }




    /**
     * Restaurar un registro de CorreoPersona desactivado por email
     *
     * @param int $email
     * @return CorreoPersona
     * 
     * @tested 2025-12-02
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 204 correctamente.
     */
    public function activate(string $email)
    {
        $correo = $this->model->query()->where('email', $email)->firstOrFail();
        $correo->estado = 'activo';
        $correo->save();

        return $correo;
    }



    /**
     * Buscar todos los correos por persona_id
     *
     * @param int $persona_id
     * 
     * 
     * @tested 2025-12-02
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 204 correctamente.
     */
    public function findByPersonaId(int $persona_id)
    {
        return $this->model
            ->where('id_persona', $persona_id)
            ->get()
        ;
    }


    /**
     * Metodo para filtro de barra de busqueda
     * Buscar un registro de CorreoPersona por correo EXACTO
     *
     * @param string $correo
     * @return Personas
     * 
     * 
     * @tested 2025-12-02
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 204 correctamente.
     */

    public function findByEmail(string $email)
    {
        return $this->model
            ->query()
            ->with(['persona'])
            ->where('email', $email)
            ->first()
            ->persona;
    }



    /**
     * Metodo para filtro de barra de busqueda
     * Buscar un registro de CorreoPersona por correo PARCIAL
     *
     * @param string $correo
     * @return \Illuminate\Database\Eloquent\Collection
     * 
     * 
     * @tested 2025-12-02
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 204 correctamente.
     */
    public function findByEmailLike(string $email)
    {
        return $this->model
            ::where('email', 'like', "%{$email}%")
            ->with('persona')          // carga la persona
            ->get()
            ->pluck('persona')         
            ->unique('id')          
            ->values();
    }
}




















/*

autor: Ricardo Presentacion

*/