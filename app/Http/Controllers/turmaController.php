<?php

namespace App\Http\Controllers;

use App\Models\ano_lectivos;
use App\Models\assiduidades;
use App\Models\avaliacoes;
use App\Models\atribuicoes;
use App\Models\classes;
use App\Models\discplinas;
use App\Models\funcionarios;
use App\Models\matriculas;
use App\Models\turmas;
use BaconQrCode\Renderer\RendererStyle\Fill;
use Carbon\CarbonImmutable;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\AuditLogger;

class turmaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ClientRequest $request=null)
    {
        //

        $request=$request?:request();

        $query=turmas::query();

           if(filled($request->turno)){
               $query->where('turno',$request->turno);
           }if(filled($request->lectivo)){
            $query->where('lectivo_id',$request->lectivo);
           }
           if(filled($request->classe)){
            $query->where('classe_id',$request->classe);
           }

           if (Auth::user()->isProfessor && !Auth::user()->isPedagogico && !Auth::user()->isSecretaria) {
               $funcionarioId = funcionarios::where('user_id', Auth::id())->value('id');
                  $atribuicoes = $funcionarioId
                      ? atribuicoes::where('professor_id', $funcionarioId)->get(['classe_id', 'lectivo_id'])
                      : collect();

               $query->where(function ($turmaQuery) use ($atribuicoes) {
                   if ($atribuicoes->isEmpty()) {
                       $turmaQuery->whereRaw('0 = 1');
                       return;
                   }

                   foreach ($atribuicoes as $atribuicao) {
                       $turmaQuery->orWhere(function ($par) use ($atribuicao) {
                           $par->where('classe_id', $atribuicao->classe_id)
                               ->where('lectivo_id', $atribuicao->lectivo_id);
                       });
                   }
               });
           }

        $turmas = $query->orderby('created_at', 'desc')->get();

        $classes = classes::orderby('created_at', 'desc')->get();
        $lectivos = ano_lectivos::orderby('created_at', 'desc')->get();

        $funcionarios = funcionarios::orderby('created_at', 'desc')->get();

        return view('pedagogico.turmas', compact('turmas', 'classes', 'lectivos', 'funcionarios'));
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
        $dados = $request->validate([
            'designacao' => ['required', 'string', 'min:1', 'max:2'],
            'turno' => ['required', 'in:Manhã,Tarde,Noite'],
            'qtd_aluno' => ['required', 'integer', 'max:45'],
            'n_sala' => ['nullable'],
            'cordenador_id' => ['required', 'integer', 'exists:funcionarios,id'],
            'classe_id' => ['required', 'integer', 'exists:classes,id'],
            'lectivo_id' => ['required', 'integer', 'exists:ano_lectivos,id']
        ]);

        if (Auth::user()->isPedagogico || Auth::user()->isSecretaria) {
            if (!turmas::where('turno', $dados['turno'])->where('designacao', $dados['designacao'])->where('lectivo_id', $dados['lectivo_id'])->first()) {
                turmas::create($dados);
                alert('Registando Turma...', 'Turma ' . $dados['designacao'] . ' Registada.', 'success');
            } else {
                alert('Duplicidade de dados.', 'Já existe uma turma com estas caracteristicas ' . $dados['designacao'], 'info');
            }
        } else {
            alert('Validando Utilizador.', 'Acesso negado, consultar administrador.');
        }
        return redirect()->route('Turma.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        //
        if (!Auth::user()->isProfessor && !Auth::user()->isSecretaria && !Auth::user()->isPedagogico) {
            abort(403);
        }

        $turma = turmas::with([
                'classe',
                'lectivo',
                'cordenador.funcionario',
                'matriculas.aluno.perfilAluno',
                'matriculas.assiduidades',
                'matriculas.avaliacoes',
            ])
                ->findOrFail($id);

        if (Auth::user()->isProfessor && !Auth::user()->isSecretaria && !Auth::user()->isPedagogico
            && !$this->professorPodeAcessarTurma($turma)) {
            abort(403);
        }

        $disciplinasQuery = atribuicoes::with('disciplina')
            ->where('classe_id', $turma->classe_id)
            ->where('lectivo_id', $turma->lectivo_id)
            ->whereNotNull('disciplina_id');

        if (Auth::user()->isProfessor && !Auth::user()->isSecretaria && !Auth::user()->isPedagogico) {
            $disciplinasQuery->where('professor_id', $this->professorId($turma));
        }

        $disciplinas = $disciplinasQuery
            ->get()
            ->pluck('disciplina')
            ->filter()
            ->unique('id')
            ->values();

        $disciplinaSelecionadaId = (int) $request->query('disciplina_id');
        if (!$disciplinas->contains('id', $disciplinaSelecionadaId)) {
            $disciplinaSelecionadaId = $disciplinas->first()->id ?? null;
        }

        $month = $request->validate([
            'mes' => ['nullable', 'date_format:Y-m'],
        ])['mes'] ?? now()->format('Y-m');
        $attendanceDates = $this->weekdayDatesForMonth($month);

        return view('pedagogico.turma_ficha', compact('turma', 'disciplinas', 'disciplinaSelecionadaId', 'month', 'attendanceDates'));
    }

    public function presencaStore(Request $request, $turma)
    {
        if (!Auth::user()->isProfessor && !Auth::user()->isSecretaria && !Auth::user()->isPedagogico) {
            alert('Validando Utilizador.', 'Acesso negado, consultar administrador.');
            return redirect()->back();
        }

        $dados = $request->validate([
            'matricula_id' => ['required', 'integer'],
            'tipo' => ['required', 'in:P,F'],
            'trimestre' => ['required', 'in:1º trimestre,2º trimestre,3º trimestre'],
        ]);

        $turma = turmas::findOrFail($turma);
        if (Auth::user()->isProfessor && !Auth::user()->isSecretaria && !Auth::user()->isPedagogico
            && !$this->professorPodeAcessarTurma($turma)) {
            abort(403);
        }
        $matricula = matriculas::where('turma_id', $turma->id)
            ->where('estado', 'Retido')
            ->findOrFail($dados['matricula_id']);

        $presenca = assiduidades::create([
            'tipo' => $dados['tipo'],
            'estado' => 1,
            'trimestre' => $dados['trimestre'],
            'matricula_id' => $matricula->id,
            'professor_id' => $this->professorId($turma),
        ]);

        AuditLogger::registrar(
            'Registo de presença',
            'Presença',
            $presenca->id,
            'Turma '.$turma->designacao.' · Matrícula #'.$matricula->id,
            route('Turma.show', $turma->id)
        );

        alert('Registando Presença...', 'A marcação foi registada com sucesso.', 'success');
        return redirect()->route('Turma.show', $turma->id);
    }

    public function mapaPresencasStore(Request $request, $turma)
    {
        if (!Auth::user()->isProfessor && !Auth::user()->isSecretaria && !Auth::user()->isPedagogico) {
            alert('Validando Utilizador.', 'Acesso negado, consultar administrador.');
            return redirect()->back();
        }

        $dados = $request->validate([
            'mes' => ['required', 'date_format:Y-m'],
            'presencas' => ['required', 'array'],
            'presencas.*' => ['array'],
            'presencas.*.*' => ['nullable', 'in:P,F'],
        ]);

        $turma = turmas::findOrFail($turma);
        if (Auth::user()->isProfessor && !Auth::user()->isSecretaria && !Auth::user()->isPedagogico
            && !$this->professorPodeAcessarTurma($turma)) {
            abort(403);
        }
        $attendanceDates = $this->weekdayDatesForMonth($dados['mes']);
        $validDates = array_keys($attendanceDates);
        $matriculaIds = array_keys($dados['presencas']);
        $validMatriculaIds = matriculas::where('turma_id', $turma->id)
            ->where('estado', 'Retido')
            ->whereIn('id', $matriculaIds)
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->all();

        foreach ($dados['presencas'] as $matriculaId => $marcacoes) {
            if (!in_array((string) $matriculaId, $validMatriculaIds, true)) {
                return back()->withErrors(['presencas' => 'A lista contém um aluno que não pertence a esta turma.']);
            }

            foreach (array_keys($marcacoes) as $data) {
                if (!in_array($data, $validDates, true)) {
                    return back()->withErrors(['presencas' => 'Só é permitido marcar presenças em dias úteis do mês seleccionado.']);
                }
            }
        }

        $professorId = $this->professorId($turma);

        DB::transaction(function () use ($dados, $turma, $professorId) {
            foreach ($dados['presencas'] as $matriculaId => $marcacoes) {
                foreach ($marcacoes as $data => $tipo) {
                    $criterios = [
                        'matricula_id' => $matriculaId,
                        'data' => $data,
                    ];

                    if ($tipo === null || $tipo === '') {
                        assiduidades::where($criterios)->delete();
                        continue;
                    }

                    assiduidades::updateOrCreate($criterios, [
                        'tipo' => $tipo,
                        'estado' => 1,
                        'trimestre' => null,
                        'professor_id' => $professorId,
                    ]);
                }
            }
        });

        AuditLogger::registrar(
            'Registo de mapa de presenças',
            'Mapa de presenças',
            $turma->id,
            'Turma '.$turma->designacao.' · Mês '.$dados['mes'],
            route('Turma.show', ['Turma' => $turma->id, 'mes' => $dados['mes']])
        );

        alert('Registando Presenças...', 'O mapa mensal foi guardado com sucesso.', 'success');

        return redirect()->to(route('Turma.show', $turma->id).'?mes='.rawurlencode($dados['mes']).'#marcacao-presencas');
    }

    private function weekdayDatesForMonth(string $month): array
    {
        $firstDay = CarbonImmutable::createFromFormat('!Y-m', $month);
        $dates = [];

        for ($day = 1; $day <= $firstDay->daysInMonth; $day++) {
            $date = $firstDay->day($day);
            if ($date->isWeekday()) {
                $dates[$date->format('Y-m-d')] = $date;
            }
        }

        return $dates;
    }

    public function avaliacaoStore(Request $request, $turma)
    {
        if (!Auth::user()->isProfessor && !Auth::user()->isSecretaria && !Auth::user()->isPedagogico) {
            alert('Validando Utilizador.', 'Acesso negado, consultar administrador.');
            return redirect()->back();
        }

        $dados = $request->validate([
            'matricula_id' => ['required', 'integer'],
            'disciplina_id' => ['required', 'integer', 'exists:discplinas,id'],
            'trimestre' => ['required', 'in:1º trimestre,2º trimestre,3º trimestre'],
            'tipo' => ['required', 'in:Continuas,Prova trimestrais'],
            'nota' => ['required', 'numeric', 'min:0', 'max:20'],
        ]);

        $turma = turmas::findOrFail($turma);
        if (Auth::user()->isProfessor && !Auth::user()->isSecretaria && !Auth::user()->isPedagogico
            && !$this->professorPodeAcessarTurma($turma)) {
            abort(403);
        }
        $matricula = matriculas::where('turma_id', $turma->id)
            ->where('estado', 'Retido')
            ->findOrFail($dados['matricula_id']);

        $disciplinaQuery = atribuicoes::where('classe_id', $turma->classe_id)
            ->where('lectivo_id', $turma->lectivo_id)
            ->where('disciplina_id', $dados['disciplina_id']);

        if (Auth::user()->isProfessor && !Auth::user()->isSecretaria && !Auth::user()->isPedagogico) {
            $disciplinaQuery->where('professor_id', $this->professorId($turma));
        }

        $disciplinaPermitida = $disciplinaQuery->exists();

        if (!$disciplinaPermitida) {
            return back()->withErrors(['disciplina_id' => 'Esta disciplina não pertence à turma.']);
        }

        $avaliacao = avaliacoes::create([
            'trimestre' => $dados['trimestre'],
            'tipo' => $dados['tipo'],
            'nota' => $dados['nota'],
            'matricula_id' => $matricula->id,
            'disciplina_id' => $dados['disciplina_id'],
        ]);

        $disciplina = discplinas::findOrFail($dados['disciplina_id']);
        AuditLogger::registrar(
            'Lançamento de avaliação',
            'Avaliação',
            $avaliacao->id,
            'Turma '.$turma->designacao.' · '.$disciplina->nome,
            route('Turma.show', ['Turma' => $turma->id, 'disciplina_id' => $disciplina->id])
        );

        alert('Registando Avaliação...', 'A avaliação foi registada com sucesso.', 'success');
        return redirect()->route('Turma.show', $turma->id);
    }

    public function mapaAvaliacoesStore(Request $request, $turma)
    {
        if (!Auth::user()->isProfessor && !Auth::user()->isSecretaria && !Auth::user()->isPedagogico) {
            alert('Validando Utilizador.', 'Acesso negado, consultar administrador.');
            return redirect()->back();
        }

        $dados = $request->validate([
            'disciplina_id' => ['required', 'integer', 'exists:discplinas,id'],
            'notas' => ['required', 'array'],
        ]);

        $turma = turmas::findOrFail($turma);
        if (Auth::user()->isProfessor && !Auth::user()->isSecretaria && !Auth::user()->isPedagogico
            && !$this->professorPodeAcessarTurma($turma)) {
            abort(403);
        }

        $disciplinaQuery = atribuicoes::where('classe_id', $turma->classe_id)
            ->where('lectivo_id', $turma->lectivo_id)
            ->where('disciplina_id', $dados['disciplina_id']);

        if (Auth::user()->isProfessor && !Auth::user()->isSecretaria && !Auth::user()->isPedagogico) {
            $disciplinaQuery->where('professor_id', $this->professorId($turma));
        }

        $disciplinaPermitida = $disciplinaQuery->exists();

        if (!$disciplinaPermitida) {
            return back()->withErrors(['disciplina_id' => 'Esta disciplina não pertence à turma.']);
        }

        $trimestres = [
            '1' => '1º trimestre',
            '2' => '2º trimestre',
            '3' => '3º trimestre',
        ];

        foreach ($dados['notas'] as $matriculaId => $linha) {
            $matricula = matriculas::where('turma_id', $turma->id)
                ->where('estado', 'Retido')
                ->find($matriculaId);

            if (!$matricula) {
                continue;
            }

            foreach ($trimestres as $chaveTrimestre => $trimestre) {
                $dadosTrimestre = $linha[$chaveTrimestre] ?? [];

                for ($numero = 1; $numero <= 5; $numero++) {
                    $nota = $dadosTrimestre['c'.$numero] ?? null;
                    $criterios = [
                        'trimestre' => $trimestre,
                        'tipo' => 'Continuas',
                        'subtipo' => 'MAC',
                        'numero' => $numero,
                        'matricula_id' => $matricula->id,
                        'disciplina_id' => $dados['disciplina_id'],
                    ];

                    if ($nota !== null && $nota !== '' && is_numeric($nota) && (float) $nota >= 0 && (float) $nota <= 20) {
                        avaliacoes::updateOrCreate($criterios, ['nota' => (float) $nota]);
                    } elseif ($nota !== null && $nota !== '' && (!is_numeric($nota) || (float) $nota < 0 || (float) $nota > 20)) {
                        return back()->withErrors(['notas' => 'As notas devem estar entre 0 e 20.']);
                    } else {
                        avaliacoes::where($criterios)->delete();
                    }
                }

                foreach (['PP', 'PT'] as $subtipo) {
                    $nota = $dadosTrimestre[$subtipo] ?? null;
                    $criterios = [
                        'trimestre' => $trimestre,
                        'tipo' => 'Prova trimestrais',
                        'subtipo' => $subtipo,
                        'numero' => null,
                        'matricula_id' => $matricula->id,
                        'disciplina_id' => $dados['disciplina_id'],
                    ];

                    if ($nota !== null && $nota !== '' && is_numeric($nota) && (float) $nota >= 0 && (float) $nota <= 20) {
                        avaliacoes::updateOrCreate($criterios, ['nota' => (float) $nota]);
                    } elseif ($nota !== null && $nota !== '' && (!is_numeric($nota) || (float) $nota < 0 || (float) $nota > 20)) {
                        return back()->withErrors(['notas' => 'As notas devem estar entre 0 e 20.']);
                    } else {
                        avaliacoes::where($criterios)->delete();
                    }
                }
            }
        }

        $disciplina = discplinas::findOrFail($dados['disciplina_id']);
        AuditLogger::registrar(
            'Lançamento de mapa de avaliações',
            'Mapa de avaliações',
            $turma->id,
            'Turma '.$turma->designacao.' · '.$disciplina->nome,
            route('Turma.show', ['Turma' => $turma->id, 'disciplina_id' => $disciplina->id])
        );

        alert('Registando Mapa de Avaliações...', 'As notas do mapa foram guardadas com sucesso.', 'success');
        return redirect()->route('Turma.show', [
            'Turma' => $turma->id,
            'disciplina_id' => $dados['disciplina_id'],
        ]);
    }

    private function professorId(turmas $turma)
    {
        $funcionario = funcionarios::where('user_id', Auth::id())->first();

        return $funcionario ? $funcionario->id : $turma->cordenador_id;
    }

    private function professorPodeAcessarTurma(turmas $turma): bool
    {
        $funcionarioId = funcionarios::where('user_id', Auth::id())->value('id');

        return $funcionarioId
            && atribuicoes::where('professor_id', $funcionarioId)
                ->where('classe_id', $turma->classe_id)
                ->where('lectivo_id', $turma->lectivo_id)
                ->exists();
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
    public function update(Request $request,$id)
    {
        //validar dados 
          $dados = $request->validate([
            'designacao' => ['required', 'string', 'min:1', 'max:2'],
            'turno' => ['required', 'in:Manhã,Tarde,Noite'],
            'qtd_aluno' => ['required', 'integer', 'max:45'],
            'n_sala' => ['nullable'],
            'cordenador_id' => ['required', 'integer', 'exists:funcionarios,id'],
            'classe_id' => ['required', 'integer', 'exists:classes,id'],
            'lectivo_id' => ['required', 'integer', 'exists:ano_lectivos,id']
        ]);

        if (Auth::user()->isSecretaria || Auth::user()->isPedagogico) {
            $turma = turmas::findorfail($id);
            $turma->update($dados);
            alert('Editando Dados...', $turma['designacao'] . ' Dados actualizados', 'success');
        } else {
            alert('Validando Utilizador.', 'Acesso negado, consultar administrador.');
        }
        return redirect()->route('Turma.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        if (Auth::user()->isSecretaria || Auth::user()->isPedagogico) {
            $turma = turmas::findorfail($id);
            $turma->delete();
            alert('Apagando Dados...', $turma['designacao'] . ' Dados apagados', 'success');
        } else {
            alert('Validando Utilizador.', 'Acesso negado, consultar administrador.');
        }
        return redirect()->route('Turma.index');
    }
}
