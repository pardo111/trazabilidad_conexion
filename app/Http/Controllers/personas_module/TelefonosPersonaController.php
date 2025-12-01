<?php

namespace App\Http\Controllers\personas_module;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\personas_module\TelefonosPersonaService;


class TelefonosPersonaController extends Controller
{
    private $service;

    public function __construct(TelefonosPersonaService $service)
    {
        $this->service = $service;
    }


    public function create(Request $request)
    {
        $data = $request->all();
        $telefonoPersona = $this->service->create($data);
        return response()->json($telefonoPersona, 201);
    }
}
