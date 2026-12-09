<x-app-layout>

 @section('modulo-title')
  <h2 id="admin-section-title" class="header-page-title">Gestão de Alunos & Matrículas (RF-3)</h2>
  <p id="admin-section-sub" class="header-page-sub">Inscrição de alunos, vínculo familiar e estado académico.</p>
  @endsection

       @section('content')

        <div class="card-header">
            <div>
              <h3 class="card-title">Fichas de Matrícula de Alunos ({{$alunos->count()}})</h3>
              <p class="card-subtitle">Registo nominal e encarregados de educação vinculados</p>
            </div>
            <button type="button" class="btn btn-primary" onclick="openRegisterModal('aluno')">
              + Registar Novo Aluno
            </button>
          </div>
          <div class="table-responsive">
            <table>
              <thead>
                <tr><th>Nome Completo</th><th>Género</th><th>Turma</th><th>Encarregado (${'Parentesco'})</th><th>Contacto</th><th>Modalidade</th></tr>
              </thead>
              <tbody>
             
                  <tr>
                    <td><strong>${a.nome}</strong></td>
                    <td>${a.genero}</td>
                    <td><span class="badge badge-orange">${a.turma}</span></td>
                    <td>${a.encarregado} <small style="color:var(--text-muted);">(${a.parentesco})</small></td>
                    <td>${a.telefone}</td>
                    <td><span class="badge ${a.modalidade === 'Matrícula Normal' ? 'badge-success' : 'badge-warning'}">${a.modalidade}</span></td>
                  </tr>
            
              </tbody>
            </table>
          </div>

       @endsection
</x-app-layout>