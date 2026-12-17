<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PautaHomologacaoTest extends TestCase
{
    use RefreshDatabase;

    public function test_pedagogical_user_can_homologate_a_mini_pauta(): void
    {
        $dados = $this->criarEstruturaAcademica();
        $this->actingAs($dados['pedagogico']);

        $this->post(route('Pauta.store'), [
            'turma_id' => $dados['turma_id'],
            'tipo' => 'Mini Pauta',
            'trimestre' => '1º trimestre',
            'disciplina_id' => $dados['disciplina_ids'][0],
            'comissao_id' => $dados['comissao_id'],
        ])->assertRedirect(route('Pauta.create', [
            'turma_id' => $dados['turma_id'],
            'tipo' => 'Mini Pauta',
            'trimestre' => '1º trimestre',
            'disciplina_id' => $dados['disciplina_ids'][0],
        ]));

        $this->assertDatabaseHas('pautas', [
            'turma_id' => $dados['turma_id'],
            'disciplina_id' => $dados['disciplina_ids'][0],
            'tipo' => 'Mini Pauta',
            'estado' => 'Homologado',
        ]);
        $this->assertDatabaseHas('pauta_itens', [
            'matricula_id' => $dados['matricula_id'],
            'situcao' => 'Apto',
            'mc' => 14,
            'npt' => 12,
            'mt' => 13,
        ]);
    }

    public function test_pedagogical_user_can_homologate_a_final_pauta_without_a_discipline(): void
    {
        $dados = $this->criarEstruturaAcademica();
        $this->actingAs($dados['pedagogico']);

        $this->post(route('Pauta.store'), [
            'turma_id' => $dados['turma_id'],
            'tipo' => 'Final',
            'trimestre' => '1º trimestre',
            'comissao_id' => $dados['comissao_id'],
        ])->assertRedirect(route('Pauta.create', [
            'turma_id' => $dados['turma_id'],
            'tipo' => 'Final',
            'trimestre' => '1º trimestre',
            'disciplina_id' => null,
        ]));

        $this->assertDatabaseHas('pautas', [
            'turma_id' => $dados['turma_id'],
            'disciplina_id' => null,
            'tipo' => 'Final',
            'estado' => 'Homologado',
        ]);
        $this->assertDatabaseHas('pauta_itens', [
            'matricula_id' => $dados['matricula_id'],
            'situcao' => 'Apto',
            'mf' => 13,
        ]);
    }

    private function criarEstruturaAcademica(): array
    {
        $pedagogico = User::factory()->create(['isPedagogico' => true]);
        $cordenador = User::factory()->create();
        $alunoUser = User::factory()->create();
        $encarregadoUser = User::factory()->create();

        $anoLectivoId = DB::table('ano_lectivos')->insertGetId([
            'designacao' => '2026/2027',
            'data_inicio' => '2026-09-01',
            'data_fim' => '2027-06-30',
        ]);
        $classeId = DB::table('classes')->insertGetId([
            'nome' => '7A',
            'nivel' => 'I Siculo',
        ]);
        $cordenadorId = DB::table('funcionarios')->insertGetId([
            'tipo' => 'Professor',
            'especialidade' => 'Coordenação',
            'telefone' => '900000001',
            'user_id' => $cordenador->id,
        ]);
        $turmaId = DB::table('turmas')->insertGetId([
            'designacao' => 'A',
            'turno' => 'Manhã',
            'qtd_aluno' => 1,
            'n_sala' => 1,
            'cordenador_id' => $cordenadorId,
            'classe_id' => $classeId,
            'lectivo_id' => $anoLectivoId,
        ]);
        $disciplinaIds = [];

        foreach (['Matemática', 'Português'] as $nome) {
            $disciplinaId = DB::table('discplinas')->insertGetId([
                'nome' => $nome,
                'carga_horaria' => 120,
            ]);
            DB::table('atribuicoes')->insert([
                'professor_id' => $cordenadorId,
                'disciplina_id' => $disciplinaId,
                'classe_id' => $classeId,
                'lectivo_id' => $anoLectivoId,
            ]);
            $disciplinaIds[] = $disciplinaId;
        }

        $comissaoId = DB::table('comissoes')->insertGetId([
            'designacao' => 'Comissão de Pautas',
            'estado' => 'Ativa',
            'cordenador_id' => $cordenadorId,
        ]);
        $encarregadoId = DB::table('encarregados')->insertGetId([
            'telefone' => '900000002',
            'parentesco' => 'Pai',
            'user_id' => $encarregadoUser->id,
        ]);
        $alunoId = DB::table('alunos')->insertGetId([
            'genero' => 'M',
            'data_nascimento' => '2010-01-01',
            'estado' => 'Retido',
            'nome_pai' => 'Pai',
            'nome_mae' => 'Mãe',
            'user_id' => $alunoUser->id,
            'encarregado_id' => $encarregadoId,
        ]);
        $matriculaId = DB::table('matriculas')->insertGetId([
            'estado' => 'Retido',
            'cogigo_matricula' => 'MAT-001',
            'aluno_id' => $alunoId,
            'turma_id' => $turmaId,
        ]);

        foreach ($disciplinaIds as $disciplinaId) {
            foreach ([10, 12, 14, 16, 18] as $numero => $nota) {
                DB::table('avaliacoes')->insert([
                    'trimestre' => '1º trimestre',
                    'tipo' => 'Continuas',
                    'subtipo' => null,
                    'numero' => $numero + 1,
                    'nota' => $nota,
                    'matricula_id' => $matriculaId,
                    'disciplina_id' => $disciplinaId,
                ]);
            }

            foreach ([['PP', 10], ['PT', 14]] as [$subtipo, $nota]) {
                DB::table('avaliacoes')->insert([
                    'trimestre' => '1º trimestre',
                    'tipo' => 'Prova trimestrais',
                    'subtipo' => $subtipo,
                    'numero' => null,
                    'nota' => $nota,
                    'matricula_id' => $matriculaId,
                    'disciplina_id' => $disciplinaId,
                ]);
            }
        }

        return [
            'pedagogico' => $pedagogico,
            'turma_id' => $turmaId,
            'disciplina_ids' => $disciplinaIds,
            'comissao_id' => $comissaoId,
            'matricula_id' => $matriculaId,
        ];
    }
}
