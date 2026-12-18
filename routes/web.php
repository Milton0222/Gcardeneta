<?php

use App\Http\Controllers\alunoController;
use App\Http\Controllers\auditoriaController;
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
    Route::middleware('role:secretaria')->group(function () {
        Route::resource('/Aluno', alunoController::class)->except('destroy');
        Route::post('/Aluno/{aluno}/matricula', [alunoController::class, 'matriculaStore'])->name('Aluno.matricula.store');
        Route::patch('/Aluno/{aluno}/matricula/{matricula}/confirmar', [alunoController::class, 'matriculaConfirm'])->name('Aluno.matricula.confirm');
    });
    Route::delete('/Aluno/{Aluno}', [alunoController::class, 'destroy'])->middleware('role:pedagogico')->name('Aluno.destroy');

    //consultas alunos, boletim
    Route::middleware('role:comum')->group(function () {
        Route::resource('/Consulta', consultaController::class)->only(['index', 'show']);
        Route::get('/consulta/assiduidade', [consultaController::class, 'assiduidade'])->name('consulta.assiduidade');
    });

    //gerir encarregados
    Route::middleware('role:secretaria')->group(function () {
        Route::resource('/Encarregado', encarregadoController::class)->except('destroy');
    });
    Route::delete('/Encarregado/{Encarregado}', [encarregadoController::class, 'destroy'])->middleware('role:pedagogico')->name('Encarregado.destroy');

    //gerir turmas
    Route::middleware('role:secretaria,professor')->group(function () {
        Route::get('/Turma', [turmaController::class, 'index'])->name('Turma.index');
        Route::get('/Turma/{Turma}', [turmaController::class, 'show'])->name('Turma.show');
    });
    Route::middleware('role:secretaria')->group(function () {
        Route::post('/Turma', [turmaController::class, 'store'])->name('Turma.store');
        Route::put('/Turma/{Turma}', [turmaController::class, 'update'])->name('Turma.update');
    });
    Route::delete('/Turma/{Turma}', [turmaController::class, 'destroy'])->middleware('role:pedagogico')->name('Turma.destroy');
    Route::middleware('role:secretaria,professor')->group(function () {
        Route::post('/Turma/{turma}/presenca', [turmaController::class, 'presencaStore'])->name('Turma.presenca.store');
        Route::post('/Turma/{turma}/mapa-presencas', [turmaController::class, 'mapaPresencasStore'])->name('Turma.mapa-presencas.store');
        Route::post('/Turma/{turma}/avaliacao', [turmaController::class, 'avaliacaoStore'])->name('Turma.avaliacao.store');
        Route::post('/Turma/{turma}/mapa-avaliacoes', [turmaController::class, 'mapaAvaliacoesStore'])->name('Turma.mapa-avaliacoes.store');
    });

    //gerir funcionarios
    Route::middleware('role:secretaria')->group(function () {
        Route::resource('/Funcionario', funcController::class)->except('destroy');
    });
    Route::delete('/Funcionario/{Funcionario}', [funcController::class, 'destroy'])->middleware('role:pedagogico')->name('Funcionario.destroy');

    //gerir disciplina
    Route::middleware('role:secretaria')->group(function () {
        Route::resource('/Disciplina', disciplinaController::class)->except('destroy');
        Route::post('/Atribuição/Salvar',[disciplinaController::class,'atribuicaoStore'])->name('atribuicao.store');
    });
    Route::delete('/Disciplina/{Disciplina}', [disciplinaController::class, 'destroy'])->middleware('role:pedagogico')->name('Disciplina.destroy');
    Route::delete('/Atribuição/{id}',[disciplinaController::class, 'atribuicaoDestroy'])->middleware('role:pedagogico')->name('atribuicao.destroy');

    //gerir pauta
    Route::get('/Pauta', [pautaController::class, 'index'])->middleware('role:secretaria,comum')->name('Pauta.index');
    Route::get('/Pauta/create', [pautaController::class, 'create'])->middleware('role:secretaria')->name('Pauta.create');
    Route::post('/Pauta', [pautaController::class, 'store'])->middleware('role:secretaria')->name('Pauta.store');
    Route::get('/pauta/revisão', [pautaController::class, 'revisao'])->middleware('role:membro,cordenador')->name('pauta.revisao');
    Route::post('/Pauta/{pauta}/revisao', [pautaController::class, 'revisar'])->middleware('role:membro,cordenador')->name('Pauta.revisar');

    //auditoria
    Route::get('/auditoria', [auditoriaController::class, 'index'])->middleware('role:pedagogico')->name('Auditoria.index');

    //gerrir comissoes
    Route::middleware('role:secretaria')->group(function () {
        Route::post('/Comissoes/{comissao}/membro', [comissoesController::class, 'membroStore'])->name('Comissoes.membro.store');
        Route::resource('/Comissoes', comissoesController::class)->except('destroy');
    });
    Route::delete('/Comissoes/membro/{membro}', [comissoesController::class, 'membroDestroy'])->middleware('role:pedagogico')->name('Comissoes.membro.destroy');
    Route::delete('/Comissoes/{Comissoes}', [comissoesController::class, 'destroy'])->middleware('role:pedagogico')->name('Comissoes.destroy');

    //configuracoes

    Route::prefix('configuracao')->middleware('role:pedagogico')->name('configuracao.')->controller(ConfiguracaoController::class)->group(function () {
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
