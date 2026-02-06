<?php

namespace App\Services\personas_module;

use App\Models\personas_module\Personas;
use App\Services\personas_module\CorreoPersonaService;
use App\Services\personas_module\TelefonosPersonaService;
use ErrorException;
use Illuminate\Support\Facades\DB;


class PersonasService
{

    private $model;
    private $correoService;
    private $telefonoService;
    private $userService;
    /**
     * Servicio para gestionar las personas y sus datos asociados.
     */
    public function __construct(
        Personas $model,
        CorreoPersonaService $correoService,
        TelefonosPersonaService $telefonoService,
        UserService $userService
    ) {
        $this->model = $model;
        $this->correoService = $correoService;
        $this->telefonoService = $telefonoService;
        $this->userService = $userService;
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
     * @param  $data
     * @return 
     */

    public function createFully($data)
    {
        return DB::transaction(callback: function () use ($data) {
            $dataTelefono = $data['telefonos'];
            $dataCorreo = $data['email'];
            $persona = $this->create($data); //crea a la persona primero

            $dataUser =   [
                'email' => $data['email'],
                'password' => $this->userService->generarPassword(),
                'id_persona' => $persona->id,
                'permisos' => $data['permisos']
                            ];
            $user = $this->userService->create($dataUser);
            $dataTelefono = array_map(function ($telefono) use ($persona) {
                return [
                    'telefono'   => $telefono,
                    'id_persona' => $persona->id,
                ];
            }, $dataTelefono); //ordena array
            // dd($dataTelefono);

            $this->telefonoService->createMany($dataTelefono); //inserta los telefonos
            $nuevo_usuario = $this->model->with(['user'])->findOrFail($persona->id);
            $nuevo_usuario['password_temp'] = $user->password_temp;
            return $nuevo_usuario;
        });
    }



    /**
     * Actualiza una persona por ID.
     *
     * @param int $id
     * @param array $data
     * 
     * 
     * @tested 2025-11-30
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     */
    public function update(int $id, array $data)
    {

        $telefonos = $data['telefonos'] ?? [];
        unset($data['telefonos']);

        $persona = $this->model::findOrFail($id);

        $persona->update($data);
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

    public function getLikeDUI(String $DUI)
    {
        return $this->model->where('DUI', 'like', '%' . $DUI . '%')->first();
    }
    public function getLikeNombre(String $nombre)
    {
        return $this->model->where('nombre', 'like', '%' . $nombre . '%')
            ->limit(5)
            ->get();
    }

    public function getLikeApellido(String $apellido)
    {
        return $this->model->where('apellido', 'like', '%' . $apellido . '%')
            ->limit(5)
            ->get();
    }

    public function getLikeMunicipio(int $municipio)
    {
        return $this->model
            ->with(['municipio', 'municipio.distrito', 'municipio.departamento'])
            ->where('municipio_id', $municipio)
            ->limit(5)
            ->get();
    }
}














/*

autor: Ricardo Presentacion

*/