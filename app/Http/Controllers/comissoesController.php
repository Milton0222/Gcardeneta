<?php

namespace App\Http\Controllers;

use App\Models\comissao_membros;
use App\Models\comissoes;
use App\Models\funcionarios;
use App\Models\pautas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class comissoesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->garantirAcessoPedagogico();

        $comissoes = comissoes::with([
            'cordenador.funcionario',
            'membros.funcionario.funcionario',
        ])
            ->orderBy('designacao')
            ->get();
        $funcionarios = funcionarios::with('funcionario')
            ->orderBy('tipo')
            ->get();

        return view('pedagogico.comissoes', compact('comissoes', 'funcionarios'));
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
        $this->garantirAcessoPedagogico();

        $dados = $request->validate([
            'designacao' => ['required', 'string', 'max:30'],
            'estado' => ['required', 'in:Ativa,Em Constituição,Inativa'],
            'cordenador_id' => [
                'required',
                'integer',
                Rule::in(funcionarios::pluck('id')->all()),
            ],
        ]);

        comissoes::create($dados);
        alert()->success('Comissão registada com sucesso.');

        return redirect()->route('Comissoes.index');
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
        $this->garantirAcessoPedagogico();

        $comissao = comissoes::findOrFail($id);
        $dados = $request->validate([
            'designacao' => ['required', 'string', 'max:30'],
            'estado' => ['required', 'in:Ativa,Em Constituição,Inativa'],
            'cordenador_id' => [
                'required',
                'integer',
                Rule::in(funcionarios::pluck('id')->all()),
            ],
        ]);

        $comissao->update($dados);
        alert()->success('Dados da comissão atualizados com sucesso.');

        return redirect()->route('Comissoes.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $this->garantirAcessoPedagogico();

        $comissao = comissoes::findOrFail($id);

        if (pautas::where('comissao_id', $comissao->id)->exists()) {
            throw ValidationException::withMessages([
                'comissao' => 'Esta comissão não pode ser removida porque já foi utilizada em pautas homologadas.',
            ]);
        }

        DB::transaction(function () use ($comissao) {
            comissao_membros::where('comissao_id', $comissao->id)->delete();
            $comissao->delete();
        });

        alert()->success('Comissão removida com sucesso.');

        return redirect()->route('Comissoes.index');
    }

    public function membroStore(Request $request, comissoes $comissao)
    {
        $this->garantirAcessoPedagogico();

        $dados = $request->validate([
            'funcionario_id' => [
                'required',
                'integer',
                Rule::in(funcionarios::pluck('id')->all()),
                Rule::unique('comissao_membros', 'funcionario_id')
                    ->where(fn ($query) => $query->where('comissao_id', $comissao->id)),
            ],
            'funcao' => ['required', 'in:Presidente,Relator,Vogal'],
        ]);

        comissao_membros::create([
            'funcionario_id' => $dados['funcionario_id'],
            'funcao' => $dados['funcao'],
            'comissao_id' => $comissao->id,
        ]);

        alert()->success('Membro adicionado à comissão com sucesso.');

        return redirect()->route('Comissoes.index');
    }

    public function membroDestroy(string $id)
    {
        $this->garantirAcessoPedagogico();

        $membro = comissao_membros::findOrFail($id);
        $membro->delete();

        alert()->success('Membro removido da comissão com sucesso.');

        return redirect()->route('Comissoes.index');
    }

    private function garantirAcessoPedagogico(): void
    {
        $user = Auth::user();

        if (!$user || (!$user->isPedagogico && !$user->isSecretaria)) {
            abort(403);
        }
    }
}
