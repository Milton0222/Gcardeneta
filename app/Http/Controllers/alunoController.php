<?php

namespace App\Http\Controllers;

use App\Models\alunos;
use App\Models\encarregados;
use App\Models\matriculas;
use App\Models\turmas;
use App\Models\User;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class alunoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ClientRequest $request = null)
    {
        //
        $request = $request ?: request();
        $query = alunos::query();

        if (filled($request->identidade)) {
            $query->where('itentidade', $request->itentidade)->orWhere('id', $request->itentidade);
        }
        if (filled($request->encarregado)) {
            $query->where('encarregado_id', $request->encarregado);
        }
        $alunos = $query->orderby('created_at', 'desc')->get();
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
            'genero' => ['required', 'in:F,M'],
            'data_nascimento' => ['required', 'date'],
            'nome_pai' => ['required', 'string', 'max:100'],
            'nome_mae' => ['required', 'string', 'max:100'],
            'itentidade' => ['nullable', 'max:14', 'min:10', 'unique:alunos'],
            'data_emissao' => ['nullable', 'date']
        ]);

        if (Auth::user()->isSecretaria || Auth::user()->isPedagogico || Auth::user()->isEncarregado) {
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
                    'user_id' => $user1['id']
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

             //alocar aluno a uma turma
        if ($request->turma_id != null) {
            //fazer upload
            if ($request->foto != null) {
                $extensao = $request->foto->extension();
                $nomeFoto = strtotime('now') . "." . $extensao;
                $request->foto->move(public_path('assetes/arquivos'), $nomeFoto);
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

        } else {
            alert('Validando Utilizador.', 'Acesso negado, consultar administrador.');
        }

       
        return redirect()->route('Aluno.show',$aluno['id']);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //buscar ficha tecnica

        $aluno = alunos::with([
            'perfilAluno',
            'encarregado.perfilEncarregado',
            'matriculas.turma.classe',
            'matriculas.turma.lectivo',
        ])
            ->orderByDesc('created_at')
            ->findOrFail($id);

        $turmas = turmas::with('classe', 'lectivo')
            ->orderBy('designacao')
            ->get();

        $fotoMatricula = $aluno->matriculas
            ->first(fn ($matricula) => filled($matricula->foto));

        return view('pedagogico.aluno_ficha', compact('aluno', 'turmas', 'fotoMatricula'));
    }

    public function matriculaStore(Request $request, $aluno)
    {
        $dados = $request->validate([
            'turma_id' => ['required', 'exists:turmas,id'],
        ]);

        if (!Auth::user()->isSecretaria && !Auth::user()->isPedagogico) {
            alert('Validando Utilizador.', 'Acesso negado, consultar administrador.');
            return redirect()->back();
        }

        $aluno = alunos::findOrFail($aluno);

        matriculas::create([
            'aluno_id' => $aluno->id,
            'turma_id' => $dados['turma_id'],
            'estado' => 'Pendente',
            'cogigo_matricula' => 'CD' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
        ]);

        alert('Registando Matrícula...', 'A matrícula foi adicionada e aguarda confirmação.', 'success');
        return redirect()->route('Aluno.show', $aluno->id);
    }

    public function matriculaConfirm($aluno, $matricula)
    {
        if (!Auth::user()->isSecretaria && !Auth::user()->isPedagogico) {
            alert('Validando Utilizador.', 'Acesso negado, consultar administrador.');
            return redirect()->back();
        }

        $aluno = alunos::findOrFail($aluno);
        $matricula = matriculas::where('aluno_id', $aluno->id)
            ->where('estado', 'Pendente')
            ->findOrFail($matricula);

        $matricula->update(['estado' => 'Retido']);

        alert('Confirmando Matrícula...', 'A matrícula foi confirmada com sucesso.', 'success');
        return redirect()->route('Aluno.show', $aluno->id);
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
        //validar
        $dados = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required',],
            'genero' => ['required', 'in:F,M'],
            'data_nascimento' => ['required', 'date'],
            'nome_pai' => ['required', 'string', 'max:100'],
            'nome_mae' => ['required', 'string', 'max:100'],
            'itentidade' => ['nullable', 'max:14', 'min:10'],
            'data_emissao' => ['nullable', 'date']
        ]);

        if (Auth::user()->isSecretaria || Auth::user()->isPedagogico || Auth::user()->isEncarregado) {
            $aluno = alunos::findorfail($id);
            $user = User::findorfail($aluno['user_id']);

            //editar dados de acesso
            $user->update([
                'name' => $dados['name'],
                'email' => strtolower($dados['email'])
            ]);

            //editar dados do aluno

            $aluno->update([
                'genero' => $dados['genero'],
                'data_nascimento' => $dados['data_nascimento'],
                'nome_pai' => $dados['nome_pai'],
                'nome_mae' => $dados['nome_mae'],
                'itentidade' => $dados['itentidade'],
                'data_emissao' => $dados['data_emissao'],

            ]);
            alert('Editando Aluno...', $dados['name'] . ' Dados actualizado, consultar Ficha de Matricula.', 'success');
        } else {
            alert('Validando Utilizador.', 'Acesso negado, consultar administrador.');
        }

        return redirect()->route('Aluno.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        if (Auth::user()->isSecretaria || Auth::user()->isPedagogico || Auth::user()->isEncarregado) {
            $aluno = alunos::findorfail($id);
            $user = User::findorfail($aluno['user_id']);
            $aluno->delete();
            if (Auth::user()->id != $user['id']) {
                $user->delete();
            } else {
                return redirect()->back();
            }

            alert('Apagando Dados...', $user['name'] . ' Dados apagados', 'success');
        } else {
            alert('Validando Utilizador.', 'Acesso negado, consultar administrador.');
        }

        return redirect()->route('Aluno.index');
    }
}
