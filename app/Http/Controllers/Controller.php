<?php

namespace App\Http\Controllers;

use App\Models\ano_lectivos;
use App\Models\atribuicoes;
use App\Models\comissao_membros;
use App\Models\comissoes;
use App\Models\funcionarios;
use App\Models\matriculas;
use App\Models\turmas;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function dashboard(){

        if(Auth::user()->isEncarregado || Auth::user()->isAluno)
               return redirect()->route('Consulta.index');

        $hoje = now()->toDateString();
        $anoLectivo = ano_lectivos::whereDate('data_inicio', '<=', $hoje)
            ->whereDate('data_fim', '>=', $hoje)
            ->orderByDesc('data_inicio')
            ->first() ?? ano_lectivos::orderByDesc('data_inicio')->first();

        $turmasQuery = turmas::with('classe');
        if ($anoLectivo) {
            $turmasQuery->where('lectivo_id', $anoLectivo->id);
        }
        $turmas = $turmasQuery->get();
        $turmaIds = $turmas->modelKeys();
        $classes = $turmas->pluck('classe')->filter()->unique('id')->sortBy('nome')->values();

        $totalAlunos = matriculas::whereIn('turma_id', $turmaIds)
            ->where('estado', 'Retido')
            ->distinct('aluno_id')
            ->count('aluno_id');
        $totalTurmas = $turmas->count();
        $totalFuncionarios = funcionarios::count();
        $totalDisciplinas = atribuicoes::when($anoLectivo, function ($query) use ($anoLectivo) {
            $query->where('lectivo_id', $anoLectivo->id);
        })->whereNotNull('disciplina_id')->distinct('disciplina_id')->count('disciplina_id');
        $totalComissoes = comissoes::count();
        $totalMembros = comissao_membros::count();

        $resultadosFinais = DB::table('pauta_itens')
            ->join('pautas', 'pautas.id', '=', 'pauta_itens.pauta_id')
            ->join('matriculas', 'matriculas.id', '=', 'pauta_itens.matricula_id')
            ->join('turmas', 'turmas.id', '=', 'matriculas.turma_id')
            ->where('pautas.tipo', 'Final')
            ->where('pautas.estado', 'Homologado')
            ->where('matriculas.estado', 'Retido')
            ->when($anoLectivo, function ($query) use ($anoLectivo) {
                $query->where('turmas.lectivo_id', $anoLectivo->id);
            })
            ->select([
                'pauta_itens.matricula_id',
                'pauta_itens.situcao as situacao',
                'pauta_itens.mf',
                'turmas.classe_id',
            ])
            ->get();

        $totalResultados = $resultadosFinais->count();
        $totalAptos = $resultadosFinais->where('situacao', 'Apto')->count();
        $taxaAprovacao = $totalResultados ? ($totalAptos / $totalResultados) * 100 : null;
        $mediaGeral = $totalResultados ? $resultadosFinais->avg('mf') : null;

        $aproveitamentoPorClasse = $classes->map(function ($classe) use ($resultadosFinais) {
            $resultadosClasse = $resultadosFinais->where('classe_id', $classe->id);
            $total = $resultadosClasse->count();
            $aptos = $resultadosClasse->where('situacao', 'Apto')->count();

            return [
                'nome' => $classe->nome,
                'total' => $total,
                'taxa' => $total ? ($aptos / $total) * 100 : null,
                'media' => $total ? $resultadosClasse->avg('mf') : null,
            ];
        });

        $situacaoAlunos = [
            'Aptos' => 0,
            'Recurso' => 0,
            'Não aptos' => 0,
            'Transferidos' => matriculas::whereIn('turma_id', $turmaIds)
                ->where('estado', 'Transferido')
                ->distinct('aluno_id')
                ->count('aluno_id'),
        ];

        foreach ($resultadosFinais->groupBy('matricula_id') as $resultadosAluno) {
            if ($resultadosAluno->contains('situacao', 'Recurso')) {
                $situacaoAlunos['Recurso']++;
            } elseif ($resultadosAluno->every(fn ($resultado) => $resultado->situacao === 'Apto')) {
                $situacaoAlunos['Aptos']++;
            } else {
                $situacaoAlunos['Não aptos']++;
            }
        }

        $totalSituacoes = array_sum($situacaoAlunos);

        return view('dashboard', compact(
            'anoLectivo',
            'totalAlunos',
            'totalTurmas',
            'classes',
            'totalFuncionarios',
            'totalDisciplinas',
            'totalComissoes',
            'totalMembros',
            'totalResultados',
            'taxaAprovacao',
            'mediaGeral',
            'aproveitamentoPorClasse',
            'situacaoAlunos',
            'totalSituacoes'
        ));
    }
}
