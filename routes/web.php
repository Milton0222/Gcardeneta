<?php

use App\Http\Controllers\alunoController;
use App\Http\Controllers\comissoesController;
use App\Http\Controllers\consultaController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\ConfiguracaoController;
use App\Http\Controllers\disciplinaController;
use App\Http\Controllers\encarregadoController;
use App\Http\Controllers\funcController;
use App\Http\Controllers\pautaController;
use App\Http\Controllers\turmaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    alert()->success('Welcome to the application!');
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    //gerir alunos
    Route::resource('/Aluno', alunoController::class);
    Route::post('/Aluno/{aluno}/matricula', [alunoController::class, 'matriculaStore'])->name('Aluno.matricula.store');
    Route::patch('/Aluno/{aluno}/matricula/{matricula}/confirmar', [alunoController::class, 'matriculaConfirm'])->name('Aluno.matricula.confirm');

    //consultas alunos, boletim
    Route::resource('/Consulta', consultaController::class);
    Route::get('/consulta/assiduidade', [consultaController::class, 'assiduidade'])->name('consulta.assiduidade');

    //gerir encarregados
    Route::resource('/Encarregado', encarregadoController::class);

    //gerir turmas
    Route::resource('/Turma', turmaController::class);
    Route::post('/Turma/{turma}/presenca', [turmaController::class, 'presencaStore'])->name('Turma.presenca.store');
    Route::post('/Turma/{turma}/mapa-presencas', [turmaController::class, 'mapaPresencasStore'])->name('Turma.mapa-presencas.store');
    Route::post('/Turma/{turma}/avaliacao', [turmaController::class, 'avaliacaoStore'])->name('Turma.avaliacao.store');
    Route::post('/Turma/{turma}/mapa-avaliacoes', [turmaController::class, 'mapaAvaliacoesStore'])->name('Turma.mapa-avaliacoes.store');

    //gerir funcionarios
    Route::resource('/Funcionario', funcController::class);

    //gerir disciplina
    Route::resource('/Disciplina', disciplinaController::class);
    Route::post('/Atribuição/Salvar',[disciplinaController::class,'atribuicaoStore'])->name('atribuicao.store');
    Route::delete('/Atribuição/{id}',[disciplinaController::class, 'atribuicaoDestroy'])->name('atribuicao.destroy');

    //gerir pauta
    Route::resource('/Pauta', pautaController::class);
    Route::get('/pauta/revisão', [pautaController::class, 'revisao'])->name('pauta.revisao');

    //gerrir comissoes
    Route::post('/Comissoes/{comissao}/membro', [comissoesController::class, 'membroStore'])->name('Comissoes.membro.store');
    Route::delete('/Comissoes/membro/{membro}', [comissoesController::class, 'membroDestroy'])->name('Comissoes.membro.destroy');
    Route::resource('/Comissoes', comissoesController::class);

    //configuracoes

    Route::prefix('configuracao')->name('configuracao.')->controller(ConfiguracaoController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/anos-lectivos', 'storeAnoLectivo')->name('anos.store');
        Route::put('/anos-lectivos/{anoLectivo}', 'updateAnoLectivo')->name('anos.update');
        Route::delete('/anos-lectivos/{anoLectivo}', 'destroyAnoLectivo')->name('anos.destroy');
        Route::post('/classes', 'storeClasse')->name('classes.store');
        Route::put('/classes/{classe}', 'updateClasse')->name('classes.update');
        Route::delete('/classes/{classe}', 'destroyClasse')->name('classes.destroy');
        Route::put('/utilizadores/{user}/niveis-acesso', 'updateNiveisAcesso')->name('acessos.update');
        Route::delete('/utilizador/{id}','destroyUser')->name('user.destroy');
    });

    Route::get('/dashboard', [Controller::class, 'dashboard'])->name('dashboard');
});
