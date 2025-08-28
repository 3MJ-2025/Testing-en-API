<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class BebidaTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware();
    }
    

    public function test_ListarBebidas(): void
    {
        $response = $this->get('/api/bebidas');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            '*' => [
                'id',
                'nombre',
                'capacidad',
                'stock',
                'tipo',
                'marca',
                'created_at',
                'updated_at',
                'deleted_at'
            ]
        ]);
    }

    public function test_BuscarBebidaExistente(): void
    {

        $response = $this->get('/api/bebidas/1000');
        $response->assertStatus(200);
        $response->assertJsonStructure([
                'id',
                'nombre',
                'capacidad',
                'stock',
                'tipo',
                'marca',
                'created_at',
                'updated_at',
                'deleted_at'
        ]);
    }

    public function test_BuscarBebidaInexistente(): void
    {
        $response = $this->get('/api/bebidas/99999');
        $response->assertStatus(404);
    }

    public function test_CrearBebida(): void
    {
        $data = [
            'nombre' => 'Coca-Cola',
            'capacidad' => 500,
            'stock' => 100,
            'tipo' => 'Gaseosa',
            'marca' => 'Coca-Cola'
        ];

        $response = $this->post('/api/bebidas', $data);
        $response->assertStatus(201);
        $response->assertJsonFragment($data);
        $this->assertDatabaseHas('bebidas', $data);
    }

    public function test_EliminarBebidaExistente(): void
    {
        $response = $this->delete('/api/bebidas/10');
        $response->assertStatus(200);
        $response->assertJson([
            'mensaje' => 'Bebida 10 eliminada'
        ]);

        $this->assertDatabaseMissing('bebidas', [
            'id' => 10,
            'deleted_at' => null
        ]);
    }

    public function test_EliminarBebidaInexistente(): void
    {
        $response = $this->delete('/api/bebidas/99999');
        $response->assertStatus(404);
    }

    public function test_EditarBebidaExistente(): void
    {
        $data = [
            'nombre' => 'Pepsi',
            'capacidad' => 600,
            'stock' => 150,
            'tipo' => 'Gaseosa',
            'marca' => 'PepsiCo'
        ];

        $response = $this->put('/api/bebidas/5', $data);
        $response->assertStatus(200);
        $response->assertJsonFragment($data);
        $this->assertDatabaseHas('bebidas', array_merge(['id' => 5], $data));
    }

    public function test_EditarBebidaInexistente(): void
    {
        $data = [
            'nombre' => 'Fanta',
            'capacidad' => 400,
            'stock' => 80,
            'tipo' => 'Gaseosa',
            'marca' => 'Coca-Cola'
        ];

        $response = $this->put('/api/bebidas/99999', $data);
        $response->assertStatus(404);
    }

}
