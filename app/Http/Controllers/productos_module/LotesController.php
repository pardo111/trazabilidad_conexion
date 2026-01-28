<?php

namespace App\Http\Controllers\productos_module;

use App\Models\productos_module\Lotes;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\productos_module\LoteRequest;
use App\Services\productos_module\LotesService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use OpenApi\Attributes as OA;

class LotesController extends Controller
{
    private LotesService $service;

    public function __construct(LotesService $service)
    {
        $this->service = $service;
    }

    #[OA\Post(
        path: "/api/lotes",
        summary: "Crear un nuevo lote",
        tags: ["Lotes"],
        requestBody: new OA\RequestBody(
            required: true,
            content: [
                new OA\JsonContent(ref: "#/components/schemas/LoteRequest")
            ]
        ),
        responses: [
            new OA\Response(response: 201, description: "Lote creado correctamente"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function create(LoteRequest $request)
    {
        try {
            $data = $request->validated();
            $nuevo_producto = $this->service->create($data);

            return response()->json($nuevo_producto, 201);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/api/lotes",
        summary: "Obtener todos los lotes",
        tags: ["Lotes"],
        responses: [
            new OA\Response(response: 200, description: "Listado de lotes"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function getAll()
    {
        try {
            $productos = $this->service->getAll();
            return response()->json($productos, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/api/lotes/paginado",
        summary: "Obtener lotes paginados",
        tags: ["Lotes"],
        responses: [
            new OA\Response(response: 200, description: "Listado paginado"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function getPage()
    {
        try {
            $productos = $this->service->getPage();
            return response()->json($productos, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/api/lotes/{id}",
        summary: "Obtener un lote por ID",
        tags: ["Lotes"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Lote encontrado"),
            new OA\Response(response: 404, description: "Lote no encontrado")
        ]
    )]
    public function getById(int $id)
    {
        try {
            $producto  =  $this->service->getById($id);
            return response()->json($producto, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Patch(
        path: "/api/lotes/{id}",
        summary: "Actualizar parcialmente un lote",
        tags: ["Lotes"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: [
                new OA\JsonContent(ref: "#/components/schemas/LoteRequest")
            ]
        ),
        responses: [
            new OA\Response(response: 204, description: "Lote actualizado"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function update(int $id, LoteRequest $request)
    {
        try {
            $data = $request->validated();
            $this->service->update($id, $data);
            return response()->noContent();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Delete(
        path: "/api/lotes/{id}",
        summary: "Eliminar un lote",
        tags: ["Lotes"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 204, description: "Lote eliminado"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function delete(int $id)
    {
        try {
            $this->service->delete($id);
            return response()->noContent();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/api/lotes/public/{code}",
        summary: "Obtener información pública del lote por código",
        tags: ["Lotes públicos"],
        parameters: [
            new OA\Parameter(name: "code", in: "path", required: true, schema: new OA\Schema(type: "string"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Información pública del lote"),
            new OA\Response(response: 404, description: "Lote no encontrado")
        ]
    )]

    #[OA\Post(
        path: "/api/lotes/upload-photo",
        summary: "Subir foto asociada a un lote",
        tags: ["Lotes"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: [
                new OA\MediaType(
                    mediaType: "multipart/form-data",
                    schema: new OA\Schema(
                        required: ["foto", "lote_id"],
                        properties: [
                            new OA\Property(property: "foto", type: "string", format: "binary"),
                            new OA\Property(property: "lote_id", type: "integer")
                        ]
                    )
                )
            ]
        ),
        responses: [
            new OA\Response(response: 200, description: "Foto subida correctamente"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|max:2048',
            'lote_id' => 'required|integer|exists:lotes,id',
        ]);
        $user = Auth::user();

        $disk = Storage::disk('private');

        $basePath = hash('sha256', strtolower($user->email)) . '/' . hash('sha256', 'lotes') . '/' . hash('sha256', $request->lote_id);

        $extension = $request->file('foto')->getClientOriginalExtension();

        $disk->putFileAs(
            $basePath,
            $request->file('foto'),
            hash('sha256', 'random') . '.' . $extension
        );

        Lotes::findOrFail($request->lote_id)->update([
            'path_foto' => $basePath
        ]);

        return response()->json([
            'message' => 'Foto de perfil actualizada',
        ]);
    }

    #[OA\Get(
        path: "/api/lotes/{id}/photo",
        summary: "Obtener foto del lote",
        tags: ["Lotes"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Imagen del lote"),
            new OA\Response(response: 404, description: "Imagen no encontrada")
        ]
    )]
    public function getPhoto(int $id_lote)
    {
        $lote = Lotes::findOrFail($id_lote);
        $disk = Storage::disk('private');

        if (!$lote->path_foto || !$disk->exists($lote->path_foto)) {
            abort(404);
        }

        return response(
            $disk->get($lote->path_foto),
            200,
            [
                'Content-Type' => $disk->mimeType($lote->path_foto),
                'Cache-Control' => 'private, max-age=86400',
            ]
        );
    }



    public function getByCategoriaInt(int $id)
    {
        try {
            return response()->json(
                $this->service->getByCategoriaInt($id)
            );
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Error al filtrar por categoría (ID)',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function getByCategoriaStr(string $categoria)
    {
        try {
            return response()->json(
                $this->service->getByCategoriaStr($categoria)
            );
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Error al filtrar por categoría (string)',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function getByProductoInt(int $id)
    {
        try {
            return response()->json(
                $this->service->getByProductoInt($id)
            );
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Error al filtrar por producto (ID)',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function getByProductoStr(string $producto)
    {
        try {
            return response()->json(
                $this->service->getByProductoStr($producto)
            );
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Error al filtrar por producto (string)',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function getByPersona(int $id)
    {
        try {
            return response()->json(
                $this->service->getByPersona($id)
            );
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Error al filtrar por persona',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function getOnRangeSiembra(Request $request)
    {
        try {
            $desde = Carbon::parse($request->query('desde'));
            $hasta = $request->query('hasta')
                ? Carbon::parse($request->query('hasta'))
                : null;

            return response()->json(
                $this->service->getOnRangeSiembra($desde, $hasta)
            );
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Error al filtrar por rango de siembra',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function getOnRangeCosecha(Request $request)
    {
        try {
            $desde = Carbon::parse($request->query('desde'));
            $hasta = $request->query('hasta')
                ? Carbon::parse($request->query('hasta'))
                : null;

            return response()->json(
                $this->service->getOnRangeCosecha($desde, $hasta)
            );
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Error al filtrar por rango de cosecha',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}
