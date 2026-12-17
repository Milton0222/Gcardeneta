<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ConsultaBoletimTest extends TestCase
{
    use RefreshDatabase;

    public function test_encarregado_can_list_student_turmas_newest_first_and_view_boletim(): void
    {
        $dados = $this->criarEstrutura();
        $this->actingAs($dados['encarregado']);

        $this->get(route('Consulta.show', $dados['aluno_id']))
            ->assertOk()
            ->assertJsonCount(2, 'turmas')
            ->assertJsonPath('turmas.0.ano_lectivo', '2025/2026')
            ->assertJsonPath('turmas.1.ano_lectivo', '2024/2025');

        $this->get(route('Consulta.show', [
            'Consultum' => $dados['aluno_id'],
            'matricula_id' => $dados['matricula_atual_id'],
        ]))
            ->assertOk()
            ->assertJsonPath('matricula.ano_lectivo', '2025/2026')
            ->assertJsonPath('disciplinas.0.disciplina', 'Matemática')
            ->assertJsonPath('disciplinas.0.trimestres.0', 13)
            ->assertJsonPath('disciplinas.0.mfd', 13)
            ->assertJsonPath('disciplinas.0.situacao', 'Apto')
            ->assertJsonPath('faltas.0', 1)
            ->assertJsonPath('media_geral', 13)
            ->assertJsonPath('aluno.nome_pai', 'Pai')
            ->assertJsonPath('aluno.nome_mae', 'Mãe')
            ->assertJsonPath('aluno.identidade', '004000000LA001')
            ->assertJsonPath('aluno.encarregado.nome', 'Encarregado Teste')
            ->assertJsonPath('aluno.encarregado.telefone', '900000001')
            ->assertJsonPath('aluno.foto_url', 'http://localhost/assetes/arquivos/aluno.jpg');
    }

    public function test_encarregado_cannot_view_another_encarregado_student(): void
    {
        $dados = $this->criarEstrutura();
        $outroEncarregado = User::factory()->create(['isEncarregado' => true]);

        $this->actingAs($outroEncarregado)
            ->get(route('Consulta.show', $dados['aluno_id']))
            ->assertNotFound();
    }

    private function criarEstrutura(): array
    {
        $encarregado = User::factory()->create([
            'name' => 'Encarregado Teste',
            'isEncarregado' => true,
        ]);
        $alunoUser = User::factory()->create(['isAluno' => true]);
        $coordenadorUser = User::factory()->create();

        $encarregadoId = DB::table('encarregados')->insertGetId([
            'telefone' => '900000001',
            'parentesco' => 'Pai',
            'user_id' => $encarregado->id,
        ]);
        $alunoId = DB::table('alunos')->insertGetId([
            'genero' => 'M',
            'data_nascimento' => '2010-01-01',
            'estado' => 'Retido',
            'nome_pai' => 'Pai',
            'nome_mae' => 'Mãe',
            'itentidade' => '004000000LA001',
            'data_emissao' => '2024-01-10',
            'user_id' => $alunoUser->id,
            'encarregado_id' => $encarregadoId,
        ]);
        $coordenadorId = DB::table('funcionarios')->insertGetId([
            'tipo' => 'Professor',
            'especialidade' => 'Coordenação',
            'telefone' => '900000002',
            'user_id' => $coordenadorUser->id,
        ]);
        $classeId = DB::table('classes')->insertGetId([
            'nome' => '7A',
            'nivel' => 'I Siculo',
        ]);
        $disciplinaId = DB::table('discplinas')->insertGetId([
            'nome' => 'Matemática',
            'carga_horaria' => 120,
        ]);

        $anos = [
            ['2024/2025', '2024-09-01', '2025-06-30'],
            ['2025/2026', '2025-09-01', '2026-06-30'],
        ];
        $matriculaIds = [];

        foreach ($anos as $index => [$designacao, $inicio, $fim]) {
            $anoId = DB::table('ano_lectivos')->insertGetId([
                'designacao' => $designacao,
                'data_inicio' => $inicio,
                'data_fim' => $fim,
            ]);
            DB::table('atribuicoes')->insert([
                'professor_id' => $coordenadorId,
                'disciplina_id' => $disciplinaId,
                'classe_id' => $classeId,
                'lectivo_id' => $anoId,
            ]);
            $turmaId = DB::table('turmas')->insertGetId([
                'designacao' => $index === 0 ? 'B' : 'A',
                'turno' => 'Manhã',
                'qtd_aluno' => 1,
                'n_sala' => 1,
                'cordenador_id' => $coordenadorId,
                'classe_id' => $classeId,
                'lectivo_id' => $anoId,
            ]);
            $matriculaIds[$index] = DB::table('matriculas')->insertGetId([
                'estado' => 'Retido',
                'cogigo_matricula' => 'MAT-' . ($index + 1),
                'foto' => $index === 1 ? 'aluno.jpg' : null,
                'aluno_id' => $alunoId,
                'turma_id' => $turmaId,
            ]);
        }

        foreach ([10, 12, 14, 16, 18] as $numero => $nota) {
            DB::table('avaliacoes')->insert([
                'trimestre' => '1º trimestre',
                'tipo' => 'Continuas',
                'subtipo' => null,
                'numero' => $numero + 1,
                'nota' => $nota,
                'matricula_id' => $matriculaIds[1],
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
                'matricula_id' => $matriculaIds[1],
                'disciplina_id' => $disciplinaId,
            ]);
        }
        DB::table('assiduidades')->insert([
            'tipo' => 'F',
            'estado' => 1,
            'trimestre' => '1º trimestre',
            'matricula_id' => $matriculaIds[1],
            'professor_id' => $coordenadorId,
        ]);

        return [
            'encarregado' => $encarregado,
            'aluno_id' => $alunoId,
            'matricula_atual_id' => $matriculaIds[1],
        ];
    }
}
