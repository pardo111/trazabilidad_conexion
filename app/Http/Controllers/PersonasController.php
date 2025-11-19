<?php

namespace App\Http\Controllers;

use App\Http\Requests\PersonasReq;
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

    public function create(PersonasReq $request)
    {
        try {
            $data = $request->validated();
            $persona = $this->service->create($data);
            return response()->json(
                [
                    'data' => $persona
                ],
                201
            );
        } catch (\Throwable $th) {
            return response()->json([
                'error' => $th->getMessage()
            ], 500);
        }
    }
}
