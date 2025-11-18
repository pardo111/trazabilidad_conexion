<?php

namespace App\Http\Controllers;

use App\Models\Personas;
use App\Services\PersonasService;
use Illuminate\Http\Request;

class PersonasController extends Controller
{

    protected $service;

    public function __construct(PersonasService $service)
    {
        $this->service = $service;
    }

    public function create(Request $request)
    {
        $data = $request->all();
        $persona = $this->service->create($data);
        return response()->json(
            [
                'data' => $persona
            ],
            201
        );
    }
}
