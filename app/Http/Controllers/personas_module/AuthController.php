<?php

namespace App\Http\Controllers\personas_module;

use App\Http\Controllers\Controller;
use App\Services\personas_module\UserService;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;


class AuthController extends Controller
{

    private $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function login(Request $request)
    {
        //jalo los permisos para el token
        $userPermisos = $this->userService->getPermisos($request->email);
        $credentials = $request->only('email', 'password');
        $permisos = $userPermisos->permisos->pluck('permisos')->toArray();

        if (! $token = JWTAuth::attempt($credentials)) {
            return response()->json([
                'message' => 'Credenciales inválidas'
            ], 401);
        }

        $token = JWTAuth::claims([
            'permisos' => $permisos,
        ])->attempt($credentials);


        return response()->json([
            'message' => 'Login exitoso'
        ], 200)->cookie(
            'auth_token',          // name
            $token,                // value
            config('jwt.ttl'),     // minutes
            '/',                   // path
            null,                  // domain
            false,                 // secure (true en prod)
            true,                  // httpOnly
            false,                 // raw
            'lax'                  // sameSite
        );
    }

    public function me()
    {
        return response()->json(auth('api')->user());
    }

    public function logout()
    {
        JWTAuth::invalidate(JWTAuth::getToken());

        return response()->json([
            'message' => 'Logout exitoso'
        ])->cookie(
            'auth_token',
            '',
            -1
        );
    }


    public function refresh()
    {
        $newToken = JWTAuth::refresh(JWTAuth::getToken());

        return response()->json([
            'message' => 'Token renovado'
        ])->cookie(
            'auth_token',
            $newToken,
            config('jwt.ttl'),
            '/',
            null,
            false,
            true,
            'lax'
        );
    }




    //usando localstorage con bearer: token

    /**
     * Get a JWT via given credentials.
     *
     * @return \Illuminate\Http\JsonResponse
     */

    // public function login(Request $request)
    // {
    //     try {
    //         $credentials = $request->only('email', 'password');

    //         if (! $token = JWTAuth::attempt($credentials)) {
    //             return response()->json([
    //                 'message' => 'Credenciales inválidas'
    //             ], 401);
    //         }

    //         return response()->json([
    //             'access_token' => $token,
    //             'token_type' => 'bearer'
    //         ]);
    //     } catch (JWTException $e) {

    //         return response()->json([
    //             'message' => 'No se pudo crear el token'
    //         ], 500);
    //     }
    // }


    // /**
    //  * Get the authenticated User.
    //  *
    //  * @return \Illuminate\Http\JsonResponse
    //  */
    // public function me()
    // {
    //     return response()->json(
    //         JWTAuth::parseToken()->authenticate()
    //     );
    // }

    // /**
    //  * Log the user out (Invalidate the token).
    //  *
    //  * @return \Illuminate\Http\JsonResponse
    //  */
    // public function logout()
    // {
    //     JWTAuth::invalidate(JWTAuth::getToken());

    //     return response()->json([
    //         'message' => 'Sesión cerrada correctamente'
    //     ]);
    // }

    // /**
    //  * Refresh a token.
    //  *
    //  * @return \Illuminate\Http\JsonResponse
    //  */
    // public function refresh()
    // {
    //     $token = JWTAuth::refresh(JWTAuth::getToken());

    //     return response()->json([
    //         'access_token' => $token,
    //         'token_type' => 'bearer'
    //     ]);
    // }

    // /**
    //  * Get the token array structure.
    //  *
    //  * @param  string $token
    //  *
    //  * @return \Illuminate\Http\JsonResponse
    //  */
    // protected function respondWithToken($token)
    // {
    //     return response()->json([
    //         'access_token' => $token,
    //         'token_type' => 'bearer',
    //         'expires_in' => auth()->factory()->getTTL() * 60
    //     ]);
    // }
}
