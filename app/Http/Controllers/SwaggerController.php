<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     title="API Proyecto Automóviles",
 *     version="1.0.0",
 *     description="Documentación completa de la API REST del Proyecto Automóviles. Contiene los endpoints CRUD de Marcas, Personas y Vehículos.",
 *     @OA\Contact(
 *         email="soporte@miempresa.com",
 *         name="Equipo de Desarrollo"
 *     )
 * )
 *
 * @OA\Server(
 *     url="http://localhost:8000/api/v1",
 *     description="Servidor local de desarrollo"
 * )
 *
 * @OA\Tag(
 *     name="MarcaVehiculo",
 *     description="Operaciones sobre marcas de vehículos"
 * )
 *
 * @OA\Tag(
 *     name="Persona",
 *     description="Operaciones sobre personas"
 * )
 *
 * @OA\Tag(
 *     name="Vehiculo",
 *     description="Operaciones sobre vehículos"
 * )
 */
class SwaggerController extends Controller
{
    // Este controlador no contiene métodos.
    // Solo define la información global de la API para Swagger.
}
