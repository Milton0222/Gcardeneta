<?php

namespace App\Http\Controllers;

use App\Models\alunos;
use App\Models\encarregados;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class consultaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       
        
        if(Auth::user()->isEncarregado){
             $dado=encarregados::where('user_id', Auth::user()->id)->first();
             //dd($dado->perfilEncarregado->name);
             $dados=alunos::where('encarregado_id', $dado['id'])->get();

        }elseif(Auth::user()->isAluno){
             $dados=alunos::where('user_id', Auth::user()->id)->get();
        }else{
             $dados=alunos::get();
        }
//dd($dados);
        return view('consultas.alunos', compact('dados'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //

        return view('consultas.boletim');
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
