<?php

namespace App\Http\Controllers;

use App\Models\funcionarios;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class funcController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $funcionarios=funcionarios::orderby('created_at', 'desc')->get();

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
        //
        $dados=$request->validate([
            'name'=>['required','string','max:100'],
            'telefone'=>['required','integer','unique:funcionarios'],
            'email'=>['required','unique:users'],
            'especialidade'=>['nullable','string'],
            'tipo'=>['required']
        ]);

        //criando conta de utilizador
        if($request->cargo=='Professor'){
            $user=User::create([
                'name'=>$dados['name'],
                'email'=>strtolower($dados['email']),
                'password'=>bcrypt(123456789),
                'isProfessor'=>1
            ]);

        }elseif($request->cargo=='Secretaria'){
            $user=User::create([
                'name'=>$dados['name'],
                'email'=>strtolower($dados['email']),
                'password'=>bcrypt(123456789),
                'isSecretaria'=>1
            ]);

        }elseif($request->cargo=='Pedagogico'){
            $user=User::create([
                'name'=>$dados['name'],
                'email'=>strtolower($dados['email']),
                'password'=>bcrypt(123456789),
                'isPedagogico'=>1
            ]);

        }
//regstar funcionario
        funcionarios::create([
            'user_id'=>$user['id'],
            'especialidade'=>$dados['especialidade'],
            'tipo'=>$dados['tipo'],
            'telefone'=>$dados['telefone'],
        ]);
        alert('Cadastro de Funcionario',$dados['name'].' Dados registado, utilizar o email para acessar o sistema.', 'success');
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
        if(Auth::user()->isPedagogico){
            $func=funcionarios::findorfail($id);
            $func->delete();
            alert('Apagando dados...', $func->funcionario->name.' Dados apagados.', 'success');
        }else{
            alert('Validando Utilizador.', 'Acesso negado, consultar administrador.');
        
        }
        return redirect()->route('Funcionario.index');
    }
}
