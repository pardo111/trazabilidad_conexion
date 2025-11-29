<?php

namespace App\Services;

use App\Models\CorreoPersona;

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
     */
    public function create(array $data)
    {
        $correo = $this->model::where('correo', $data['correo'])->first();

        if ($correo) {
            if ($correo->estado === 'inactivo') {
                $correo->update([
                    'estado' => 'activo',
                    ...$data
                ]);
                return $correo;
            }
            throw new \Exception("El correo ya está asociado a esta persona");
        }

        return $this->model::create($data);
    }




    /**
     * Actualizar un registro de CorreoPersona por ID
     *
     * @param int $id
     * @param array $data
     * @return CorreoPersona
     */
    public function update(int $id, array $data)
    {
        $correo = $this->model::findOrFail($id);
        $correo->update($data);

        return $correo;
    }



    /**
     * Eliminar (desactivar) un registro de CorreoPersona por ID
     *
     * @param int $id
     * @return void
     */
    public function desactivate(int $id)
    {
        $correo = $this->model::findOrFail($id);
        $correo->estado = 'inactivo';
        $correo->save();
    }




    /**
     * Restaurar un registro de CorreoPersona desactivado por ID
     *
     * @param int $id
     * @return void
     */
    public function activate(int $id)
    {
        $correo = $this->model::findOrFail($id);
        $correo->estado = 'activo';
        $correo->save();
    }



    /**
     * Buscar un registro de CorreoPersona por persona_id
     *
     * @param int $persona_id
     * @return CorreoPersona|null
     */
    public function findByPersonaId(int $persona_id)
    {
        return $this->model::where('persona_id', $persona_id)->first();
    }
}
