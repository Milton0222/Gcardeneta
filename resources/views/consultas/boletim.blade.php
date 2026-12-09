<x-app-layout>
    
 @section('modulo-title')
  <h2 id="admin-section-title" class="header-page-title">Consulta de Boletim Escolar Digital (RF-11)</h2>
  <p id="admin-section-sub" class="header-page-sub">Consulta em tempo real pelo Encarregado de Educação</p>
  @endsection

  @section('content')

         <div class="card-header">
            <div>
              <h3 class="card-title">Boletim Individual de Aproveitamento</h3>
              <p class="card-subtitle">Selecionar educando</p>
            </div>
            <button class="btn btn-primary" onclick="openAdminSection('pauta-consulta', document.getElementById('sub-pauta-consulta'))">Ver Pauta Geral</button>
          </div>
          <div class="table-responsive">
            <table>
              <thead>
                <tr><th>Disciplina</th><th class="text-center">MAC</th><th class="text-center">NPT</th><th class="text-center">MT1</th><th class="text-center">MT2</th><th class="text-center">MF</th><th class="text-center">Situação</th></tr>
              </thead>
              <tbody>
                <tr><td><strong>Língua Portuguesa</strong></td><td class="text-center">13,0</td><td class="text-center">13,5</td><td class="text-center">12,5</td><td class="text-center">13,0</td><td class="text-center"><strong>13,0</strong></td><td class="text-center"><span class="badge badge-success">Positiva</span></td></tr>
                <tr><td><strong>Matemática</strong></td><td class="text-center">14,0</td><td class="text-center">15,0</td><td class="text-center">14,5</td><td class="text-center">14,5</td><td class="text-center"><strong>14,5</strong></td><td class="text-center"><span class="badge badge-success">Positiva</span></td></tr>
                <tr><td><strong>Física</strong></td><td class="text-center">8,5</td><td class="text-center">9,0</td><td class="text-center">9,0</td><td class="text-center">8,5</td><td class="text-center"><strong>8,8</strong></td><td class="text-center"><span class="badge badge-warning">Deficiência</span></td></tr>
                <tr><td><strong>Biologia</strong></td><td class="text-center">15,0</td><td class="text-center">14,0</td><td class="text-center">14,0</td><td class="text-center">14,5</td><td class="text-center"><strong>14,3</strong></td><td class="text-center"><span class="badge badge-success">Positiva</span></td></tr>
              </tbody>
            </table>
          </div>

  @endsection
</x-app-layout>