<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_convidado_nao_pode_criar_tarefa(): void
    {
        $response = $this->post('/tasks', [
            'name' => 'Teste',
            'category' => 'Trabalho',
            'priority' => 'high',
        ]);

        $response->assertRedirect('/login');
        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_usuario_autenticado_pode_criar_tarefa(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/tasks', [
            'name' => 'Planejar a semana',
            'category' => 'Trabalho',
            'priority' => 'high',
            'due_date' => '2026-12-31',
        ]);

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('tasks', [
            'name' => 'Planejar a semana',
            'category' => 'Trabalho',
            'priority' => 'high',
            'due_date' => '2026-12-31',
            'status' => 'pending',
        ]);
    }

    public function test_campos_obrigatorios_sao_validados(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/tasks', []);

        $response->assertSessionHasErrors(['name', 'category', 'priority']);
        $this->assertDatabaseCount('tasks', 0);
    }

    public function test_prioridade_invalida_e_rejeitada(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/tasks', [
            'name' => 'Teste',
            'category' => 'Trabalho',
            'priority' => 'urgentissima',
        ]);

        $response->assertSessionHasErrors('priority');
        $this->assertDatabaseCount('tasks', 0);
    }
}
