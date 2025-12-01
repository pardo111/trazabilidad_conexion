<?php

namespace App\Http\Controllers\personas_module;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use \App\Services\personas_module\UserService;

class UserController extends Controller
{

    private $userService;
    protected $perPageDefault = 10;
    public function __construct(UserService  $userService)
    {
        $this->userService = $userService;
    }   

    public function getUserPage(Request $request)
    {
        $perPage = $request->input('per_page', 10)?? $this->perPageDefault;
        $users = $this->userService->getUserPage($perPage);
        return response()->json(["data"=>$users], 200);
    }

}
