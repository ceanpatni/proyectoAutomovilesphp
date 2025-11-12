<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


/**
 * @OA\Schema(
 *     schema="Vehiculo",
 *     title="Vehiculo",
 *     description="Entidad que representa un vehículo",
 *     type="object",
 *     required={"modelo", "marca_id", "numero_puertas", "color"},
 *     @OA\Property(property="id", type="integer", example=1, description="ID del vehículo"),
 *     @OA\Property(property="modelo", type="string", example="Corolla", description="Modelo del vehículo"),
 *     @OA\Property(property="marca_id", type="integer", example=1, description="ID de la marca asociada"),
 *     @OA\Property(property="numero_puertas", type="integer", example=4, description="Número de puertas del vehículo"),
 *     @OA\Property(property="color", type="string", example="Rojo", description="Color del vehículo"),
 *     @OA\Property(
 *         property="marca",
 *         ref="#/components/schemas/MarcaVehiculo",
 *         description="Marca del vehículo"
 *     ),
 *     @OA\Property(
 *         property="propietarios",
 *         type="array",
 *         @OA\Items(ref="#/components/schemas/Persona"),
 *         description="Lista de propietarios del vehículo"
 *     ),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2025-11-11T12:00:00Z"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2025-11-11T12:00:00Z")
 * )
 */
class Vehiculo extends Model
{
    use HasFactory;

    protected $table = 'vehiculos';

    protected $fillable = [
        'modelo',
        'marca_id',
        'numero_puertas',
        'color',
    ];

    public function marca()
    {
        return $this->belongsTo(MarcaVehiculo::class, 'marca_id');
    }

    public function propietarios()
    {
        return $this->belongsToMany(Persona::class, 'vehiculo_persona', 'vehiculo_id', 'persona_id')->withTimestamps();
    }
}
