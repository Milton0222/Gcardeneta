<?php

namespace App\Http\Controllers;

use App\Models\ano_lectivos;
use App\Models\atribuicoes;
use App\Models\classes;
use App\Models\discplinas;
use App\Models\funcionarios;
use GuzzleHttp\Psr7\Query;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class disciplinaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ClientRequest $request = null)
    {
        //
        $request = $request ?: request();
        $query = discplinas::query();

        if (filled($request->nome)) {
            $query->where('nome', 'LIKE', '%' . $request->nome . '%');
        }

        $disciplinas = $query->orderby('created_at', 'desc')->get();
        return view('pedagogico.disciplinas', compact('disciplinas'));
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
        //valiadar dados
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:100'],
            'carga_horaria' => ['required', 'integer']
        ]);

        if (Auth::user()->isPedagogico || Auth::user()->isSecretaria) {
            discplinas::create($dados);
            alert('Registando dados', 'Disciplina ' . $dados['nome'] . ' Registado.', 'success');
        } else {
            alert('Validando Utilizador.', 'Acesso negado, consultar administrador.');
        }
        return redirect()->route('Disciplina.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
        if (Auth::user()->isPedagogico || Auth::user()->isSecretaria) {
            $disciplina = discplinas::findorfail($id);
            $classes = classes::orderby('created_at', 'desc')->get();
            $professores = funcionarios::where('tipo', 'Professor')->orderby('created_at', 'desc')->get();

            $disciplinas = discplinas::orderby('created_at', 'desc')->get();
            $lectivos = ano_lectivos::orderby('created_at', 'desc')->get();

            $atribuicoesp = atribuicoes::with('disciplina', 'professor', 'lectivo', 'classe')->where('professor_id', '!=', null)->where('disciplina_id', $id)->orderby('created_at', 'desc')->get();
            $atribuicoesc = atribuicoes::with('disciplina', 'professor', 'lectivo', 'classe')->where('professor_id', null)->where('disciplina_id', $id)->orderby('created_at', 'desc')->get();

            $atribuicoespall = atribuicoes::with('disciplina', 'professor', 'lectivo', 'classe')->where('professor_id', '!=', null)->orderby('created_at', 'desc')->get();
            $atribuicoescall = atribuicoes::with('disciplina', 'professor', 'lectivo', 'classe')->where('professor_id', null)->orderby('created_at', 'desc')->get();


            //dd($atribuicoes);
            return view('pedagogico.atribuicoes', compact('atribuicoescall', 'atribuicoespall', 'atribuicoesp', 'atribuicoesc', 'disciplina', 'lectivos', 'disciplinas', 'professores', 'classes'));
        } else {
            alert('Validando Utilizador.', 'Acesso negado, consultar administrador.');
            return redirect()->route('Disciplina.index');
        }
    }

    /**
     * fazer atribuicao de professores e classe.
     */
    public function atribuicaoStore(Request $request)
    {
        //
        if (Auth::user()->isPedagogico || Auth::user()->isSecretaria) {
            if ($request->tipo == 1) {
                //professor
                atribuicoes::create([
                    'professor_id' => $request->professor_id,
                    'disciplina_id' => $request->disciplina_id,
                    'lectivo_id' => $request->lectivo_id
                ]);
                alert('Atribuição Docente.', 'Atribuição registada, verificar a lista abaixo.', 'success');
            } elseif ($request->tipo == 2) {
                //classe
                atribuicoes::create([
                    'disciplina_id' => $request->disciplina_id,
                    'classe_id' => $request->classe_id,
                    'lectivo_id' => $request->lectivo_id
                ]);
                alert('Atribuição de Classe.', 'Atribuição registada, verificar a lista abaixo.', 'success');
            }
        } else {
            alert('Validando Utilizador.', 'Acesso negado, consultar administrador.','warning');
        }
        return redirect()->route('Disciplina.show', $request->disciplina_id);
    }

    public function atribuicaoDestroy($id)
    {


        if (Auth::user()->isPedagogico) {
            $atribuicao = atribuicoes::findorfail($id);
            $atribuicao->delete();

            alert('Removendo Atribuição','Nº: '.$atribuicao['id'].' foi removida.','success');
        } else {
            alert('Validando Utilizador.', 'Acesso negado, consultar administrador.','warning');
        }
        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //valiadar dados
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:100'],
            'carga_horaria' => ['required', 'integer']
        ]);

        if (Auth::user()->isPedagogico || Auth::user()->isSecretaria) {
            $disciplina = discplinas::findorfail($id);
            $disciplina->update($dados);
            alert('Editando Disciplina ', $dados['nome'] . ' Dados actualizados.', 'success');
        } else {
            alert('Validando Utilizador.', 'Acesso negado, consultar administrador.');
        }
        return redirect()->route('Disciplina.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        if (Auth::user()->isPedagogico || Auth::user()->isSecretaria) {
            $disciplina = discplinas::findorfail($id);
            $disciplina->delete();
            alert('Apagando dados', 'Disciplina ' . $disciplina['nome'] . ' Dados apagado.', 'success');
        } else {
            alert('Validando Utilizador.', 'Acesso negado, consultar administrador.');
        }
        return redirect()->route('Disciplina.index');
    }
}
