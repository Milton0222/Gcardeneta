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
        <!--<button type="button" class="btn btn-primary" onclick="openRegisterModal('aluno')">
            + Registar Novo Aluno
        </button>-->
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
                            <!--<button type="button" aria-label="Apagar encarregado" title="Apagar" class="rounded p-1 text-red-600 hover:bg-red-50">
                                <i aria-hidden="true" class="fa-solid fa-trash-can"></i>
                            </button>-->
                            <button type="button" aria-label="Editar encarregado" onclick="update('{{$lista->id}}','{{$lista->perfilEncarregado->name}}','{{$lista->perfilEncarregado->email}}','{{$lista->telefone}}')" title="Editar dados" class="rounded p-1 text-blue-600 hover:bg-blue-50">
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

       @section('conteudo')

      <div class="modal-head">
            <div>
              <span class="badge badge-orange">Secretaria Pedagógica • RF-3</span>
              <h3 id="modal-title" style="font-size: 18px; font-weight: 800; margin-top: 6px;" >Editar Dados</h3>
            </div>
          <button type="button" class="modal-close-x" onclick="forceCloseRegisterModal()" title="Fechar">
            <svg class="svg-icon" viewBox="0 0 24 24">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
          </div>
          <form action="" method="post" id="form-encarregado">
              @csrf
            <div class="form-group">
              <label class="form-label">Nome Completo do Encarregado</label>
              <input type="text" id="nome" name="name" class="form-control" placeholder="Ex: Sebastião Manuel Ngueve" required>
            </div>
            <div class="form-row-2">
                <div class="form-group">
                <label class="form-label">Telefone do Encarregado</label>
                <input type="tel" id="telefone" name="telefone" class="form-control" placeholder="+244 923 000 000" required>
              </div>
              <div class="form-group">
                <label class="form-label">Email de Acesso</label>
                <input type="email" id="email" name="email" class="form-control"  required>
              </div>
            </div>
            <div class="modal-actions-row">
              <button type="button" class="btn btn-outline" onclick="forceCloseRegisterModal()">Cancelar</button>
              <button type="submit" class="btn btn-primary">Salvar Dados</button>
            </div>
          </form>

    @endsection
</x-app-layout>
<script>
      let filterTimeout;

      function scheduleFilter() {
        clearTimeout(filterTimeout);
        filterTimeout = setTimeout(filter, 800);
      }

      function filter(){
        const telefone=document.getElementById('filtertelefone').value.trim();

        if(!telefone)return;

        const params=new URLSearchParams();
        if(telefone)params.append('telefone', telefone);
        window.location.href='/Encarregado?'+ params.toString();
      }

      function update(id,nome,email,telefone){
          document.getElementById('register-modal-backdrop').classList.remove('hidden');
        
           document.getElementById('modal-title').textContent=`Editando ${nome}`;

           document.getElementById('telefone').value=telefone;
           document.getElementById('nome').value=nome;
           document.getElementById('email').value=email;
      
         const formEditar=document.getElementById('form-encarregado');
            formEditar.action=`/Encarregado/${id}`;
            formEditar.method='post';

             let methodInput = formEditar.querySelector('input[name="_method"]');
        if (!methodInput) {
            methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            formEditar.appendChild(methodInput);
        }
        methodInput.value = 'PUT';
  
      }
</script>