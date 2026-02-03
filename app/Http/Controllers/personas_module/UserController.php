<?php

namespace App\Http\Controllers\personas_module;

use App\Http\Controllers\Controller;
use App\Services\personas_module\PersonasService;
use App\Http\Requests\personas_module\CrearUsuarioRequest;
use App\Http\Requests\personas_module\UpdatePersonaRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Jobs\CrearUsuarioJob;
use App\Models\personas_module\User;
use App\Services\personas_module\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Throwable;
use OpenApi\Attributes as OA;

#[OA\Tag(name: "Usuarios", description: "Gestión de usuarios del sistema")]
class UserController extends Controller
{
    private UserService $userService;
    private PersonasService $personasService;

    public function __construct(UserService $userService, PersonasService $personasService) {
        $this->userService = $userService;
        $this->personasService = $personasService;
    }

    #[OA\Get(
        path: "/api/v1/users",
        summary: "Listado paginado de usuarios",
        tags: ["Usuarios"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(response: 200, description: "Listado obtenido"),
            new OA\Response(response: 401, description: "No autorizado")
        ]
    )]
    public function getUserPage() {
        try {
            return response()->json($this->userService->getUserPage(5), 200);
        } catch (Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    #[OA\Post(
        path: "/api/v1/users",
        summary: "Crear usuario completo",
        tags: ["Usuarios"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: "#/components/schemas/CrearUsuarioRequest")
        ),
        responses: [
            new OA\Response(response: 201, description: "Usuario creado"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function create(CrearUsuarioRequest $request) {
        try {
            $data = $request->validated();
            $nuevo_usuario = $this->personasService->createFully($data);
            CrearUsuarioJob::dispatch(
                $nuevo_usuario->user->first()->email,
                trim($nuevo_usuario->nombres . ' ' . $nuevo_usuario->apellidos),
                $nuevo_usuario->password_temp
            );
            return response()->json($nuevo_usuario, 201);
        } catch (Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    #[OA\Get(
        path: "/api/v1/users/{id}",
        summary: "Obtener usuario por ID",
        tags: ["Usuarios"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Usuario encontrado"),
            new OA\Response(response: 404, description: "No encontrado")
        ]
    )]
    public function getById(int $id) {
        return response()->json($this->userService->getById($id), 200);
    }

    #[OA\Patch(
        path: "/api/v1/users/{id}",
        summary: "Actualizar datos de persona",
        tags: ["Usuarios"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: "#/components/schemas/UpdatePersonaRequest")
        ),
        responses: [
            new OA\Response(response: 204, description: "Actualizado correctamente"),
            new OA\Response(response: 404, description: "Persona no encontrada")
        ]
    )]
    public function update(int $id, UpdatePersonaRequest $request) {
        try {
            $data = $request->validated();
            $this->personasService->update($id, $data);
            return response()->noContent();
        } catch (Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    #[OA\Post(
        path: "/api/v1/users/foto-perfil",
        summary: "Guardar foto de perfil",
        tags: ["Usuarios"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\MediaType(
                mediaType: "multipart/form-data",
                schema: new OA\Schema(
                    properties: [
                        new OA\Property(property: "foto", type: "file", format:"file image", example:"foto_perfil.png", description:"es una foto tipo png, jpg o similares los que se envian")
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Foto actualizada")
        ]
    )]
    public function guardarFotoPerfil(Request $request) {
        $request->validate(['foto' => 'required|image']);
        $user = Auth::user();
        $disk = Storage::disk('private');
        $basePath = hash('sha256', strtolower($user->email)) . '/perfil';
        $disk->putFileAs($basePath, $request->file('foto'), 'profile.jpg');
        $user->foto_perfil = $basePath . '/profile.jpg';
        $user->save();
        return response()->json(['message' => 'Foto actualizada']);
    }

    #[OA\Get(
        path: "/api/v1/users/foto-perfil/{id_user}",
        summary: "Obtener foto de perfil",
        tags: ["Usuarios"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Imagen devuelta"),
            new OA\Response(response: 404, description: "Imagen no encontrada")
        ]
    )]
    public function obtenerFotoPerfil(int $id) {
        $user = $this->userService->getById($id);
        $disk = Storage::disk('private');
        abort_if(!$user->foto_perfil || !$disk->exists($user->foto_perfil), 404);
        return response($disk->get($user->foto_perfil), 200, ['Content-Type' => $disk->mimeType($user->foto_perfil)]);
    }

    #[OA\Post(
        path: "/api/v1/users/reset-password",
        summary: "Resetear contraseña",
        tags: ["Usuarios"],
        responses: [
            new OA\Response(response: 200, description: "Contraseña actualizada"),
            new OA\Response(response: 403, description: "Token inválido")
        ]
    )]
    public function resetPassword(ResetPasswordRequest $request) {
        $data = $request->validated();
        $email = Cache::get("password_reset_verified:{$data['verified_token']}");
        abort_if(!$email, 403, 'Token inválido');
        User::where('email', $email)->update(['password' => Hash::make($data['password'])]);
        Cache::forget("password_reset_verified:{$data['verified_token']}");
        return response()->json(['message' => 'Contraseña actualizada']);
    }

    // 🔎 BÚSQUEDAS (CON RESPUESTAS PARA EVITAR ERROR)

    #[OA\Get(
        path: "/api/v1/users/search/email/{email}",
        summary: "Buscar por email",
        tags: ["Usuarios"],
        parameters: [new OA\Parameter(name: "email", in: "path", required: true, schema: new OA\Schema(type: "string"))],
        responses: [new OA\Response(response: 200, description: "OK")]
    )]
    public function getLikeEmail(string $email) {
        return response()->json($this->userService->getLikeEmail($email));
    }

    #[OA\Get(
        path: "/api/v1/users/search/dui/{dui}",
        summary: "Buscar por DUI",
        tags: ["Usuarios"],
        parameters: [new OA\Parameter(name: "dui", in: "path", required: true, schema: new OA\Schema(type: "string"))],
        responses: [new OA\Response(response: 200, description: "OK")]
    )]
    public function getLikeDui(string $dui) {
        return response()->json($this->personasService->getLikeDUI($dui));
    }

    #[OA\Get(
        path: "/api/v1/users/search/nombre/{nombre}",
        summary: "Buscar por nombre",
        tags: ["Usuarios"],
        parameters: [new OA\Parameter(name: "nombre", in: "path", required: true, schema: new OA\Schema(type: "string"))],
        responses: [new OA\Response(response: 200, description: "OK")]
    )]
    public function getLikeNombre(string $nombre) {
        return response()->json($this->personasService->getLikeNombre($nombre));
    }

    #[OA\Get(
        path: "/api/v1/users/search/apellido/{apellido}",
        summary: "Buscar por apellido",
        tags: ["Usuarios"],
        parameters: [new OA\Parameter(name: "apellido", in: "path", required: true, schema: new OA\Schema(type: "string"))],
        responses: [new OA\Response(response: 200, description: "OK")]
    )]
    public function getLikeApellido(string $apellido) {
        return response()->json($this->personasService->getLikeApellido($apellido));
    }

    #[OA\Get(
        path: "/api/v1/users/search/municipio/{municipio}",
        summary: "Buscar por ID de municipio",
        tags: ["Usuarios"],
        parameters: [new OA\Parameter(name: "municipio", in: "path", required: true, schema: new OA\Schema(type: "integer"))],
        responses: [new OA\Response(response: 200, description: "OK")]
    )]
    public function getLikeMunicipio(int $municipio) {
        return response()->json($this->personasService->getLikeMunicipio($municipio));
    }
}