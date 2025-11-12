<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Persona;
use App\Models\Vehiculo;
use Illuminate\Validation\Rule;

/**
 * @OA\Tag(
 *     name="Persona",
 *     description="Operaciones CRUD sobre personas"
 * )
 */
class PersonaController extends Controller
{
      /**
     * @OA\Get(
     *     path="/api/v1/personas",
     *     tags={"Persona"},
     *     summary="Listar todas las personas",
     *     @OA\Response(
     *         response=200,
     *         description="Lista de personas",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Persona"))
     *     )
     * )
     */
    public function index()
    {
        return response()->json(Persona::all(), 200);
    }

    
    /**
     * @OA\Post(
     *     path="/api/v1/personas",
     *     tags={"Persona"},
     *     summary="Crear una nueva persona",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/Persona")
     *     ),
     *     @OA\Response(response=201, description="Persona creada exitosamente"),
     *     @OA\Response(response=400, description="Datos inválidos")
     * )
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string',
            'cedula' => 'required|string|unique:personas,cedula',
        ]);

        $persona = Persona::create($data);
        return response()->json($persona, 201);
    }


    /**
     * @OA\Get(
     *     path="/api/v1/personas/{id}",
     *     tags={"Persona"},
     *     summary="Obtener una persona por su ID",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="ID de la persona"
     *     ),
     *     @OA\Response(response=200, description="Persona encontrada", @OA\JsonContent(ref="#/components/schemas/Persona")),
     *     @OA\Response(response=404, description="Persona no encontrada")
     * )
     */
    public function show($id)
    {
        $persona = Persona::find($id);
        if (!$persona) {
            return response()->json(['message' => 'Persona no encontrada'], 404);
        }
        return response()->json($persona, 200);
    }

      /**
     * @OA\Put(
     *     path="/api/v1/personas/{id}",
     *     tags={"Persona"},
     *     summary="Actualizar una persona existente",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(required=true, @OA\JsonContent(ref="#/components/schemas/Persona")),
     *     @OA\Response(response=200, description="Persona actualizada exitosamente"),
     *     @OA\Response(response=404, description="Persona no encontrada")
     * )
     */
    public function update(Request $request, $id)
    {
        $persona = Persona::find($id);
        if (!$persona) {
            return response()->json(['message' => 'Persona no encontrada'], 404);
        }

        $data = $request->validate([
            'nombre' => 'required|string',
            'cedula' => ['required','string', Rule::unique('personas','cedula')->ignore($persona->id)],
        ]);

        $persona->update($data);
        return response()->json($persona, 200);
    }

      /**
     * @OA\Delete(
     *     path="/api/v1/personas/{id}",
     *     tags={"Persona"},
     *     summary="Eliminar una persona",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         description="ID de la persona a eliminar"
     *     ),
     *     @OA\Response(response=204, description="Persona eliminada exitosamente"),
     *     @OA\Response(response=404, description="Persona no encontrada")
     * )
     */
    public function destroy($id)
    {
        $persona = Persona::find($id);
        if (!$persona) {
            return response()->json(['message' => 'Persona no encontrada'], 404);
        }
        $persona->delete();
        return response()->json(['message' => 'Persona eliminada'], 200);
    }

    // GET /api/personas/{id}/vehiculos
    public function vehiculos($id)
    {
        $persona = Persona::find($id);
        if (!$persona) {
            return response()->json(['message' => 'Persona no encontrada'], 404);
        }
        return response()->json($persona->vehiculos()->with('marca')->get(), 200);
    }
}
