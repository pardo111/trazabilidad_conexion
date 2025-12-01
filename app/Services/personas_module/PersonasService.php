<?php

namespace App\Services\personas_module;

use App\Models\personas_module\Personas;
use App\Services\personas_module\CorreoPersonaService;
use App\Services\personas_module\TelefonosPersonaService;
use Illuminate\Support\Facades\DB;


class PersonasService
{

    private $model;
    private $correoService;
    private $telefonoService;
    /**
     * Servicio para gestionar las personas y sus datos asociados.
     */
    public function __construct(
        Personas $model,
        CorreoPersonaService $correoService,
        TelefonosPersonaService $telefonoService
    ) {
        $this->model = $model;
        $this->correoService = $correoService;
        $this->telefonoService = $telefonoService;
    }




    /**
     * Crea una nueva persona.
     *
     * @param array $data
     * @return Personas
     * 
     * @tested 2025-11-30
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 201 correctamente.
     */
    public function create(array $data)
    {
        $persona =  $this->model::where("DUI", $data['DUI'])->first();
        if ($persona) {
            if ($persona->estado === 'activo') {
                return $persona;
            } else {
                $persona->update(['estado' => 'activo']);
                return $persona;
            }
        }
        return  $this->model::create($data);
    }





    /**
     * Crea una persona junto con su correo y teléfono asociados.
     *
     * @param array $data
     * @return array
     */
    public function crearPersonaCompleta(array $data)
    {
        return DB::transaction(function () use ($data) {
            $correo = $this->correoService->create($data['correo_persona']);
            $telefono = $this->telefonoService->create($data['telefono_persona']);
            $persona = $this->create($data['persona']);
            return [
                'persona' => $persona,
                'correo_persona' => $correo,
                'telefono_persona' => $telefono
            ];
        });
    }



    /**
     * Actualiza una persona por ID.
     *
     * @param int $id
     * @param array $data
     * @return Personas
     * 
     * 
     * @tested 2025-11-30
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     */
    public function update(int $id, array $data)
    {
        $persona = $this->model::findOrFail($id);
        $persona->update($data);
        return $persona;
    }





    /**
     * Desactiva una persona (soft delete manual).
     *
     * @param int $id
     * @return Personas
     * 
     * 
     * 
     * @tested 2025-11-30
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     */
    public function desactivate(int $id)
    {
        $persona = $this->model->query()->datos()->findOrFail($id);
        $persona->update([
            'estado' => 'inactivo'
        ]);

        return $persona;
    }




    /**
     * Restaura una persona desactivada por DUI.
     *
     * @param string $DUI
     * @return Personas
     * 
     * 
     * @tested 2025-11-30
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     */
    public function activate(string $DUI)
    {
        $persona_restaurada = $this->model
            ->query()
            ->select(
                'id',
                'nombres',
                'apellidos',
                'direccion',
                'DUI'
            )
            ->with(['correo_persona', 'telefono_persona'])
            ->where("DUI", $DUI)
            ->firstOrFail();
        if ($persona_restaurada->estado === 'activo') {
            return $persona_restaurada;
        }
        $persona_restaurada->update(['estado' => 'activo']);
        return $persona_restaurada;
    }



    /**
     * Obtiene una persona por ID junto con sus correos y teléfonos asociados.
     *
     * @param int $id
     * @return Personas
     * 
     * 
     * @tested 2025-11-30
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     */
    public function getPersonaById(int $id)
    {
        return $this->model::query()
            ->datos()
            ->findOrFail($id);
    }


    /**
     * Obtiene todas las personas activas junto con sus correos y teléfonos asociados.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     * 
     * 
     * @tested 2025-11-30
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     */
    public function getAllPersonas()
    {
        return $this->model::query()
            ->datos()
            ->get();
    }   
}














/*

autor: Ricardo Presentacion

*/