<?php

namespace App\Http\Controllers;

use App\Models\alunos;
use App\Models\atribuicoes;
use App\Models\avaliacoes;
use App\Models\encarregados;
use App\Models\matriculas;
use App\Models\turmas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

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
        //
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
        //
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
}
