<?php

namespace App\Http\Controllers;

use App\Models\alunos;
use App\Models\atribuicoes;
use App\Models\avaliacoes;
use App\Models\comissao_membros;
use App\Models\comissoes;
use App\Models\encarregados;
use App\Models\funcionarios;
use App\Models\matriculas;
use App\Models\pauta_itens;
use App\Models\pauta_revisoes;
use App\Models\pautas;
use App\Models\turmas;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class pautaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $isPedagogico = $user->isPedagogico || $user->isSecretaria;
        $alunoIdsPermitidos = null;
        $turmasQuery = turmas::with(['classe', 'lectivo']);

        if (!$isPedagogico) {
            if ($user->isCordenador) {
                $turmasQuery->whereHas('cordenador', function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                });
            } elseif ($user->isEncarregado) {
                $encarregadoId = encarregados::where('user_id', $user->id)->value('id');
                $alunoIdsPermitidos = $encarregadoId
                    ? alunos::where('encarregado_id', $encarregadoId)->pluck('id')
                    : collect();

                $turmasQuery->whereHas('matriculas', function ($query) use ($encarregadoId) {
                    $query->where('estado', 'Retido')
                        ->whereHas('aluno', function ($alunoQuery) use ($encarregadoId) {
                            $alunoQuery->where('encarregado_id', $encarregadoId ?: 0);
                        });
                });
            } elseif ($user->isAluno) {
                $alunoIdsPermitidos = alunos::where('user_id', $user->id)->pluck('id');
                $turmasQuery->whereHas('matriculas', function ($query) use ($user) {
                    $query->where('estado', 'Retido')
                        ->whereHas('aluno', function ($alunoQuery) use ($user) {
                            $alunoQuery->where('user_id', $user->id);
                        });
                });
            } else {
                abort(403);
            }
        }

        $turmas = $turmasQuery->orderBy('classe_id')->orderBy('designacao')->get();
        $baseFilters = $request->validate([
            'turma_id' => ['nullable', 'integer', Rule::in($turmas->modelKeys())],
        ]);
        $turmaSelecionada = isset($baseFilters['turma_id'])
            ? $turmas->firstWhere('id', (int) $baseFilters['turma_id'])
            : null;

        $turmasParaDisciplinas = $turmaSelecionada ? collect([$turmaSelecionada]) : $turmas;
        $disciplinas = collect();

        if ($turmasParaDisciplinas->isNotEmpty()) {
            $paresClasseLectivo = $turmasParaDisciplinas
                ->map(fn ($turma) => ['classe_id' => $turma->classe_id, 'lectivo_id' => $turma->lectivo_id])
                ->unique(fn ($par) => $par['classe_id'].'-'.$par['lectivo_id']);

            $atribuicoes = atribuicoes::with('disciplina')
                ->where(function ($query) use ($paresClasseLectivo) {
                    foreach ($paresClasseLectivo as $par) {
                        $query->orWhere(function ($subQuery) use ($par) {
                            $subQuery->where('classe_id', $par['classe_id'])
                                ->where('lectivo_id', $par['lectivo_id']);
                        });
                    }
                })
                ->whereNotNull('disciplina_id')
                ->get();

            $disciplinas = $atribuicoes->pluck('disciplina')->filter()->unique('id')->values();
        }

        $filters = $request->validate([
            'disciplina_id' => ['nullable', 'integer', Rule::in($disciplinas->pluck('id')->all())],
            'trimestre' => ['nullable', 'in:1º trimestre,2º trimestre,3º trimestre'],
            'tipo' => ['nullable', 'in:todas,continuas,provas'],
        ]);
        $tipoSelecionado = $filters['tipo'] ?? 'todas';
        $matriculas = collect();
        $avaliacoesPorMatricula = collect();
        $provasSemIdentificacao = 0;

        if ($turmaSelecionada && isset($filters['disciplina_id'], $filters['trimestre'])) {
            $matriculasQuery = matriculas::with('aluno.perfilAluno')
                ->where('turma_id', $turmaSelecionada->id)
                ->where('estado', 'Retido');

            if ($alunoIdsPermitidos !== null) {
                $matriculasQuery->whereIn('aluno_id', $alunoIdsPermitidos);
            }

            $matriculas = $matriculasQuery->orderBy('id')->get();
            $avaliacoes = avaliacoes::whereIn('matricula_id', $matriculas->pluck('id'))
                ->where('disciplina_id', $filters['disciplina_id'])
                ->where('trimestre', $filters['trimestre'])
                ->when($tipoSelecionado === 'continuas', fn ($query) => $query->where('tipo', 'Continuas'))
                ->when($tipoSelecionado === 'provas', fn ($query) => $query->where('tipo', 'Prova trimestrais'))
                ->orderBy('numero')
                ->orderBy('id')
                ->get();

            $avaliacoesPorMatricula = $avaliacoes->groupBy('matricula_id')->map(function ($notas) use (&$provasSemIdentificacao) {
                $continuas = $notas->where('tipo', 'Continuas')->values();
                $continuasComNumero = $continuas
                    ->whereNotNull('numero')
                    ->groupBy('numero')
                    ->map(fn ($notasNumeradas) => $notasNumeradas->first());
                $continuasSemNumero = $continuas->whereNull('numero')->values();
                $continuasPorNumero = [];

                for ($numero = 1; $numero <= 5; $numero++) {
                    $continua = $continuasComNumero->get($numero);
                    if (!$continua && $continuasSemNumero->isNotEmpty()) {
                        $continua = $continuasSemNumero->shift();
                    }
                    $continuasPorNumero[$numero] = $continua;
                }

                $notasContinuasValidas = collect($continuasPorNumero)
                    ->filter()
                    ->map(fn ($nota) => (float) $nota->nota);
                $pp = $notas->first(fn ($nota) => $nota->tipo === 'Prova trimestrais' && $nota->subtipo === 'PP');
                $pt = $notas->first(fn ($nota) => $nota->tipo === 'Prova trimestrais' && $nota->subtipo === 'PT');
                $mac = $notasContinuasValidas->isNotEmpty()
                    ? $notasContinuasValidas->avg()
                    : null;
                $npt = $pp && $pt ? ((float) $pp->nota + (float) $pt->nota) / 2 : null;

                $provasSemIdentificacao += $notas
                    ->where('tipo', 'Prova trimestrais')
                    ->whereNull('subtipo')
                    ->count();

                return [
                    'continuas' => $continuasPorNumero,
                    'pp' => $pp,
                    'pt' => $pt,
                    'mac' => $mac,
                    'npt' => $npt,
                    'mt' => $mac !== null && $npt !== null ? ($mac + $npt) / 2 : null,
                ];
            });
        }

        return view('consultas.pautas', compact(
            'turmas',
            'disciplinas',
            'turmaSelecionada',
            'baseFilters',
            'filters',
            'tipoSelecionado',
            'matriculas',
            'avaliacoesPorMatricula',
            'provasSemIdentificacao'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->garantirAcessoPedagogico();

        $turmas = turmas::with(['classe', 'lectivo'])
            ->orderBy('classe_id')
            ->orderBy('designacao')
            ->get();
        $comissoes = comissoes::orderBy('designacao')->get();

        $baseFilters = request()->validate([
            'turma_id' => ['nullable', 'integer', Rule::in($turmas->modelKeys())],
            'tipo' => ['nullable', 'in:Mini Pauta,Final'],
            'trimestre' => ['nullable', 'in:1º trimestre,2º trimestre,3º trimestre'],
        ]);

        $turmaSelecionada = isset($baseFilters['turma_id'])
            ? $turmas->firstWhere('id', (int) $baseFilters['turma_id'])
            : null;
        $tipoSelecionado = $baseFilters['tipo'] ?? 'Mini Pauta';
        $trimestreSelecionado = $baseFilters['trimestre'] ?? null;

        $disciplinas = $turmaSelecionada
            ? $this->disciplinasDaTurma($turmaSelecionada)
            : collect();

        $filters = request()->validate([
            'disciplina_id' => [
                'nullable',
                'integer',
                Rule::in($disciplinas->pluck('id')->all()),
            ],
        ]);
        $disciplinaSelecionada = isset($filters['disciplina_id'])
            ? $disciplinas->firstWhere('id', (int) $filters['disciplina_id'])
            : null;

        $matriculas = collect();
        $dadosMiniPauta = collect();
        $dadosPautaFinal = collect();
        $pautaExistente = null;

        if ($turmaSelecionada && $trimestreSelecionado) {
            if ($tipoSelecionado === 'Mini Pauta' && $disciplinaSelecionada) {
                $matriculas = $this->matriculasDaTurma($turmaSelecionada);
                $dadosMiniPauta = $this->dadosMiniPauta(
                    $matriculas,
                    $disciplinaSelecionada->id,
                    $trimestreSelecionado
                );
                $pautaExistente = pautas::where([
                    'turma_id' => $turmaSelecionada->id,
                    'trimestre' => $trimestreSelecionado,
                    'tipo' => 'Mini Pauta',
                    'disciplina_id' => $disciplinaSelecionada->id,
                ])->first();
            } elseif ($tipoSelecionado === 'Final') {
                $matriculas = $this->matriculasDaTurma($turmaSelecionada);
                $dadosPautaFinal = $this->dadosPautaFinal(
                    $matriculas,
                    $disciplinas,
                    $trimestreSelecionado
                );
                $pautaExistente = pautas::where([
                    'turma_id' => $turmaSelecionada->id,
                    'trimestre' => $trimestreSelecionado,
                    'tipo' => 'Final',
                    'disciplina_id' => null,
                ])->first();
            }
        }

        return view('pedagogico.homologacao', compact(
            'turmas',
            'comissoes',
            'disciplinas',
            'baseFilters',
            'filters',
            'turmaSelecionada',
            'tipoSelecionado',
            'trimestreSelecionado',
            'disciplinaSelecionada',
            'matriculas',
            'dadosMiniPauta',
            'dadosPautaFinal',
            'pautaExistente'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->garantirAcessoPedagogico();

        $turmas = turmas::all();
        $comissoes = comissoes::all();
        $validated = $request->validate([
            'turma_id' => ['required', 'integer', Rule::in($turmas->modelKeys())],
            'tipo' => ['required', 'in:Mini Pauta,Final'],
            'trimestre' => ['required', 'in:1º trimestre,2º trimestre,3º trimestre'],
            'disciplina_id' => ['nullable', 'integer'],
            'comissao_id' => ['required', 'integer', Rule::in($comissoes->modelKeys())],
        ]);

        $turma = $turmas->firstWhere('id', (int) $validated['turma_id']);
        $disciplinas = $this->disciplinasDaTurma($turma);
        $disciplinaId = null;

        if ($validated['tipo'] === 'Mini Pauta') {
            if (empty($validated['disciplina_id'])) {
                throw ValidationException::withMessages([
                    'disciplina_id' => 'Seleccione a disciplina para homologar uma mini-pauta.',
                ]);
            }

            $disciplinaId = (int) $validated['disciplina_id'];
            if (!$disciplinas->contains('id', $disciplinaId)) {
                throw ValidationException::withMessages([
                    'disciplina_id' => 'A disciplina seleccionada não pertence à turma.',
                ]);
            }
        }

        $matriculas = $this->matriculasDaTurma($turma);
        if ($matriculas->isEmpty()) {
            throw ValidationException::withMessages([
                'turma_id' => 'Não há alunos matriculados nesta turma.',
            ]);
        }

        $dadosMiniPauta = collect();
        $dadosPautaFinal = collect();

        if ($validated['tipo'] === 'Mini Pauta') {
            $dadosMiniPauta = $this->dadosMiniPauta(
                $matriculas,
                $disciplinaId,
                $validated['trimestre']
            );
        } else {
            $dadosPautaFinal = $this->dadosPautaFinal(
                $matriculas,
                $disciplinas,
                $validated['trimestre']
            );
        }

        $pautaId = DB::transaction(function () use (
            $validated,
            $turma,
            $disciplinaId,
            $matriculas,
            $dadosMiniPauta,
            $dadosPautaFinal
        ) {
            $pauta = pautas::updateOrCreate(
                [
                    'turma_id' => $turma->id,
                    'trimestre' => $validated['trimestre'],
                    'tipo' => $validated['tipo'],
                    'disciplina_id' => $disciplinaId,
                ],
                [
                    'estado' => 'Homologado',
                    'data_homologado' => now()->toDateString(),
                    'comissao_id' => $validated['comissao_id'],
                ]
            );

            pauta_itens::where('pauta_id', $pauta->id)->delete();

            foreach ($matriculas as $matricula) {
                $dados = $validated['tipo'] === 'Mini Pauta'
                    ? $dadosMiniPauta->get($matricula->id)
                    : $dadosPautaFinal->get($matricula->id);

                pauta_itens::create([
                    'situcao' => $dados['situacao'] ?? 'N/Apto',
                    'mc' => $dados['mc'] ?? 0,
                    'mt' => $dados['mt'] ?? 0,
                    'mf' => $dados['mf'] ?? 0,
                    'npt' => $dados['npt'] ?? 0,
                    'pauta_id' => $pauta->id,
                    'matricula_id' => $matricula->id,
                ]);
            }

            return $pauta->id;
        });

        AuditLogger::registrar(
            'Homologação de pauta',
            'Pauta',
            $pautaId,
            'Turma '.$turma->designacao.' · '.$validated['trimestre'].' · '.$validated['tipo'],
            route('Pauta.create', [
                'turma_id' => $turma->id,
                'tipo' => $validated['tipo'],
                'trimestre' => $validated['trimestre'],
                'disciplina_id' => $disciplinaId,
            ])
        );

        alert()->success('Pauta homologada com sucesso.');

        return redirect()->route('Pauta.create', [
            'turma_id' => $validated['turma_id'],
            'tipo' => $validated['tipo'],
            'trimestre' => $validated['trimestre'],
            'disciplina_id' => $disciplinaId,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function revisao(Request $request)
    {
        $funcionarioAtual = funcionarios::where('user_id', Auth::id())->first();
        abort_unless($funcionarioAtual, 403);

        $comissaoIds = comissoes::where('cordenador_id', $funcionarioAtual->id)
            ->pluck('id')
            ->merge(
                comissao_membros::where('funcionario_id', $funcionarioAtual->id)
                    ->pluck('comissao_id')
            )
            ->unique()
            ->values();

        $pautas = pautas::with([
            'turma.classe',
            'turma.lectivo',
            'disciplina',
            'comissao.cordenador.funcionario',
            'comissao.membros',
            'revisoes',
            'itens.matricula.aluno.perfilAluno',
        ])
            ->where('estado', 'Homologado')
            ->whereIn('comissao_id', $comissaoIds)
            ->orderByDesc('data_homologado')
            ->orderByDesc('id')
            ->get();

        $pautaId = $request->integer('pauta_id');
        $pautaSelecionada = $pautaId
            ? $pautas->firstWhere('id', $pautaId)
            : $pautas->first();
        abort_if($pautaId && !$pautaSelecionada, 404);

        $estadoRevisao = null;
        $aprovacoesMembros = 0;
        $totalMembros = 0;
        $aprovacaoCoordenador = false;
        $decisaoAtual = null;

        if ($pautaSelecionada) {
            $estadoRevisao = $this->estadoRevisaoDaPauta($pautaSelecionada);
            $membrosIds = $pautaSelecionada->comissao->membros
                ->pluck('funcionario_id')
                ->unique();
            $totalMembros = $membrosIds->count();
            $aprovacoesMembros = $pautaSelecionada->revisoes
                ->whereIn('funcionario_id', $membrosIds)
                ->where('decisao', 'Aprovado')
                ->pluck('funcionario_id')
                ->unique()
                ->count();
            $aprovacaoCoordenador = $pautaSelecionada->revisoes
                ->where('funcionario_id', $pautaSelecionada->comissao->cordenador_id)
                ->where('decisao', 'Aprovado')
                ->isNotEmpty();
            $decisaoAtual = $pautaSelecionada->revisoes
                ->firstWhere('funcionario_id', $funcionarioAtual->id)
                ?->decisao;
        }

        return view('pedagogico.revisao', compact(
            'pautas',
            'pautaSelecionada',
            'funcionarioAtual',
            'estadoRevisao',
            'aprovacoesMembros',
            'totalMembros',
            'aprovacaoCoordenador',
            'decisaoAtual'
        ));
    }

    public function revisar(Request $request, pautas $pauta)
    {
        $dados = $request->validate([
            'decisao' => ['required', 'in:Aprovado,Invalidado'],
        ]);
        $funcionarioAtual = funcionarios::where('user_id', Auth::id())->first();
        abort_unless($funcionarioAtual, 403);

        $comissao = comissoes::with('membros')
            ->whereKey($pauta->comissao_id)
            ->first();
        abort_unless($comissao && $pauta->estado === 'Homologado', 404);

        $eMembro = $comissao->membros
            ->contains('funcionario_id', $funcionarioAtual->id);
        $eCoordenador = $comissao->cordenador_id === $funcionarioAtual->id;
        abort_unless($eMembro || $eCoordenador, 403);

        pauta_revisoes::updateOrCreate(
            [
                'pauta_id' => $pauta->id,
                'funcionario_id' => $funcionarioAtual->id,
            ],
            ['decisao' => $dados['decisao']]
        );

        alert()->success('A decisão de revisão foi registada com sucesso.');

        return redirect()->route('pauta.revisao', ['pauta_id' => $pauta->id]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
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

    private function garantirAcessoPedagogico(): void
    {
        $user = Auth::user();

        if (!$user || (!$user->isPedagogico && !$user->isSecretaria)) {
            abort(403);
        }
    }

    private function estadoRevisaoDaPauta(pautas $pauta): string
    {
        if ($pauta->revisoes->contains('decisao', 'Invalidado')) {
            return 'Invalidado';
        }

        $membrosIds = $pauta->comissao->membros
            ->pluck('funcionario_id')
            ->unique();
        $membrosAprovados = $pauta->revisoes
            ->whereIn('funcionario_id', $membrosIds)
            ->where('decisao', 'Aprovado')
            ->pluck('funcionario_id')
            ->unique();
        $coordenadorAprovou = $pauta->revisoes
            ->where('funcionario_id', $pauta->comissao->cordenador_id)
            ->where('decisao', 'Aprovado')
            ->isNotEmpty();

        if ($membrosAprovados->count() === $membrosIds->count() && $coordenadorAprovou) {
            return 'Aprovado';
        }

        return $pauta->revisoes->isNotEmpty() ? 'Em análise' : 'Pendente';
    }

    private function disciplinasDaTurma(turmas $turma)
    {
        return atribuicoes::with('disciplina')
            ->where('classe_id', $turma->classe_id)
            ->where('lectivo_id', $turma->lectivo_id)
            ->whereNotNull('disciplina_id')
            ->get()
            ->pluck('disciplina')
            ->filter()
            ->unique('id')
            ->sortBy('nome')
            ->values();
    }

    private function matriculasDaTurma(turmas $turma)
    {
        return matriculas::with('aluno.perfilAluno')
            ->where('turma_id', $turma->id)
            ->where('estado', 'Retido')
            ->orderBy('id')
            ->get();
    }

    private function dadosMiniPauta($matriculas, int $disciplinaId, string $trimestre)
    {
        $avaliacoes = avaliacoes::whereIn('matricula_id', $matriculas->pluck('id'))
            ->where('disciplina_id', $disciplinaId)
            ->where('trimestre', $trimestre)
            ->orderBy('numero')
            ->orderBy('id')
            ->get();

        return $this->dadosPorMatricula($matriculas, $avaliacoes);
    }

    private function dadosPautaFinal($matriculas, $disciplinas, string $trimestre)
    {
        $avaliacoes = avaliacoes::whereIn('matricula_id', $matriculas->pluck('id'))
            ->whereIn('disciplina_id', $disciplinas->pluck('id'))
            ->where('trimestre', $trimestre)
            ->orderBy('numero')
            ->orderBy('id')
            ->get();

        $avaliacoesPorDisciplina = $avaliacoes->groupBy('disciplina_id');

        return $matriculas->mapWithKeys(function ($matricula) use ($disciplinas, $avaliacoesPorDisciplina) {
            $dadosDisciplinas = collect();
            $mediasContinuas = collect();
            $notasProva = collect();
            $mediasTrimestrais = collect();

            foreach ($disciplinas as $disciplina) {
                $notas = $avaliacoesPorDisciplina
                    ->get($disciplina->id, collect())
                    ->where('matricula_id', $matricula->id);
                $dados = $this->calcularDadosNotas($notas);
                $dadosDisciplinas->put($disciplina->id, $dados);

                if ($dados['mc'] !== null) {
                    $mediasContinuas->push($dados['mc']);
                }
                if ($dados['npt'] !== null) {
                    $notasProva->push($dados['npt']);
                }
                if ($dados['mt'] !== null) {
                    $mediasTrimestrais->push($dados['mt']);
                }
            }

            $situacoes = $dadosDisciplinas->pluck('situacao')->filter();
            $situacao = 'N/Apto';

            if ($situacoes->isNotEmpty() && !$situacoes->contains('N/Apto')) {
                $situacao = $situacoes->contains('Recurso') ? 'Recurso' : 'Apto';
            }

            return [$matricula->id => [
                'disciplinas' => $dadosDisciplinas,
                'mc' => $mediasContinuas->isNotEmpty() ? $mediasContinuas->avg() : null,
                'npt' => $notasProva->isNotEmpty() ? $notasProva->avg() : null,
                'mt' => $mediasTrimestrais->isNotEmpty() ? $mediasTrimestrais->avg() : null,
                'mf' => $mediasTrimestrais->isNotEmpty() ? $mediasTrimestrais->avg() : null,
                'situacao' => $situacao,
            ]];
        });
    }

    private function dadosPorMatricula($matriculas, $avaliacoes)
    {
        $avaliacoesPorMatricula = $avaliacoes->groupBy('matricula_id');

        return $matriculas->mapWithKeys(function ($matricula) use ($avaliacoesPorMatricula) {
            $dados = $this->calcularDadosNotas(
                $avaliacoesPorMatricula->get($matricula->id, collect())
            );

            return [$matricula->id => $dados];
        });
    }

    private function calcularDadosNotas($notas)
    {
        $continuas = $notas->where('tipo', 'Continuas')->values();
        $continuasComNumero = $continuas
            ->whereNotNull('numero')
            ->groupBy('numero')
            ->map(fn ($notasNumeradas) => $notasNumeradas->first());
        $continuasSemNumero = $continuas->whereNull('numero')->values();
        $continuasPorNumero = [];

        for ($numero = 1; $numero <= 5; $numero++) {
            $continua = $continuasComNumero->get($numero);
            if (!$continua && $continuasSemNumero->isNotEmpty()) {
                $continua = $continuasSemNumero->shift();
            }
            $continuasPorNumero[$numero] = $continua;
        }

        $notasContinuas = collect($continuasPorNumero)
            ->filter()
            ->map(fn ($nota) => (float) $nota->nota);
        $pp = $notas->first(fn ($nota) => $nota->tipo === 'Prova trimestrais' && $nota->subtipo === 'PP');
        $pt = $notas->first(fn ($nota) => $nota->tipo === 'Prova trimestrais' && $nota->subtipo === 'PT');
        $mc = $notasContinuas->isNotEmpty() ? $notasContinuas->avg() : null;
        $npt = $pp && $pt ? ((float) $pp->nota + (float) $pt->nota) / 2 : null;
        $mt = $mc !== null && $npt !== null ? ($mc + $npt) / 2 : null;

        return [
            'continuas' => $continuasPorNumero,
            'pp' => $pp,
            'pt' => $pt,
            'mc' => $mc,
            'npt' => $npt,
            'mt' => $mt,
            'mf' => $mt,
            'situacao' => $this->situacaoPorNota($mt),
        ];
    }

    private function situacaoPorNota(?float $nota): string
    {
        if ($nota === null || $nota < 8) {
            return 'N/Apto';
        }

        return $nota < 10 ? 'Recurso' : 'Apto';
    }
}
