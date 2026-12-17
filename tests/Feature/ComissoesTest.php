<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ComissoesTest extends TestCase
{
    use RefreshDatabase;

    public function test_pedagogical_user_can_manage_commissions_and_members(): void
    {
        $dados = $this->criarFuncionarios();
        $this->actingAs($dados['pedagogico']);

        $this->post(route('Comissoes.store'), [
            'designacao' => 'Comissão de Pautas',
            'estado' => 'Em Constituição',
            'cordenador_id' => $dados['coordenador_id'],
        ])->assertRedirect(route('Comissoes.index'));

        $comissaoId = DB::table('comissoes')
            ->where('designacao', 'Comissão de Pautas')
            ->value('id');

        $this->assertNotNull($comissaoId);
        $this->assertDatabaseHas('comissoes', [
            'id' => $comissaoId,
            'estado' => 'Em Constituição',
            'cordenador_id' => $dados['coordenador_id'],
        ]);
        $this->get(route('Comissoes.index'))->assertOk();

        $this->put(route('Comissoes.update', $comissaoId), [
            'designacao' => 'Comissão Final',
            'estado' => 'Ativa',
            'cordenador_id' => $dados['coordenador_id'],
        ])->assertRedirect(route('Comissoes.index'));

        $this->assertDatabaseHas('comissoes', [
            'id' => $comissaoId,
            'designacao' => 'Comissão Final',
            'estado' => 'Ativa',
        ]);

        $this->post(route('Comissoes.membro.store', $comissaoId), [
            'funcionario_id' => $dados['membro_id'],
            'funcao' => 'Relator',
        ])->assertRedirect(route('Comissoes.index'));

        $membroId = DB::table('comissao_membros')
            ->where('comissao_id', $comissaoId)
            ->value('id');

        $this->assertNotNull($membroId);
        $this->assertDatabaseHas('comissao_membros', [
            'id' => $membroId,
            'comissao_id' => $comissaoId,
            'funcionario_id' => $dados['membro_id'],
            'funcao' => 'Relator',
        ]);

        $this->delete(route('Comissoes.membro.destroy', $membroId))
            ->assertRedirect(route('Comissoes.index'));
        $this->assertDatabaseMissing('comissao_membros', ['id' => $membroId]);

        $this->delete(route('Comissoes.destroy', $comissaoId))
            ->assertRedirect(route('Comissoes.index'));
        $this->assertDatabaseMissing('comissoes', ['id' => $comissaoId]);
    }

    public function test_non_pedagogical_user_cannot_manage_commissions(): void
    {
        $user = User::factory()->create(['isPedagogico' => false]);

        $this->actingAs($user)
            ->get(route('Comissoes.index'))
            ->assertForbidden();
    }

    private function criarFuncionarios(): array
    {
        $pedagogico = User::factory()->create(['isPedagogico' => true]);
        $coordenador = User::factory()->create();
        $membro = User::factory()->create();

        $coordenadorId = DB::table('funcionarios')->insertGetId([
            'tipo' => 'Professor',
            'especialidade' => 'Coordenação',
            'telefone' => '900000001',
            'user_id' => $coordenador->id,
        ]);
        $membroId = DB::table('funcionarios')->insertGetId([
            'tipo' => 'Professor',
            'especialidade' => 'Matemática',
            'telefone' => '900000002',
            'user_id' => $membro->id,
        ]);

        return [
            'pedagogico' => $pedagogico,
            'coordenador_id' => $coordenadorId,
            'membro_id' => $membroId,
        ];
    }
}
