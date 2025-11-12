<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PersonaTest extends TestCase
{
    use RefreshDatabase;

    public function test_crud_persona()
    {
        $payload = ['nombre'=>'Juan','cedula'=>'12345'];
        $res = $this->postJson('/api/v1/personas', $payload);
        $res->assertStatus(201)->assertJsonFragment(['cedula'=>'12345']);
        $id = $res->json('id');

        $this->getJson("/api/v1/personas/{$id}")->assertStatus(200);
        $this->putJson("/api/v1/personas/{$id}", ['nombre'=>'Juan P','cedula'=>'12345'])->assertStatus(200);
        $this->deleteJson("/api/v1/personas/{$id}")->assertStatus(200);
    }
}
