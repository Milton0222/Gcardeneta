<?php

namespace App\Http\Controllers;

use App\Models\alunos;
use App\Models\encarregados;
use App\Models\matriculas;
use App\Models\turmas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class alunoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $alunos = alunos::orderby('created_at', 'desc')->get();
        $encarregados = encarregados::orderby('created_at', 'desc')->get();
        $turmas = turmas::orderby('created_at', 'desc')->get();

     //   dd($alunos);

        return view('pedagogico.alunos', compact('alunos', 'encarregados', 'turmas'));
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
        //validar dados

      // dd($request->all());
        $dados = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'unique:users'],
            'genero' => ['required', 'in: F,M'],
            'data_nascimento' => ['required', 'date'],
            'nome_pai' => ['required', 'string', 'max:100'],
            'nome_mae' => ['required', 'string', 'max:100'],
            'itentidade' => ['nullable', 'max:14', 'min:10', 'unique:alunos'],
            'data_emissao' => ['nullable', 'date']
        ]);

        if (Auth::user()->isSecretaria || Auth::user()->isPedagogico) {
            //criar perfil aluno
            $user = User::create([
                'name' => $dados['name'],
                'email' => strtolower($dados['email']),
                'password' => bcrypt(123456789),
                'isAluno' => 1
            ]);

            //registar encarregado
            if ($request->opcao == 1) {
                //criar perfil de encarregado
                $user1 = User::create([
                    'name' => $request->nome_encarregado,
                    'email' => $request->email_encarregado,
                    'password' => bcrypt(123456789),
                    'isEncarregado'
                ]);

                //salvar encarregado
                $encaregadoStore = encarregados::create([
                    'parentesco' => $request->parentesco,
                    'telefone' => $request->telefone,
                    'user_id' => $user1['user_id']
                ]);
                //registar aluno
                $aluno =  alunos::create([
                    'genero' => $dados['genero'],
                    'data_nascimento' => $dados['data_nascimento'],
                    'nome_pai' => $dados['nome_pai'],
                    'nome_mae' => $dados['nome_mae'],
                    'itentidade' => $dados['itentidade'],
                    'data_emissao' => $dados['data_emissao'],
                    'user_id' => $user['id'],
                    'encarregado_id' => $encaregadoStore['id']
                ]);
            } elseif ($request->opcao == 2) {
                //registar aluno
                 
                $aluno = alunos::create([
                    'genero' => $dados['genero'],
                    'data_nascimento' => $dados['data_nascimento'],
                    'nome_pai' => $dados['nome_pai'],
                    'nome_mae' => $dados['nome_mae'],
                    'itentidade' => $dados['itentidade'],
                    'data_emissao' => $dados['data_emissao'],
                    'user_id' => $user['id'],
                    'encarregado_id' => $request->encarregado_id
                ]);

                //registar parentesco
                $encarregado = encarregados::findorfail($request->encarregado_id);
                $encarregado->update([
                    'parentesco' => $request->parentesco1
                ]);
            }
        } else {
            alert('Validando Utilizador.', 'Acesso negado, consultar administrador.');
        }

        //alocar aluno a uma turma
        if ($request->turma_id != null) {
            //fazer upload
            if($request->foto!=null){
                $extensao=$request->foto->extension();
                $nomeFoto=strtotime('now').".".$extensao;
                $request->foto->move(public_path('assetes/arquivos'),$nomeFoto);
            }
            matriculas::create([
                'aluno_id' => $aluno['id'],
                'estado' => 'Pendente',
                'cogigo_matricula' => 'CD' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                'foto' => $nomeFoto,
                'turma_id' => $request->turma_id
            ]);
        }
        alert('Registando Aluno...', $dados['name'] . ' Dados registado, consultar Ficha de Matricula.', 'success');
        return redirect()->route('Aluno.index');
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
