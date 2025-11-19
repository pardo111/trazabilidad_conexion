<?php

namespace App\Services;

use App\Models\model;
use App\Models\Personas;

class PersonasService
{

    private $model;

    public function __construct(Personas $model)
    {
        $this->model = $model;
    }

    public function create(array $data)
    {
        return  $this->model::create($data);
    }

    public function update(int $id, array $data)
    {
        $persona = $this->model::findOrFail($id);
        $persona->update($data);
        return $persona;
    }

    public function delete(int $id)
    {
        $persona = $this->model::findOrFail($id);
        $persona->update([
            'estado' => 'inactivo'
        ]);

        return $persona;
    }

    public function getPersona(int $id)
    {
        return $this->model::query()
            ->with([
                'correo_persona',
                'telefono_persona'
            ])
            ->findOrFail($id);
    }

    public function getPersonas(int $perPage)
    {
        return $this->model::query()
            ->datos()
            ->with([
                'correo_persona',
                'telefono_persona'
            ])
            ->paginate($perPage);
    }


    public function restore(string $DUI)
    {
        $persona_restaurada = $this->model::where("DUI", $DUI)->firstOrFail();
        if ($persona_restaurada->estado === 'activo') {
            return $persona_restaurada;
        }
        $persona_restaurada->update(['estado' => 'activo']);
        return $persona_restaurada;
    }
}
