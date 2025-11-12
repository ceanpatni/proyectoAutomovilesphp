<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vehiculo;
use App\Models\Persona;
use App\Models\MarcaVehiculo;
use Illuminate\Validation\Rule;
/**
 * @OA\Tag(
 *     name="Vehiculo",
 *     description="Operaciones CRUD sobre vehículos"
 * )
 */
class VehiculoController extends Controller
{

    /**
     * @OA\Get(
     *     path="/api/v1/vehiculos",
     *     tags={"Vehiculo"},
     *     summary="Listar todos los vehículos",
     *     @OA\Response(
     *         response=200,
     *         description="Lista de vehículos con sus relaciones",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Vehiculo"))
     *     )
     * )
     */
    public function index()
    {
        return response()->json(Vehiculo::with('marca','propietarios')->get(), 200);
    }
 /**
     * @OA\Post(
     *     path="/api/v1/vehiculos",
     *     tags={"Vehiculo"},
     *     summary="Crear un nuevo vehículo",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/Vehiculo")
     *     ),
     *     @OA\Response(response=201, description="Vehículo creado exitosamente"),
     *     @OA\Response(response=400, description="Datos inválidos")
     * )
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'modelo' => 'required|string',
            'marca_id' => 'required|exists:marcas,id',
            'numero_puertas' => 'required|integer|min:1',
            'color' => 'nullable|string',
            'propietarios' => 'sometimes|array',
            'propietarios.*' => 'integer|exists:personas,id'
        ]);

        $propietarios = $data['propietarios'] ?? [];
        unset($data['propietarios']);

        $vehiculo = Vehiculo::create($data);

        if (!empty($propietarios)) {
            $vehiculo->propietarios()->sync($propietarios);
        }

        return response()->json($vehiculo->load('marca','propietarios'), 201);
    }
  /**
     * @OA\Get(
     *     path="/api/v1/vehiculos/{id}",
     *     tags={"Vehiculo"},
     *     summary="Obtener un vehículo por su ID",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="ID del vehículo"
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Vehículo encontrado",
     *         @OA\JsonContent(ref="#/components/schemas/Vehiculo")
     *     ),
     *     @OA\Response(response=404, description="Vehículo no encontrado")
     * )
     */
    public function show($id)
    {
        $vehiculo = Vehiculo::with('marca','propietarios')->find($id);
        if (!$vehiculo) {
            return response()->json(['message' => 'Vehículo no encontrado'], 404);
        }
        return response()->json($vehiculo, 200);
    }
 /**
     * @OA\Put(
     *     path="/api/v1/vehiculos/{id}",
     *     tags={"Vehiculo"},
     *     summary="Actualizar un vehículo existente",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(required=true, @OA\JsonContent(ref="#/components/schemas/Vehiculo")),
     *     @OA\Response(response=200, description="Vehículo actualizado exitosamente"),
     *     @OA\Response(response=404, description="Vehículo no encontrado")
     * )
     */
    public function update(Request $request, $id)
    {
        $vehiculo = Vehiculo::find($id);
        if (!$vehiculo) {
            return response()->json(['message' => 'Vehículo no encontrado'], 404);
        }

        $data = $request->validate([
            'modelo' => 'required|string',
            'marca_id' => 'required|exists:marcas,id',
            'numero_puertas' => 'required|integer|min:1',
            'color' => 'nullable|string',
            'propietarios' => 'sometimes|array',
            'propietarios.*' => 'integer|exists:personas,id'
        ]);

        $propietarios = $data['propietarios'] ?? null;
        unset($data['propietarios']);

        $vehiculo->update($data);

        if (is_array($propietarios)) {
            $vehiculo->propietarios()->sync($propietarios);
        }

        return response()->json($vehiculo->load('marca','propietarios'), 200);
    }
 /**
     * @OA\Delete(
     *     path="/api/v1/vehiculos/{id}",
     *     tags={"Vehiculo"},
     *     summary="Eliminar un vehículo",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=204, description="Vehículo eliminado exitosamente"),
     *     @OA\Response(response=404, description="Vehículo no encontrado")
     * )
     */
    public function destroy($id)
    {
        $vehiculo = Vehiculo::find($id);
        if (!$vehiculo) {
            return response()->json(['message' => 'Vehículo no encontrado'], 404);
        }
        $vehiculo->propietarios()->detach();
        $vehiculo->delete();
        return response()->json(['message' => 'Vehículo eliminado'], 200);
    }
 /**
     * @OA\Post(
     *     path="/api/v1/vehiculos/{id}/asignar-propietarios",
     *     tags={"Vehiculo"},
     *     summary="Asignar propietarios a un vehículo",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(
     *                 property="propietarios",
     *                 type="array",
     *                 @OA\Items(type="integer", example=1)
     *             )
     *         )
     *     ),
     *     @OA\Response(response=200, description="Propietarios asignados correctamente"),
     *     @OA\Response(response=404, description="Vehículo no encontrado")
     * )
     */
    // POST /api/vehiculos/{id_vehiculo}/propietarios
    public function addPropietarios(Request $request, $id_vehiculo)
    {
        $vehiculo = Vehiculo::find($id_vehiculo);
        if (!$vehiculo) {
            return response()->json(['message' => 'Vehículo no encontrado'], 404);
        }

        $data = $request->validate([
            'propietarios' => 'required|array',
            'propietarios.*' => 'integer|exists:personas,id'
        ]);

        $vehiculo->propietarios()->syncWithoutDetaching($data['propietarios']);

        return response()->json($vehiculo->load('propietarios'), 200);
    }

    public function propietarios($id)
    {
        $vehiculo = Vehiculo::with('propietarios')->find($id);
        if (!$vehiculo) {
            return response()->json(['message' => 'Vehículo no encontrado'], 404);
        }
        return response()->json($vehiculo->propietarios, 200);
    }
}
