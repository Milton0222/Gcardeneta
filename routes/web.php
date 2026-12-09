<?php

use App\Http\Controllers\alunoController;
use App\Http\Controllers\consultaController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\encarregadoController;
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

    //consultas alunos, boletim
    Route::resource('/Consulta', consultaController::class);

    //gerir encarregados
    Route::resource('/Encarregado', encarregadoController::class);

    Route::get('/dashboard', [Controller::class, 'dashboard'])->name('dashboard');
});
