<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CarroApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_carro_crud_flow_works_with_postman_friendly_requests(): void
    {
        $payload = [
            'modelo' => 'agile',
            'ano' => 2011,
            'cor' => 'azul',
            'placa' => 'ABC1234',
            'dono' => 'daniel',
            'valor' => '67897.00',
            'potencia' => 1000,
            'fabricante' => 'william',
            'tipo_gasolina' => 'gasolina',
            'sobre' => 'melhor carro',
            'img' => '2011',
        ];

        $createResponse = $this->postJson('/api/salva_carro', $payload);

        $createResponse
            ->assertOk()
            ->assertJson([
                'erro' => 'n',
                'msg' => 'carro salvo',
            ]);

        $idCarro = $createResponse->json('carro.id');

        $this->assertNotNull($idCarro);
        $this->assertDatabaseHas('carro', [
            'id' => $idCarro,
            'modelo' => 'agile',
        ]);

        $this->postJson('/api/alterar_carro', array_merge($payload, [
            'id_carro' => $idCarro,
            'cor' => 'vermelho',
            'valor' => '70000.00',
        ]))
            ->assertOk()
            ->assertJson([
                'erro' => 'n',
            ])
            ->assertJsonPath('carro.cor', 'vermelho');

        $this->getJson('/api/todos_carros')
            ->assertOk()
            ->assertJson([
                'erro' => 'n',
                'msg' => 'carros encontrados',
            ])
            ->assertJsonCount(1, 'carro');

        $this->getJson('/api/vem_carros?fabricante=william')
            ->assertOk()
            ->assertJson([
                'erro' => 'n',
            ])
            ->assertJsonCount(1, 'data');

        $this->postJson('/api/deletar_carro', [
            'id_carro' => $idCarro,
        ])
            ->assertOk()
            ->assertJson([
                'erro' => 'n',
                'msg' => 'carro deletado',
            ]);

        $this->assertDatabaseMissing('carro', [
            'id' => $idCarro,
        ]);
    }

    public function test_todos_carros_returns_empty_list_when_there_are_no_cars(): void
    {
        $this->getJson('/api/todos_carros')
            ->assertOk()
            ->assertJson([
                'erro' => 'n',
                'msg' => 'nenhum carro encontrado',
                'total' => 0,
            ])
            ->assertJsonCount(0, 'carro')
            ->assertJsonCount(0, 'carros');
    }
}
