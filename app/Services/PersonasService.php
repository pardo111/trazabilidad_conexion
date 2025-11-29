<?php

namespace App\Services;

use App\Models\Personas;
use App\Services\CorreoPersonaService;
use App\Services\TelefonoPersonaService;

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
        TelefonoPersonaService $telefonoService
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

        $correo = $this->correoService->create($data['correo_persona']);
        $telefono = $this->telefonoService->create($data['telefono_persona']);
        $persona = $this->create($data['persona']);

        return [
            'persona' => $persona,
            'correo_persona' => $correo,
            'telefono_persona' => $telefono
        ];
    }



    /**
     * Actualiza una persona por ID.
     *
     * @param int $id
     * @param array $data
     * @return Personas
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
     */
    public function desactivate(int $id)
    {
        $persona = $this->model::findOrFail($id);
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
     */
    public function activate(string $DUI)
    {
        $persona_restaurada = $this->model::where("DUI", $DUI)->firstOrFail();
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
     */
    public function getPersonaById(int $id)
    {
        return $this->model::query()
            ->datos()
            ->findOrFail($id);
    }
}
