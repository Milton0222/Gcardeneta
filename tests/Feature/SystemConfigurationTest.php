<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SystemConfigurationTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_pedagogical_users_can_open_system_configuration(): void
    {
        $user = User::factory()->create(['isPedagogico' => false]);

        $this->actingAs($user)
            ->get(route('configuracao.index'))
            ->assertForbidden();
    }

    public function test_pedagogical_users_can_manage_academic_years_and_classes(): void
    {
        $user = User::factory()->create(['isPedagogico' => true]);
        $this->actingAs($user);

        $this->post(route('configuracao.anos.store'), [
            'designacao' => '2026/2027',
            'data_inicio' => '2026-09-01',
            'data_fim' => '2027-06-30',
        ])->assertRedirect(route('configuracao.index'));

        $this->assertDatabaseHas('ano_lectivos', [
            'designacao' => '2026/2027',
            'data_inicio' => '2026-09-01',
            'data_fim' => '2027-06-30',
        ]);

        $this->post(route('configuracao.classes.store'), [
            'nome' => '7A',
            'nivel' => 'I Siculo',
        ])->assertRedirect(route('configuracao.index'));

        $this->assertDatabaseHas('classes', [
            'nome' => '7A',
            'nivel' => 'I Siculo',
        ]);
    }

    public function test_pedagogical_users_can_assign_access_levels_but_cannot_remove_their_own(): void
    {
        $pedagogico = User::factory()->create(['isPedagogico' => true]);
        $professor = User::factory()->create();
        $this->actingAs($pedagogico);

        $this->put(route('configuracao.acessos.update', $professor), [
            'niveis' => ['isProfessor'],
        ])->assertRedirect(route('configuracao.index'));

        $this->assertDatabaseHas('users', [
            'id' => $professor->id,
            'isProfessor' => true,
            'isPedagogico' => false,
        ]);

        $this->put(route('configuracao.acessos.update', $pedagogico), [
            'niveis' => ['isSecretaria'],
        ])->assertSessionHasErrors('niveis');

        $this->assertDatabaseHas('users', [
            'id' => $pedagogico->id,
            'isPedagogico' => true,
        ]);
    }
}
