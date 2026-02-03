<?php

namespace App\Http\Controllers\personas_module;

use App\Http\Controllers\Controller;
use App\Services\personas_module\UserService;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: "Autenticación",
    description: "Endpoints relacionados con autenticación y gestión de sesión"
)]
class AuthController extends Controller
{
    private UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    #[OA\Post(
        path: "/api/v1/login",
        summary: "Iniciar sesión",
        description: "Autentica al usuario y genera un JWT con los permisos embebidos en el token.",
        tags: ["Autenticación"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["email", "password"],
                properties: [
                    new OA\Property(property: "email", type: "string", format: "email", example: "usuario@correo.com"),
                    new OA\Property(property: "password", type: "string", format: "password", example: "secret123")
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Login exitoso",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "message", type: "string", example: "Login exitoso"),
                        new OA\Property(
                            property: "permisos",
                            type: "array",
                            items: new OA\Items(type: "string"),
                            example: ["inventarios.ver", "lotes.crear"]
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 401,
                description: "Credenciales inválidas",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "message", type: "string", example: "Credenciales inválidas")
                    ]
                )
            )
        ]
    )]
    public function login(Request $request)
    {
        $userPermisos = $this->userService->getPermisos($request->email);
        $credentials = $request->only('email', 'password');
        $permisos = $userPermisos->permisos->pluck('permisos')->toArray();

        if (!$token = JWTAuth::attempt($credentials)) {
            return response()->json(['message' => 'Credenciales inválidas'], 401);
        }

        $token = JWTAuth::claims(['permisos' => $permisos])->attempt($credentials);

        return response()->json([
            'message' => 'Login exitoso',
            'permisos' => $permisos
        ], 200)->cookie(
            'auth_token',
            $token,
            config('jwt.ttl'),
            '/',
            null,
            false,
            true,
            false,
            'lax'
        );
    }

    #[OA\Post(
        path: "/api/v1/auth/me",
        summary: "Usuario autenticado",
        description: "Obtiene la información del usuario autenticado a partir del token JWT.",
        tags: ["Autenticación"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Usuario autenticado",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "id", type: "integer", example: 1),
                        new OA\Property(property: "nombre", type: "string", example: "Juan"),
                        new OA\Property(property: "email", type: "string", example: "juan@correo.com")
                    ]
                )
            ),
            new OA\Response(response: 401, description: "No autenticado")
        ]
    )]
    public function me()
    {
        return response()->json(auth('api')->user());
    }

    #[OA\Post(
        path: "/api/v1/auth/logout",
        summary: "Cerrar sesión",
        description: "Invalida el token JWT actual y elimina la cookie de autenticación.",
        tags: ["Autenticación"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Logout exitoso",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "message", type: "string", example: "Logout exitoso")
                    ]
                )
            )
        ]
    )]
    public function logout()
    {
        JWTAuth::invalidate(JWTAuth::getToken());

        return response()->json(['message' => 'Logout exitoso'])
            ->cookie('auth_token', '', -1);
    }

    #[OA\Post(
        path: "/api/v1/auth/refresh",
        summary: "Refrescar token",
        description: "Renueva el token JWT activo sin necesidad de volver a iniciar sesión.",
        tags: ["Autenticación"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Token renovado",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "message", type: "string", example: "Token renovado")
                    ]
                )
            ),
            new OA\Response(response: 401, description: "Token inválido o expirado")
        ]
    )]
    public function refresh()
    {
        $newToken = JWTAuth::refresh(JWTAuth::getToken());

        return response()->json(['message' => 'Token renovado'])
            ->cookie('auth_token', $newToken, config('jwt.ttl'), '/', null, false, true, 'lax');
    }
}
