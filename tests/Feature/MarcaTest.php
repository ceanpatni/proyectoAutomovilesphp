<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\MarcaVehiculo;

class MarcaTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_read_update_delete_marca()
    {
        // create
        $payload = ['nombre_marca' => 'Toyota', 'pais' => 'Japan'];
        $res = $this->postJson('/api/v1/marcas', $payload);
        $res->assertStatus(201)->assertJsonFragment(['nombre_marca' => 'Toyota']);

        $id = $res->json('id');

        // read
        $this->getJson("/api/v1/marcas/{$id}")->assertStatus(200)->assertJsonFragment(['pais'=>'Japan']);

        // update
        $this->putJson("/api/v1/marcas/{$id}", ['nombre_marca'=>'Toyota Updated','pais'=>'Japan'])->assertStatus(200)->assertJsonFragment(['nombre_marca'=>'Toyota Updated']);

        // delete
        $this->deleteJson("/api/v1/marcas/{$id}")->assertStatus(200);
        $this->getJson("/api/v1/marcas/{$id}")->assertStatus(404);
    }
}
