<x-app-layout>
    @section('modulo-title')
    <h2 id="admin-section-title" class="header-page-title">Gestão de Disciplinas (RF-2)</h2>
    <p id="admin-section-sub" class="header-page-sub">Matriz curricular e alocação de docentes</p>
    @endsection

    @section('content')
    <div class="card-header">
        <div>
            <h3 class="card-title">Disciplinas & Alocação Docente ({{$disciplinas->count()}})</h3>
            <p class="card-subtitle">Plano de estudos emanado pelo Ministério da Educação</p>
        </div>
        <button type="button" class="btn btn-primary" onclick="openRegisterModal()">
            + Registar Nova Disciplina
        </button>
    </div>
    <div class="filters-bar">
        <div class="filter-item">
            <label for="flt-classe">Nome da Disciplina</label>
            <input type="text" id="filternome" class="filter-select" placeholder="informe uma plavra chava da disciplina" oninput="filter()">
        </div>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Disciplina</th>
                    <th class="text-center">Carga Horária</th>
                    <th>Acções</th>
                </tr>
            </thead>
            <tbody>
                @forelse($disciplinas as $disciplina)
                <tr>
                    <td><strong>{{$disciplina->nome}}</strong></td>
                    <td><span class="badge badge-orange">{{$disciplina->carga_horaria}}</span></td>
                    <td class="flex flex items-center gap-4">
                        <button onclick="return window.location.href=`{{route('Disciplina.show', $disciplina->id)}}`" type="button" title="Atribuições pedagógica" class="rounded p-1 text-gray-600 hover:bg-gray-100">
                            <i aria-hidden="true" class="fa-solid fa-eye"></i>
                        </button>
                        <button form="" type="submit" onclick="update(@js($disciplina))" class="btn btn-soft" title="Actualizar dados"><i aria-hidden="true" class="fa-solid fa-pen-to-square"></i></button>
                        @if(Auth::user()->isPedagogico)
                        <form method="POST" action="{{route('Disciplina.destroy',$disciplina->id)}}" onsubmit="return confirm(`Tem a certeza que pretende apagar\n{{$disciplina->nome}}:?`)">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline" title="Apagar Dados"> <i aria-hidden="true" class="fa-solid fa-trash-can"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3">Nemuma disciplina registada no sistema, consultar pedagogico.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endsection

    @section('conteudo')
    <div class="modal-head">
        <div>
            <span class="badge badge-orange">Matriz Curricular MED • RF-2</span>
            <h3 id="modal-title" style="font-size: 18px; font-weight: 800; margin-top: 6px;">Registar Disciplina</h3>
        </div>
        <button type="button" class="modal-close-x" onclick="forceCloseRegisterModal()" title="Fechar">
            <svg class="svg-icon" viewBox="0 0 24 24">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>
    <form id="form-disciplina" action="{{route('Disciplina.store')}}" method="post">
        @csrf
        <div class="form-row-2">
            <div class="form-group">
                <label class="form-label">Nome da Disciplina</label>
                <input type="text" id="nome" name="nome" class="form-control" placeholder="Ex: Empreendedorismo" required>
            </div>
            <div class="form-group">
                <label class="form-label">Carga Horária Semanal (h)</label>
                <input type="number" id="carga_horaria" name="carga_horaria" class="form-control" value="120" required>
            </div>
        </div>

        <div class="modal-actions-row">
            <button type="button" class="btn btn-outline" onclick="forceCloseRegisterModal()">Cancelar</button>
            <button type="submit" class="btn btn-primary">Guardar Disciplina</button>
        </div>
    </form>

    @endsection
</x-app-layout>
<script>
    function filter() {
        const nome = document.getElementById('filternome').value.trim();

        if (!nome) return;
        const params = new URLSearchParams();

        if (nome) params.append('nome', nome);
        window.location.href = '/Disciplina?' + params.toString();
    }

    function update(disciplina) {
        openRegisterModal()
        document.getElementById('modal-title').textContent = `Editar dados da disciplina: ${disciplina.nome}`

        document.getElementById('nome').value = disciplina.nome
        document.getElementById('carga_horaria').value = disciplina.carga_horaria

        const formEditar = document.getElementById('form-disciplina')
        formEditar.method = 'post'
        formEditar.action = `/Disciplina/${disciplina.id}`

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