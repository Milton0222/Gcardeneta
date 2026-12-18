<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_pedagogical_user_can_view_audit_logs_with_entity_links(): void
    {
        $pedagogico = User::factory()->create(['isPedagogico' => true]);
        DB::table('audit_logs')->insert([
            'user_id' => $pedagogico->id,
            'service' => 'Lançamento de avaliação',
            'entity_type' => 'Avaliação',
            'entity_id' => 10,
            'entity_label' => 'Turma A · Matemática',
            'url' => route('Turma.show', 10),
            'occurred_at' => '2026-12-18 15:00:00',
        ]);

        $this->actingAs($pedagogico)
            ->get(route('Auditoria.index'))
            ->assertOk()
            ->assertSee('Lançamento de avaliação')
            ->assertSee('Turma A · Matemática')
            ->assertSee('Abrir entidade')
            ->assertSee(route('Turma.show', 10), false);
    }

    public function test_non_pedagogical_user_cannot_view_audit_logs(): void
    {
        $user = User::factory()->create(['isPedagogico' => false]);

        $this->actingAs($user)
            ->get(route('Auditoria.index'))
            ->assertForbidden();
    }

    public function test_audit_logger_records_actor_service_entity_and_link(): void
    {
        $pedagogico = User::factory()->create(['isPedagogico' => true]);
        $this->actingAs($pedagogico);

        AuditLogger::registrar(
            'Registo de presença',
            'Presença',
            25,
            'Turma A · Matrícula #10',
            route('Turma.show', 1)
        );

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $pedagogico->id,
            'service' => 'Registo de presença',
            'entity_type' => 'Presença',
            'entity_id' => 25,
            'entity_label' => 'Turma A · Matrícula #10',
            'url' => route('Turma.show', 1),
        ]);
    }

    public function test_role_middleware_restricts_routes_by_user_type(): void
    {
        $secretaria = User::factory()->create(['isSecretaria' => true]);
        $professor = User::factory()->create(['isProfessor' => true]);
        $aluno = User::factory()->create(['isAluno' => true]);

        $this->actingAs($secretaria)
            ->delete(route('Turma.destroy', 999))
            ->assertForbidden();

        $this->actingAs($professor)
            ->get(route('Pauta.create'))
            ->assertForbidden();

        $this->actingAs($aluno)
            ->get(route('pauta.revisao'))
            ->assertForbidden();
    }
}
