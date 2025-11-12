<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\MarcaVehiculo;
use App\Models\Persona;

class VehiculoTest extends TestCase
{
    use RefreshDatabase;

    public function test_crud_vehiculo_and_propietarios()
    {
        $marca = MarcaVehiculo::create(['nombre_marca'=>'Ford','pais'=>'USA']);
        $persona = Persona::create(['nombre'=>'Ana','cedula'=>'98765']);

        $payload = [
            'modelo'=>'Fiesta',
            'marca_id'=>$marca->id,
            'numero_puertas'=>4,
            'color'=>'Rojo',
            'propietarios'=>[$persona->id]
        ];

        $res = $this->postJson('/api/v1/vehiculos', $payload);
        $res->assertStatus(201)->assertJsonFragment(['modelo'=>'Fiesta']);
        $vehiculo_id = $res->json('id');

        $this->getJson("/api/v1/vehiculos/{$vehiculo_id}")->assertStatus(200)->assertJsonFragment(['color'=>'Rojo']);

        // add propietario
        $persona2 = Persona::create(['nombre'=>'Luis','cedula'=>'22222']);
        $this->postJson("/api/v1/vehiculos/{$vehiculo_id}/propietarios", ['propietarios'=>[$persona2->id]])->assertStatus(200);

        $this->deleteJson("/api/v1/vehiculos/{$vehiculo_id}")->assertStatus(200);
    }
}
