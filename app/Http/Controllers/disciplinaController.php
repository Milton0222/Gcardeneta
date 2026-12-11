<?php

namespace App\Http\Controllers;

use App\Models\discplinas;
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
