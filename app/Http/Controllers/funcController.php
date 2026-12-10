<?php

namespace App\Http\Controllers;

use App\Models\funcionarios;
use App\Models\User;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class funcController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ClientRequest $request = null)
    {
        //
        $request = $request ?: request();

        $query = funcionarios::query();

        if (filled($request->telefone)) {
            $query->where('telefone', $request->telefone);
        }
        if (filled($request->tipo)) {
            if ($request->tipo == 'Professor') {
                $query->where('tipo', 'Professor');
            } elseif ($request->tipo == 'Administrativo') {
                $query->where('tipo', 'Administrativo');
            } elseif ($request->tipo == 'all') {
                $funcionarios = $query->orderby('created_at', 'desc')->get();

                return view('pedagogico.funcionarios', compact('funcionarios'));
            }
        }

        $funcionarios = $query->orderby('created_at', 'desc')->get();

        return view('pedagogico.funcionarios', compact('funcionarios'));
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
        $dados = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'telefone' => ['required', 'integer', 'unique:funcionarios'],
            'email' => ['required', 'unique:users'],
            'especialidade' => ['nullable', 'string'],
            'tipo' => ['required']
        ]);

        //criando conta de utilizador
        if ($request->cargo == 'Professor') {
            $user = User::create([
                'name' => $dados['name'],
                'email' => strtolower($dados['email']),
                'password' => bcrypt(123456789),
                'isProfessor' => 1
            ]);
        } elseif ($request->cargo == 'Secretaria') {
            $user = User::create([
                'name' => $dados['name'],
                'email' => strtolower($dados['email']),
                'password' => bcrypt(123456789),
                'isSecretaria' => 1
            ]);
        } elseif ($request->cargo == 'Pedagogico') {
            $user = User::create([
                'name' => $dados['name'],
                'email' => strtolower($dados['email']),
                'password' => bcrypt(123456789),
                'isPedagogico' => 1
            ]);
        }
        //regstar funcionario
        funcionarios::create([
            'user_id' => $user['id'],
            'especialidade' => $dados['especialidade'],
            'tipo' => $dados['tipo'],
            'telefone' => $dados['telefone'],
        ]);
        alert('Cadastro de Funcionario', $dados['name'] . ' Dados registado, utilizar o email para acessar o sistema.', 'success');
        return redirect()->route('Funcionario.index');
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
        //
        //dd($request->all());
        $dados = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'telefone' => ['required', 'integer'],
            'email' => ['required'],
            'especialidade' => ['nullable', 'string'],
            'tipo' => ['required'],
            'cargo' => ['nullable']
        ]);

        $func = funcionarios::findorfail($id);
        $user = User::findorfail($func['user_id']);

        if ($request->cargo == 'Professor') {

            $user->update([
                'name' => $dados['name'],
                'email' => $dados['email'],
                'isProfessor' => 1
            ]);
        } elseif ($request->cargo == 'Secretaria') {
            $user->update([
                'name' => $dados['name'],
                'email' => $dados['email'],
                'isSecretaria' => 1
            ]);
        } elseif ($request->cargo == 'Pedagogico') {
            $user->update([
                'name' => $dados['name'],
                'email' => $dados['email'],
                'isPedagogico' => 1
            ]);
        } elseif ($request->cargo == 'null') {
            $user->update([
                'name' => $dados['name'],
                'email' => $dados['email'],
            ]);
        }
        //editar dados funcionario
        $func->update([
            'especialidade' => $dados['especialidade'],
            'tipo' => $dados['tipo'],
            'telefone' => $dados['telefone'],
        ]);
        alert('Editadndo dados..', $dados['name'] . ' Dados atualizados.', 'success');
        return redirect()->route('Funcionario.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        if (Auth::user()->isPedagogico) {
            $func = funcionarios::findorfail($id);
            $user = User::findorfail($func['user_id']);
            $user->delete();
            $func->delete();
            alert('Apagando dados...', $user['name'] . ' Dados apagados.', 'success');
        } else {
            alert('Validando Utilizador.', 'Acesso negado, consultar administrador.');
        }
        return redirect()->route('Funcionario.index');
    }
}
