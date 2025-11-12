<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MarcaVehiculo;
use Illuminate\Validation\Rule;
/**
 * @OA\Tag(
 *     name="MarcaVehiculo",
 *     description="Operaciones sobre marcas de vehículos"
 * )
 */
class MarcaController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/v1/marcas",
     *     tags={"MarcaVehiculo"},
     *     summary="Listar todas las marcas",
     *     @OA\Response(
     *         response=200,
     *         description="Lista de marcas",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/MarcaVehiculo"))
     *     )
     * )
     */
    public function index()
    {
        return response()->json(MarcaVehiculo::all(), 200);
    }

      /**
     * @OA\Post(
     *     path="/api/v1/marcas",
     *     tags={"MarcaVehiculo"},
     *     summary="Crear una nueva marca",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/MarcaVehiculo")
     *     ),
     *     @OA\Response(response=201, description="Marca creada exitosamente")
     * )
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre_marca' => 'required|string|unique:marcas,nombre_marca',
            'pais' => 'required|string',
        ]);

        $marca = MarcaVehiculo::create($data);
        return response()->json($marca, 201);
    }

     /**
     * @OA\Get(
     *     path="/api/v1/marcas/{id}",
     *     tags={"MarcaVehiculo"},
     *     summary="Obtener una marca por su ID",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Marca encontrada", @OA\JsonContent(ref="#/components/schemas/MarcaVehiculo")),
     *     @OA\Response(response=404, description="Marca no encontrada")
     * )
     */
    public function show($id)
    {
        $marca = MarcaVehiculo::find($id);
        if (!$marca) {
            return response()->json(['message' => 'Marca no encontrada'], 404);
        }
        return response()->json($marca, 200);
    }

     /**
     * @OA\Put(
     *     path="/api/v1/marcas/{id}",
     *     tags={"MarcaVehiculo"},
     *     summary="Actualizar una marca existente",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(required=true, @OA\JsonContent(ref="#/components/schemas/MarcaVehiculo")),
     *     @OA\Response(response=200, description="Marca actualizada exitosamente"),
     *     @OA\Response(response=404, description="Marca no encontrada")
     * )
     */
    public function update(Request $request, $id)
    {
        $marca = MarcaVehiculo::find($id);
        if (!$marca) {
            return response()->json(['message' => 'Marca no encontrada'], 404);
        }

        $data = $request->validate([
            'nombre_marca' => ['required','string', Rule::unique('marcas','nombre_marca')->ignore($marca->id)],
            'pais' => 'required|string',
        ]);

        $marca->update($data);
        return response()->json($marca, 200);
    }

       /**
     * @OA\Delete(
     *     path="/api/v1/marcas/{id}",
     *     tags={"MarcaVehiculo"},
     *     summary="Eliminar una marca",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=204, description="Marca eliminada exitosamente"),
     *     @OA\Response(response=404, description="Marca no encontrada")
     * )
     */
    public function destroy($id)
    {
        $marca = MarcaVehiculo::find($id);
        if (!$marca) {
            return response()->json(['message' => 'Marca no encontrada'], 404);
        }
        $marca->delete();
        return response()->json(['message' => 'Marca eliminada'], 200);
    }
}
