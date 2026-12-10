<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ano_lectivos;
use App\Models\classes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ConfiguracaoController extends Controller
{
    private const NIVEIS_ENSINO = [
        'Ensino Primario' => 'Ensino Primário',
        'I Siculo' => 'I Ciclo',
        'II Siculo' => 'II Ciclo',
    ];

    private const NIVEIS_ACESSO = [
        'isAluno' => 'Aluno',
        'isEncarregado' => 'Encarregado',
        'isProfessor' => 'Professor',
        'isPedagogico' => 'Pedagógico',
        'isSecretaria' => 'Secretaria',
        'isCordenador' => 'Coordenador',
        'isMembro' => 'Membro da Comissão',
    ];

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            abort_unless($request->user() && $request->user()->isPedagogico, 403);

            return $next($request);
        });
    }

    public function index()
    {
        return view('pedagogico.configuracao', [
            'anosLectivos' => ano_lectivos::query()->orderByDesc('data_inicio')->get(),
            'classes' => classes::query()->orderBy('nome')->get(),
            'utilizadores' => User::query()->orderBy('name')->paginate(10),
            'niveisEnsino' => self::NIVEIS_ENSINO,
            'niveisAcesso' => self::NIVEIS_ACESSO,
        ]);
    }

    public function storeAnoLectivo(Request $request)
    {
        $dados = $request->validate([
            'designacao' => ['required', 'string', 'max:30', Rule::unique('ano_lectivos', 'designacao')],
            'data_inicio' => ['required', 'date'],
            'data_fim' => ['required', 'date', 'after_or_equal:data_inicio'],
        ]);

        ano_lectivos::create($dados);
        alert($dados['designacao'], ' Ano lectivo registado.', 'success');

        return redirect()->route('configuracao.index');
    }

    public function updateAnoLectivo(Request $request, ano_lectivos $anoLectivo)
    {
        $dados = $request->validate([
            'designacao' => [
                'required',
                'string',
                'max:30',
                Rule::unique('ano_lectivos', 'designacao')->ignore($anoLectivo->getKey()),
            ],
            'data_inicio' => ['required', 'date'],
            'data_fim' => ['required', 'date', 'after_or_equal:data_inicio'],
        ]);

        //actualizar dados
        $anoLectivo->update($dados);

        alert($dados['designacao'],'Ano lectivo actualizado', 'success');

        return redirect()->route('configuracao.index');
    }

    public function destroyAnoLectivo(ano_lectivos $anoLectivo)
    {
        $estaEmUso = DB::table('turmas')->where('lectivo_id', $anoLectivo->getKey())->exists()
            || DB::table('atribuicoes')->where('lectivo_id', $anoLectivo->getKey())->exists();

        if ($estaEmUso) {
            return redirect()->route('configuracao.index')
                ->with('error', 'Não é possível apagar este ano lectivo porque está associado a turmas ou atribuições.');
        }

        //apagar dados
        $anoLectivo->delete();
        alert($anoLectivo['designacao'],'Ano lectivo apagado','success');

        return redirect()->route('configuracao.index');
    }

    public function storeClasse(Request $request)
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:5', Rule::unique('classes', 'nome')],
            'nivel' => ['required', Rule::in(array_keys(self::NIVEIS_ENSINO))],
        ]);

        classes::create($dados);

        alert($dados['nome'],'Classe registada','success');

        return redirect()->route('configuracao.index');
    }

    public function updateClasse(Request $request, classes $classe)
    {
        $dados = $request->validate([
            'nome' => [
                'required',
                'string',
                'max:5',
                Rule::unique('classes', 'nome')->ignore($classe->getKey()),
            ],
            'nivel' => ['required', Rule::in(array_keys(self::NIVEIS_ENSINO))],
        ]);

        $classe->update($dados);
        alert($classe['nome'],'Classe actualizada.','success');

        return redirect()->route('configuracao.index');
    }

    public function destroyClasse(classes $classe)
    {
        $estaEmUso = DB::table('turmas')->where('classe_id', $classe->getKey())->exists()
            || DB::table('atribuicoes')->where('classe_id', $classe->getKey())->exists();

        if ($estaEmUso) {
            return redirect()->route('configuracao.index')
                ->with('error', 'Não é possível apagar esta classe porque está associada a turmas ou atribuições.');
        }

        $classe->delete();
        alert($classe['nome'],'Classe apagada','success');

        return redirect()->route('configuracao.index');
    }

    public function updateNiveisAcesso(Request $request, User $user)
    {
        $dados = $request->validate([
            'niveis' => ['nullable', 'array'],
            'niveis.*' => ['required', Rule::in(array_keys(self::NIVEIS_ACESSO))],
        ]);

        $niveisMarcados = array_fill_keys(array_keys(self::NIVEIS_ACESSO), false);
        foreach ($dados['niveis'] ?? [] as $nivel) {
            $niveisMarcados[$nivel] = true;
        }

        DB::transaction(function () use ($request, $user, $niveisMarcados) {
            $pedagogicos = User::query()->where('isPedagogico', true)->lockForUpdate()->pluck('id');
            $utilizadorBloqueado = User::query()->whereKey($user->getKey())->lockForUpdate()->firstOrFail();

            if ($request->user()->is($utilizadorBloqueado) && !$niveisMarcados['isPedagogico']) {
                throw ValidationException::withMessages([
                    'niveis' => 'Não pode remover o seu próprio nível de acesso Pedagógico.',
                ]);
            }

            if (
                $pedagogicos->contains($utilizadorBloqueado->getKey())
                && !$niveisMarcados['isPedagogico']
                && $pedagogicos->count() <= 1
            ) {
                throw ValidationException::withMessages([
                    'niveis' => 'O sistema precisa manter pelo menos um utilizador com acesso Pedagógico.',
                ]);
            }

            $utilizadorBloqueado->forceFill($niveisMarcados)->save();

            alert($user['name'],'Níveis de acesso actualizados', 'success');
        });

        return redirect()->route('configuracao.index');
    }

    public function destroyUser($id){
        if(Auth::user()->isPedagogico){
                
               $user=User::findorfail($id);
            if(Auth::user()->id !=$user['id']){
                    $user->delete();
                    alert('Apagando dados...',$user['name'].' Dados apagados.', 'success');
            }else{
                alert('Apagando dados...', 'Impossível apagar um utilizador autenticado.', 'warning');
            }
                
        }else{
          alert('Validando Utilizador.', 'Acesso negado, consultar administrador.');
        }
        return redirect()->route('configuracao.index');
    }
}
