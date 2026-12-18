<?php

namespace App\Http\Controllers;

use App\Models\alunos;
use App\Models\assiduidades;
use App\Models\atribuicoes;
use App\Models\avaliacoes;
use App\Models\encarregados;
use App\Models\matriculas;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class consultaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dados = $this->alunosPermitidos();

        return view('consultas.alunos', compact('dados'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        return view('consultas.boletim');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $aluno = $this->alunoPermitido((int) $id);
        $matriculas = matriculas::with([
            'turma.classe',
            'turma.lectivo',
        ])
            ->where('aluno_id', $aluno->id)
            ->get()
            ->sort(function ($a, $b) {
                $inicioA = $a->turma->lectivo->data_inicio ?? '';
                $inicioB = $b->turma->lectivo->data_inicio ?? '';

                if ($inicioA === $inicioB) {
                    return $b->created_at <=> $a->created_at;
                }

                return $inicioB <=> $inicioA;
            })
            ->values();

        $matriculaId = request()->integer('matricula_id');

        if (!$matriculaId) {
            return response()->json([
                'aluno' => [
                    'id' => $aluno->id,
                    'nome' => $aluno->perfilAluno->name ?? 'Aluno sem nome',
                ],
                'turmas' => $matriculas->map(fn ($matricula) => [
                    'matricula_id' => $matricula->id,
                    'turma_id' => $matricula->turma_id,
                    'classe' => $matricula->turma->classe->nome ?? '',
                    'designacao' => $matricula->turma->designacao,
                    'turno' => $matricula->turma->turno,
                    'ano_lectivo' => $matricula->turma->lectivo->designacao ?? '',
                    'estado' => $matricula->estado,
                ]),
            ]);
        }

        $matricula = $matriculas->firstWhere('id', $matriculaId);
        if (!$matricula) {
            throw ValidationException::withMessages([
                'matricula_id' => 'Esta turma não pertence ao educando seleccionado.',
            ]);
        }

        return response()->json($this->boletimDaMatricula($aluno, $matricula));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function assiduidade(Request $request)
    {
        $dados = $this->alunosPermitidos();
        $filtros = $request->validate([
            'aluno_id' => ['nullable', 'integer'],
            'matricula_id' => ['nullable', 'integer'],
            'periodo' => ['nullable', 'in:semanal,mensal'],
            'data' => ['nullable', 'date'],
        ]);

        $periodo = $filtros['periodo'] ?? 'mensal';
        $dataSelecionada = CarbonImmutable::parse($filtros['data'] ?? now()->toDateString());
        $alunoSelecionado = null;
        $matriculas = collect();
        $matriculaSelecionada = null;
        $dias = collect();
        $totalPresencas = 0;
        $totalFaltas = 0;

        if (!empty($filtros['aluno_id'])) {
            $alunoSelecionado = $dados->firstWhere('id', (int) $filtros['aluno_id']);
            if (!$alunoSelecionado) {
                abort(404);
            }

            $matriculas = matriculas::with([
                'turma.classe',
                'turma.lectivo',
            ])
                ->where('aluno_id', $alunoSelecionado->id)
                ->get()
                ->sort(function ($a, $b) {
                    $inicioA = $a->turma->lectivo->data_inicio ?? '';
                    $inicioB = $b->turma->lectivo->data_inicio ?? '';

                    if ($inicioA === $inicioB) {
                        return $b->created_at <=> $a->created_at;
                    }

                    return $inicioB <=> $inicioA;
                })
                ->values();

            if (!empty($filtros['matricula_id'])) {
                $matriculaSelecionada = $matriculas->firstWhere('id', (int) $filtros['matricula_id']);
                if (!$matriculaSelecionada) {
                    abort(404);
                }
            }
        }

        if ($matriculaSelecionada) {
            [$inicio, $fim] = $periodo === 'semanal'
                ? [$dataSelecionada->startOfWeek(CarbonImmutable::MONDAY), $dataSelecionada->endOfWeek(CarbonImmutable::SUNDAY)]
                : [$dataSelecionada->startOfMonth(), $dataSelecionada->endOfMonth()];

            $marcacoes = assiduidades::where('matricula_id', $matriculaSelecionada->id)
                ->whereBetween('data', [$inicio->toDateString(), $fim->toDateString()])
                ->get()
                ->keyBy(fn ($marcacao) => $marcacao->data->format('Y-m-d'));

            $dia = $inicio;
            while ($dia->lte($fim)) {
                if ($dia->isWeekday()) {
                    $marcacao = $marcacoes->get($dia->toDateString());
                    $tipo = $marcacao?->tipo;

                    if ($tipo === 'P') {
                        $totalPresencas++;
                    } elseif ($tipo === 'F') {
                        $totalFaltas++;
                    }

                    $dias->push([
                        'data' => $dia,
                        'tipo' => $tipo,
                    ]);
                }

                $dia = $dia->addDay();
            }
        }

        return view('consultas.assiduidades', compact(
            'dados',
            'filtros',
            'periodo',
            'dataSelecionada',
            'alunoSelecionado',
            'matriculas',
            'matriculaSelecionada',
            'dias',
            'totalPresencas',
            'totalFaltas'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    private function alunoPermitido(int $alunoId): alunos
    {
        $user = Auth::user();
        $query = alunos::with([
            'perfilAluno',
            'encarregado.perfilEncarregado',
        ])
            ->whereKey($alunoId);

        if ($user->isEncarregado) {
            $encarregadoId = encarregados::where('user_id', $user->id)->value('id');
            $query->where('encarregado_id', $encarregadoId ?: 0);
        } elseif ($user->isAluno) {
            $query->where('user_id', $user->id);
        }

        return $query->firstOrFail();
    }

    private function alunosPermitidos()
    {
        $user = Auth::user();
        $query = alunos::with('perfilAluno');

        if ($user->isEncarregado) {
            $encarregadoId = encarregados::where('user_id', $user->id)->value('id');
            $query->where('encarregado_id', $encarregadoId ?: 0);
        } elseif ($user->isAluno) {
            $query->where('user_id', $user->id);
        }

        return $query->get();
    }

    private function boletimDaMatricula(alunos $aluno, matriculas $matricula): array
    {
        $turma = $matricula->turma;
        $disciplinas = atribuicoes::with('disciplina')
            ->where('classe_id', $turma->classe_id)
            ->where('lectivo_id', $turma->lectivo_id)
            ->whereNotNull('disciplina_id')
            ->get()
            ->pluck('disciplina')
            ->filter()
            ->unique('id')
            ->sortBy('nome')
            ->values();

        $avaliacoes = avaliacoes::where('matricula_id', $matricula->id)
            ->whereIn('disciplina_id', $disciplinas->pluck('id'))
            ->orderBy('numero')
            ->orderBy('id')
            ->get();
        $avaliacoesPorDisciplina = $avaliacoes->groupBy('disciplina_id');
        $faltasPorTrimestre = assiduidades::where('matricula_id', $matricula->id)
            ->where('tipo', 'F')
            ->get()
            ->groupBy('trimestre')
            ->map->count();

        $trimestres = ['1º trimestre', '2º trimestre', '3º trimestre'];
        $linhas = $disciplinas->map(function ($disciplina) use ($avaliacoesPorDisciplina, $trimestres) {
            $notas = $avaliacoesPorDisciplina->get($disciplina->id, collect());
            $medias = [];

            foreach ($trimestres as $trimestre) {
                $medias[$trimestre] = $this->mediaTrimestral(
                    $notas->where('trimestre', $trimestre)
                );
            }

            $mediasValidas = collect($medias)->filter(fn ($media) => $media !== null);
            $mfd = $mediasValidas->isNotEmpty() ? $mediasValidas->avg() : null;

            return [
                'disciplina' => $disciplina->nome,
                'trimestres' => array_map(
                    fn ($trimestre) => $medias[$trimestre],
                    $trimestres
                ),
                'mfd' => $mfd,
                'exame' => null,
                'mf' => $mfd,
                'situacao' => $this->situacaoPorNota($mfd),
            ];
        });

        $mediasGerais = $linhas->pluck('mf')->filter(fn ($media) => $media !== null);
        $foto = $matricula->foto
            ?: matriculas::where('aluno_id', $aluno->id)
                ->whereNotNull('foto')
                ->where('foto', '!=', '')
                ->orderByDesc('created_at')
                ->value('foto');

        return [
            'aluno' => [
                'id' => $aluno->id,
                'nome' => $aluno->perfilAluno->name ?? 'Aluno sem nome',
                'genero' => $aluno->genero,
                'data_nascimento' => $aluno->data_nascimento,
                'identidade' => $aluno->itentidade,
                'data_emissao' => $aluno->data_emissao,
                'nome_pai' => $aluno->nome_pai,
                'nome_mae' => $aluno->nome_mae,
                'foto_url' => $foto ? asset('assetes/arquivos/' . $foto) : null,
                'encarregado' => [
                    'nome' => $aluno->encarregado->perfilEncarregado->name ?? 'Não informado',
                    'telefone' => $aluno->encarregado->telefone ?? 'Não informado',
                    'parentesco' => $aluno->encarregado->parentesco ?? 'Não informado',
                ],
            ],
            'matricula' => [
                'id' => $matricula->id,
                'classe' => $turma->classe->nome ?? '',
                'turma' => $turma->designacao,
                'turno' => $turma->turno,
                'ano_lectivo' => $turma->lectivo->designacao ?? '',
                'estado' => $matricula->estado,
                'codigo' => $matricula->cogigo_matricula,
            ],
            'trimestres' => $trimestres,
            'faltas' => array_map(
                fn ($trimestre) => (int) ($faltasPorTrimestre->get($trimestre, 0)),
                $trimestres
            ),
            'disciplinas' => $linhas,
            'media_geral' => $mediasGerais->isNotEmpty() ? $mediasGerais->avg() : null,
        ];
    }

    private function mediaTrimestral($notas): ?float
    {
        $continuas = $notas
            ->where('tipo', 'Continuas')
            ->whereNotNull('nota')
            ->pluck('nota')
            ->map(fn ($nota) => (float) $nota);
        $pp = $notas->first(fn ($nota) => $nota->tipo === 'Prova trimestrais' && $nota->subtipo === 'PP');
        $pt = $notas->first(fn ($nota) => $nota->tipo === 'Prova trimestrais' && $nota->subtipo === 'PT');

        $mac = $continuas->isNotEmpty() ? $continuas->avg() : null;
        $npt = $pp && $pt ? ((float) $pp->nota + (float) $pt->nota) / 2 : null;

        if ($mac === null || $npt === null) {
            return null;
        }

        return ($mac + $npt) / 2;
    }

    private function situacaoPorNota(?float $nota): string
    {
        if ($nota === null || $nota < 8) {
            return 'N/Apto';
        }

        return $nota < 10 ? 'Recurso' : 'Apto';
    }
}
