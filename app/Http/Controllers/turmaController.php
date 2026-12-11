<?php

namespace App\Http\Controllers;

use App\Models\ano_lectivos;
use App\Models\classes;
use App\Models\funcionarios;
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
            $turma=turmas::findorfail($id);

        }else{
             alert('Validando Utilizador.', 'Acesso negado, consultar administrador.');
        }
        return view('pedagogico.turma_ficha', compact('turma'));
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
