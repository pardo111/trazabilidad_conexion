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

class UserController extends Controller
{
    private UserService $userService;
    private PersonasService $personasService;
    protected $perPageDefault = 10;

    public function __construct(
        UserService  $userService,
        PersonasService $personasService
    ) {
        $this->userService = $userService;
        $this->personasService = $personasService;
    }

    #[OA\Get(
        path: "/api/users",
        summary: "Listado paginado de usuarios",
        description: "Obtiene un listado paginado de usuarios",
        tags: ["Usuarios"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(response: 200, description: "Listado obtenido correctamente"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function getUserPage()
    {
        try {
            $users = $this->userService->getUserPage(5);
            return response()->json($users, 200);
        } catch (Throwable $th) {
            return response()->json(["error" => $th], 500);
        }
    }

    #[OA\Post(
        path: "/api/users",
        summary: "Crear usuario completo",
        description: "Crea un usuario junto con su persona asociada",
        tags: ["Usuarios"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: "#/components/schemas/CrearUsuarioRequest")
        ),
        responses: [
            new OA\Response(response: 201, description: "Usuario creado correctamente"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function create(CrearUsuarioRequest $request)
    {
        try {
            $data = $request->validated();
            $nuevo_usuario = $this->personasService->createFully($data);
            CrearUsuarioJob::dispatch(
                $nuevo_usuario->user->first()->email,
                trim($nuevo_usuario->nombres . ' ' . $nuevo_usuario->apellidos),
                $nuevo_usuario->password_temp

            );

            return response()->json($nuevo_usuario, 201);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/api/users/{id}",
        summary: "Obtener usuario por ID",
        description: "Obtiene la información de un usuario por su ID",
        tags: ["Usuarios"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Usuario encontrado"),
            new OA\Response(response: 404, description: "Usuario no encontrado")
        ]
    )]
    public function getById(int $id)
    {
        $user = $this->userService->getById($id);
        return response()->json($user, 200);
    }

    #[OA\Patch(
        path: "/api/users/{id}",
        summary: "Actualizar datos de persona",
        description: "Actualiza datos básicos de la persona asociada al usuario",
        tags: ["Usuarios"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: "#/components/schemas/UpdatePersonaRequest")
        ),
        responses: [
            new OA\Response(response: 204, description: "Actualización exitosa"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function update(int $id, UpdatePersonaRequest $request)
    {
        try {
            $data = $request->validated();
            $llaves  = array_flip(['nombres', 'apellidos', 'DUI', 'direccion']);
            $persona_data = array_intersect_key($data, $llaves);
            $this->personasService->update($id, $persona_data);
            return response()->noContent(); // 204 correcto
        } catch (Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    #[OA\Post(
        path: "/api/users/foto-perfil",
        summary: "Guardar foto de perfil",
        description: "Guarda o reemplaza la foto de perfil del usuario autenticado",
        tags: ["Usuarios"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: "multipart/form-data",
                schema: new OA\Schema(
                    required: ["foto"],
                    properties: [
                        new OA\Property(property: "foto", type: "string", format: "binary")
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Foto actualizada correctamente"),
            new OA\Response(response: 422, description: "Archivo inválido")
        ]
    )]
    public function guardarFotoPerfil(Request $request)
    {
        $request->validate(['foto' => 'required|image']); // 2MB
        $user = Auth::user();
        $disk = Storage::disk('private');
        $basePath = hash('sha256', strtolower($user->email)) . '/' . hash('sha256', 'perfil');

        if ($user->foto_perfil && $disk->exists($user->foto_perfil)) {
            $ext = pathinfo($user->foto_perfil, PATHINFO_EXTENSION);
            $backupName = 'old_' . now()->timestamp . '.' . $ext;
            $disk->move($user->foto_perfil, $basePath . '/' . $backupName);
        }

        $extension = $request->file('foto')->getClientOriginalExtension();
        $newPath = $basePath . '/profile.' . $extension;
        $disk->putFileAs($basePath, $request->file('foto'), 'profile.' . $extension);

        $user->foto_perfil = $newPath;
        $user->touch();
        $user->save();

        return response()->json(['message' => 'Foto de perfil actualizada']);
    }

    #[OA\Get(
        path: "/api/users/foto-perfil",
        summary: "Obtener foto de perfil",
        description: "Devuelve la foto de perfil del usuario autenticado",
        tags: ["Usuarios"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(response: 200, description: "Imagen devuelta correctamente"),
            new OA\Response(response: 404, description: "Foto no encontrada")
        ]
    )]
    public function obtenerFotoPerfil(int $id_user)
    {
        $user = Auth::user();
        if (!$user) {
            abort(404);
        }

        $user = $this->userService->getById($id_user);

        $disk = Storage::disk('private');

        if (!$user->foto_perfil || !$disk->exists($user->foto_perfil)) {
            abort(404);
        }

        return response(
            $disk->get($user->foto_perfil),
            200,
            [
                'Content-Type' => $disk->mimeType($user->foto_perfil),
                'Cache-Control' => 'private, max-age=86400',
            ]
        );
    }




    public function resetPassword(ResetPasswordRequest $request)
    {
        $data = $request->validated();
        $verifiedToken = $data['verified_token'];
        $password = $data['password'];
        $email = Cache::get("password_reset_verified:{$verifiedToken}");
        if (!$email) {
            abort(403, 'Token inválido o expirado');
        }
        User::where('email', $email)->update([
            'password' => Hash::make($password),
        ]);

        Cache::forget("password_reset_verified:{$verifiedToken}");

        return response()->json([
            'message' => 'Contraseña actualizada correctamente'
        ], 200);
    }

    //metodos de busqueda

    public function getLikeEmail(string $email)
    {
        $users = $this->userService->getLikeEmail($email);
        return response()->json($users, 200);
    }


    public function getLikeDui(string $dui)
    {
        $users = $this->personasService->getLikeDUI($dui);
        return response()->json($users, 200);
    }

    public function getLikeNombre(string $nombre)
    {
        $users = $this->personasService->getLikeNombre($nombre);
        return response()->json($users, 200);
    }

    public function getLikeApellido(string $apellido)
    {
        $users = $this->personasService->getLikeApellido($apellido);
        return response()->json($users, 200);
    }

    public function getLikeMunicipio(int $municipio)
    {
        $users = $this->personasService->getLikeMunicipio($municipio);
        return response()->json($users, 200);
    }
}
