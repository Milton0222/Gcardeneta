<x-app-layout>
    @section('modulo-title')
    <h2 id="admin-section-title" class="header-page-title">Gestão de Encarregados (RF-3)</h2>
    <p id="admin-section-sub" class="header-page-sub">Validação de Encarregados, vínculo familiar e estado académico.</p>
    @endsection

    @section('content')
    <div class="card-header">
        <div>
            <h3 class="card-title">Encaregados de educação cadastrados ({{$encarregados->count()}})</h3>
            <p class="card-subtitle">Controlo nominal de encarregados de educação.</p>
        </div>
        <button type="button" class="btn btn-primary" onclick="openRegisterModal('aluno')">
            + Registar Novo Aluno
        </button>
    </div>
     <div class="filters-bar">
        <div class="filter-item">
            <label for="flt-classe">Contacto</label>
            <input type="text" id="filtertelefone" class="filter-select" placeholder="informe seu contacto sem o codigo do pais" oninput="scheduleFilter()">
        </div>

    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Contacto</th>
                    <th>Email</th>
                    <th>Registado aos</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($encarregados as $lista)
                <tr>
                    <td><strong>{{$lista->perfilEncarregado->name ?: 'N/D'}}</strong></td>
                    <td>{{$lista->telefone}}</td>
                    <td><span class="badge badge-orange">{{$lista->perfilEncarregado->email ?: 'N/D'}}</span></td>
                    <td>{{$lista->created_at}}</td>
                    <td>
                        <div class="flex flex items-center gap-4">
                            <button type="button" aria-label="Apagar encarregado" title="Apagar" class="rounded p-1 text-red-600 hover:bg-red-50">
                                <i aria-hidden="true" class="fa-solid fa-trash-can"></i>
                            </button>
                            <button type="button" aria-label="Editar encarregado" title="Editar" class="rounded p-1 text-blue-600 hover:bg-blue-50">
                                <i aria-hidden="true" class="fa-solid fa-pen-to-square"></i>
                            </button>
                            <button type="button" aria-label="Visualizar encarregado" title="Visualizar" class="rounded p-1 text-gray-600 hover:bg-gray-100">
                                <i aria-hidden="true" class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">Nenhum encarregado cadastrado.</td>
                </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    @endsection
</x-app-layout>
<script>
      let filterTimeout;

      function scheduleFilter() {
        clearTimeout(filterTimeout);
        filterTimeout = setTimeout(filter, 700);
      }

      function filter(){
        const telefone=document.getElementById('filtertelefone').value.trim();

        if(!telefone)return;

        const params=new URLSearchParams();
        if(telefone)params.append('telefone', telefone);
        window.location.href='/Encarregado?'+ params.toString();
      }
</script>