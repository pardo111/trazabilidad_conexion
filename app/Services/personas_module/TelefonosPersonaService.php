<?php

namespace App\Services\personas_module;

use App\Models\personas_module\TelefonosPersona;

class TelefonosPersonaService
{

    private $model;

    /**
     * Servicio para gestionar los teléfonos asociados a una persona.
     */
    public function __construct(TelefonosPersona $model)
    {
        $this->model = $model;
    }

    /**
     * Crea un nuevo registro de teléfono.
     *
     * @param array $data
     * @return TelefonosPersona
     */
    public function create($data)
    {
        if (array_key_exists('massive', $data)) {
            return $this->model::insert($data['massive']);
        }
        $telefono = $this->model::where(column: 'telefono', operator: $data['telefono'])->first();

        if ($telefono) {
            if ($telefono->estado === 'inactivo') {
                $telefono->update([
                    'estado' => 'activo',
                    ...$data
                ]);
                return $telefono;
            }
            throw new \Exception("El número ya está asociado a esta persona");
        }
        return   $this->model::create($data);
    }






    /**
     * Actualiza un teléfono por ID.
     *
     * @param int $id
     * @param array $data
     * @return TelefonosPersona
     */
    public function update(int $id, array $data)
    {
        $telefono = $this->model::findOrFail($id);
        $telefono->update($data);
        return $telefono;
    }






    /**
     * Desactiva un teléfono (soft delete manual).
     *
     * @param int $id
     * @return void
     */
    public function desactivate(int $id)
    {
        $telefono = $this->model::findOrFail($id);
        $telefono->update([
            'estado' => 'inactivo'
        ]);
    }








    /**
     * Restaura un teléfono desactivado.
     *
     * @param int $id
     * @return TelefonosPersona
     */
    public function activate(int $id)
    {
        $telefono_restaurado = $this->model::findOrFail($id);
        $telefono_restaurado->update(['estado' => 'activo']);
        return $telefono_restaurado;
    }




    /**
     * Encuentra un teléfono por ID.
     *
     * @param int $id
     * @return TelefonosPersona
     */
    public function findById(int $id)
    {
        return $this->model::where("estado", "activo")->findOrFail($id);
    }


    /**
     * Obtiene todos los teléfonos asociados a una persona por su ID.
     *
     * @param int $persona_id
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function findByPersonaId(int $persona_id)
    {
        return $this->model::where('persona_id', $persona_id)->get();
    }


    public function getPersonaByTelefono(string $telefono)
    {
        return $this->model->query()
            ->with('persona')
            ->where('telefono', $telefono)
            ->activo()
            ->first()
            ->persona
        ;
    }


    public function getPersonaByTelefonoLike(string $telefono)
    {
        return $this->model::where("telefono", 'like', "%$telefono%")
            ->with('persona')
            ->activo()
            ->get()
            ->pluck('persona')
            ->unique('id')
            ->values()
        ;
    }
}




































/*

autor: Ricardo Presentacion

*/