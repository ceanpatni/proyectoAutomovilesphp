<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * @OA\Schema(
 *     schema="Persona",
 *     title="Persona",
 *     description="Entidad que representa una persona o propietario de vehículos",
 *     type="object",
 *     required={"nombre", "cedula"},
 *     @OA\Property(property="id", type="integer", example=1, description="ID de la persona"),
 *     @OA\Property(property="nombre", type="string", example="Carlos Pérez", description="Nombre completo de la persona"),
 *     @OA\Property(property="cedula", type="string", example="1234567890", description="Cédula única de la persona"),
 *     @OA\Property(property="created_at", type="string", format="date-time", example="2025-11-11T12:00:00Z"),
 *     @OA\Property(property="updated_at", type="string", format="date-time", example="2025-11-11T12:00:00Z")
 * )
 */
class Persona extends Model
{
    use HasFactory;

    protected $table = 'personas';

    protected $fillable = [
        'nombre',
        'cedula',
    ];

    public function vehiculos()
    {
        return $this->belongsToMany(Vehiculo::class, 'vehiculo_persona', 'persona_id', 'vehiculo_id')->withTimestamps();
    }
}
