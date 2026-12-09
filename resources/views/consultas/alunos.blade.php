<x-app-layout>
    @section('modulo-title')
  <h2 id="admin-section-title" class="header-page-title">Boletim Escolar Digital (RF-11)</h2>
  <p id="admin-section-sub" class="header-page-sub">Lista de educandos de: .</p>
  @endsection
    @section('content')

    <div class="card-header">
        <div>
            <h3 class="card-title">Consulta de Informações de Avaliações e Pautas ({{$dados->count()}} -Educandos)</h3>
            <p class="card-subtitle">Selecione os educando de forma individual para visualizar boletim.</p>
        </div>
        <button type="button" class="btn btn-primary" onclick="openRegisterModal('aluno')">
            + Registar Novo Aluno
        </button>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Nome Completo</th>
                    <th>Género</th>
                    <th>Idade</th>
                    <th>Identidade</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
             @forelse($dados as $aluno)
                <tr>
                    <td><strong>{{$aluno->perfilAluno->name}}</strong></td>
                    <td>{{$aluno->genero}}</td>
                    <td><span class="badge badge-orange">{{$aluno->data_nascimento}}</span></td>
                    <td>{{$aluno->nome_pai}} <small style="color:var(--text-muted);">{{$aluno->nome_mae}}</small></td>
                    <td><span class="badge ${a.modalidade === 'Matrícula Normal' ? 'badge-success' : 'badge-warning'}">{{$aluno->estado}}</span></td>
                </tr>
                @empty
                 <tr><td colspan="5"> Nenhum aluno associado.</td></tr>
                 @endforelse
           
            </tbody>
        </table>
    </div>


    @endsection
</x-app-layout>