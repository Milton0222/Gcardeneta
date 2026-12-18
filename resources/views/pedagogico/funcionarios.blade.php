<x-app-layout>
    @section('modulo-title')
    <h2 id="admin-section-title" class="header-page-title">Gestão de Funcionários & Docentes</h2>
    <p id="admin-section-sub" class="header-page-sub">Cadastro de professores, secretaria pedagógica e direção</p>
    @endsection

    @section('content')
    <div class="card-header">
        <div>
            <h3 class="card-title">Corpo Docente e Administrativo ({{$funcionarios->count()}})</h3>
            <p class="card-subtitle">Quadro de pessoal ativo do Colégio da Quibaúla</p>
        </div>
        <button type="button" class="btn btn-primary" onclick="openRegisterModal('funcionario')">
            + Registar Funcionário
        </button>
    </div>
    <div class="filters-bar">
        <div class="filter-item">
            <label for="flt-classe">Contacto</label>
            <input type="text" id="filtertelefone" class="filter-select" placeholder="informe seu contacto sem o codigo do pais" oninput="filter()">
        </div>
        <div class="filter-item">
            <label for="flt-turma">Tipo de Funcionário</label>
            <select id="filtertipo" class="filter-select" onchange="filter()">
                <option value="">--Clica para Selecionar--</option>
                <option value="Professor">Professor</option>
                <option value="Administrativo">Administrativo</option>
                <option value="all">Todos</option>
            </select>
        </div>
    </div>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Nome Completo</th>
                    <th>Tipo</th>
                    <th>Especialidade</th>
                    <th>Telefone</th>
                    <th>E-mail Institucional</th>
                    <th>Acções</th>
                </tr>
            </thead>
            <tbody>
                @forelse($funcionarios as $func)
                <tr>
                    <td><strong>{{$func->funcionario->name}}</strong></td>
                    <td><span class="badge badge-orange">{{$func->tipo}}</span></td>
                    <td>{{$func->especialidade}}</td>
                    <td>{{$func->telefone}}</td>
                    <td>{{$func->funcionario->email}}</td>
                    <td class="flex flex items-center gap-4">
                        <button form="" type="submit" onclick="update(@js($func))" class="btn btn-soft" title="Actualizar dados"><i aria-hidden="true" class="fa-solid fa-pen-to-square"></i></button>
                        @if(Auth::user()->isPedagogico)
                        <form method="POST" action="{{route('Funcionario.destroy',$func->id)}}" onsubmit="return confirm(`Tem a certeza que pretende apagar\n{{$func->funcionario->name}}:?`)">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline" title="Apagar Dados"> <i aria-hidden="true" class="fa-solid fa-trash-can"></i></button>
                        </form>
                        @endif

                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="items-center">Nenhum funcionario registado.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endsection

    @section('conteudo')

    <div class="modal-head">
        <div>
            <span class="badge badge-orange">Recursos Humanos • Tabela Funcionários</span>
            <h3 id="modal-title" style="font-size: 18px; font-weight: 800; margin-top: 6px;">Registar Funcionário / Docente</h3>
        </div>
        <button type="button" class="modal-close-x" onclick="forceCloseRegisterModal()" title="Fechar">
            <svg class="svg-icon" viewBox="0 0 24 24">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>
    <form action="{{route('Funcionario.store')}}" method="post" id="form-func">
        @csrf
        <div class="form-group">
            <label class="form-label">Nome Completo</label>
            <input type="text" id="name" name="name" class="form-control" placeholder="Ex: Prof. António Tchivela" required>
        </div>
        <div class="form-row-2">
            <div class="form-group">
                <label class="form-label">Tipo</label>
                <select id="tipo" name="tipo" class="form-control" required>
                    <option value="">--Clica para Selecionar--</option>
                    <option value="Professor">Professor</option>
                    <option value="Administrativo">Administrativo</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Especialidade</label>
                <input type="text" id="especialidade" name="especialidade" class="form-control" placeholder="Ex: História e Geografia" required>
            </div>
        </div>
        <div class="form-row-2">
            <div class="form-group">
                <label class="form-label">Telefone</label>
                <input type="tel" id="telefone" name="telefone" class="form-control" placeholder="+244 923 000 000" required>
            </div>
            <div class="form-group">
                <label class="form-label">E-mail Institucional</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="nome@colegioquibaula.ed.ao" required>
            </div>
        </div>
        <div class="form-group" id="cargo-group">
            <label class="form-label">Cargo/Perfil de Acesso</label>
            <select id="cargo" name="cargo" class="form-control" required>
                <option value="">--Clica para Selecionar--</option>
                <option value="Professor">Professor</option>
                <option value="Secretaria">Secretaria</option>
                <option value="Pedagogico">Director Pedagógico</option>
            </select>
        </div>
        <div class="modal-actions-row">
            <button type="button" class="btn btn-outline" onclick="forceCloseRegisterModal()">Cancelar</button>
            <button type="submit" class="btn btn-primary">Registar Funcionário</button>
        </div>
    </form>

    @endsection

</x-app-layout>
<script>
    function filter() {
    
  
        const telefone = document.getElementById('filtertelefone').value.trim();
        const tipo = document.getElementById('filtertipo').value.trim();
   
        if (!telefone && !tipo){
              return;
              }

        const params = new URLSearchParams();

        if (telefone) params.append('telefone', telefone);
        if (tipo) params.append('tipo', tipo);

        window.location.href = '/Funcionario?' + params.toString();
    }

    function update(func) {
        openRegisterModal('funcionario')
        document.getElementById('modal-title').textContent = `Editar ${func.funcionario.name}`
        document.getElementById('name').value = func.funcionario.name
        document.getElementById('email').value = func.funcionario.email
        document.getElementById('telefone').value = func.telefone
        document.getElementById('tipo').value = func.tipo
        document.getElementById('especialidade').value = func.especialidade


        const cargo = document.getElementById('cargo');
        cargo.required = false;
        /* const cargoGroup= document.getElementById('cargo-group');
         cargoGroup.style.display='none';*/

        //editar formulario
        const formEdit = document.getElementById('form-func');
        formEdit.action = `/Funcionario/${func.id}`;
        formEdit.method = 'post';

        let methodInput = formEdit.querySelector('input[name="_method"]');
        if (!methodInput) {
            methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            formEdit.appendChild(methodInput);
        }
        methodInput.value = 'PUT';

    }
</script>