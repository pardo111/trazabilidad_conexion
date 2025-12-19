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
                return $this->model::datos()->find($persona->id);
            } else {
                $persona->update(['estado' => 'activo']);
                return $this->model::datos()->find($persona->id);
            }
        }
        return  $this->model::datos()->find($this->model::create($data)->id);
    }





    /**
     * Crea una persona junto con su correo y teléfono asociados.
     *@nota_random este metodo fue un dolor de cabeza totalmente, pero ya funciona correctamente
     *             pero el muchacho queria meterse a programar ajajjajaja, bueno de esto se aprende....
     * 
     * @param array $data
     * @return array
     */
    public function createFully(array $data)
    {
        return DB::transaction(callback: function () use ($data) {
            $dataTelefono = $data['telefono']; // tienen que ser array de arrays
            $dataCorreo = $data['email'];
            $persona = $this->create($data);
            $dataCorreo = array_map(function ($item) use ($persona) {
                if (!array_key_exists('email', $item)) {
                    return ['email' => $item[0]];
                }
                $item['id_persona'] = $persona->id;
                return $item;
            }, $dataCorreo);
            $dataTelefono = array_map(function ($item) use ($persona) {
                $item['id_persona'] = $persona->id;
                return $item;
            }, $dataTelefono);
            $this->correoService->create(['massive' => $dataCorreo]);
            $this->telefonoService->create(['massive' => $dataTelefono]);
            return $this->model->datos()->findOrFail($persona->id);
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
        return $this->model::datos()->findOrFail($persona->id);
    }





    /**
     * Desactiva una persona (soft delete manual).
     *
     * @param int $id
     * @return void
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
            ->select(["estado", "id"])
            ->where("DUI", $DUI)
            ->firstOrFail();
        if ($persona_restaurada->estado === 'activo') {
            return $this->model::datos()->findOrFail($persona_restaurada->id);
        }
        $persona_restaurada->update(['estado' => 'activo']);
        return $this->model::datos()->findOrFail($persona_restaurada->id);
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