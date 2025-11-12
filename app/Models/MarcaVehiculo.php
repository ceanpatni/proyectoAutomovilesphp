<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
/**
 * @OA\Schema(
 *     schema="MarcaVehiculo",
 *     title="MarcaVehiculo",
 *     description="Entidad que representa una marca de vehículo",
 *     type="object",
 *     required={"nombre_marca", "pais"},
 *     @OA\Property(property="id", type="integer", example=1, description="ID de la marca"),
 *     @OA\Property(property="nombre_marca", type="string", example="Toyota", description="Nombre de la marca"),
 *     @OA\Property(property="pais", type="string", example="Japón", description="País de origen de la marca"),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2025-11-11T12:00:00Z"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2025-11-11T12:00:00Z")
 * )
 */
class MarcaVehiculo extends Model
{
    use HasFactory;

    protected $table = 'marcas';

    protected $fillable = [
        'nombre_marca',
        'pais',
    ];

    public function vehiculos()
    {
        return $this->hasMany(Vehiculo::class, 'marca_id');
    }
}
