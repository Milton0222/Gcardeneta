<?php

namespace App\Http\Controllers;

use App\Models\ano_lectivos;
use App\Models\assiduidades;
use App\Models\avaliacoes;
use App\Models\atribuicoes;
use App\Models\classes;
use App\Models\funcionarios;
use App\Models\matriculas;
use App\Models\turmas;
use BaconQrCode\Renderer\RendererStyle\Fill;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        if (Auth::user()->isPedagogico) {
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
    public function show($id)
    {
        //
        if(Auth::user()->isProfessor || Auth::user()->isSecretaria || Auth::user()->isPedagogico){
            $turma = turmas::with([
                'classe',
                'lectivo',
                'cordenador.funcionario',
                'matriculas.aluno.perfilAluno',
                'matriculas.assiduidades',
                'matriculas.avaliacoes',
            ])
                ->findOrFail($id);
        }else{
             alert('Validando Utilizador.', 'Acesso negado, consultar administrador.');
             return redirect()->route('Turma.index');
        }

        $disciplinas = atribuicoes::with('disciplina')
            ->where('classe_id', $turma->classe_id)
            ->where('lectivo_id', $turma->lectivo_id)
            ->whereNotNull('disciplina_id')
            ->get()
            ->pluck('disciplina')
            ->filter()
            ->unique('id')
            ->values();

        return view('pedagogico.turma_ficha', compact('turma', 'disciplinas'));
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
        $matricula = matriculas::where('turma_id', $turma->id)
            ->where('estado', 'Retido')
            ->findOrFail($dados['matricula_id']);

        assiduidades::create([
            'tipo' => $dados['tipo'],
            'estado' => 1,
            'trimestre' => $dados['trimestre'],
            'matricula_id' => $matricula->id,
            'professor_id' => $this->professorId($turma),
        ]);

        alert('Registando Presença...', 'A marcação foi registada com sucesso.', 'success');
        return redirect()->route('Turma.show', $turma->id);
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
        $matricula = matriculas::where('turma_id', $turma->id)
            ->where('estado', 'Retido')
            ->findOrFail($dados['matricula_id']);

        $disciplinaPermitida = atribuicoes::where('classe_id', $turma->classe_id)
            ->where('lectivo_id', $turma->lectivo_id)
            ->where('disciplina_id', $dados['disciplina_id'])
            ->exists();

        if (!$disciplinaPermitida) {
            return back()->withErrors(['disciplina_id' => 'Esta disciplina não pertence à turma.']);
        }

        avaliacoes::create([
            'trimestre' => $dados['trimestre'],
            'tipo' => $dados['tipo'],
            'nota' => $dados['nota'],
            'matricula_id' => $matricula->id,
            'disciplina_id' => $dados['disciplina_id'],
        ]);

        alert('Registando Avaliação...', 'A avaliação foi registada com sucesso.', 'success');
        return redirect()->route('Turma.show', $turma->id);
    }

    private function professorId(turmas $turma)
    {
        $funcionario = funcionarios::where('user_id', Auth::id())->first();

        return $funcionario ? $funcionario->id : $turma->cordenador_id;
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
