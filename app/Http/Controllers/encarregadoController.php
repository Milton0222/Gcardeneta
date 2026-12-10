<?php

namespace App\Http\Controllers;

use App\Models\encarregados;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class encarregadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $query =encarregados::query();

        if(filled($request->telefone)){
            $query->where('telefone',$request->telefone);
        }

        if(Auth::user()->isEncarregado){
            $query->where('user_id',Auth::user()->id);
        }
          $encarregados=$query->orderby('created_at', 'desc')->get();

        

        return view('pedagogico.encarregados', compact('encarregados'));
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
    public function update(Request $request,$id)
    {
        //
        if(Auth::user()->isPedagogico || Auth::user()->isEncarregado || Auth::user()->isSecretaria){

                $encarregado=encarregados::findorfail($id);
                $user=User::findorfail($encarregado['user_id']);

                //atualizar dados de utilizadore
                $user->update([
                    'name'=>$request->name,
                    'email'=> strtolower($request->email),
                ]);

                //atualizar dados de encarregado.
                $encarregado->update([
                    'telefone'=>$request->telefone,
                ]);
                alert('Editanto dados...',$user['name'].' Dados actualizados.', 'success');
             

        }else{
               alert('Validando Utilizador.', 'Acesso negado, consultar administrador.');
        }

        return redirect()->route('Encarregado.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
