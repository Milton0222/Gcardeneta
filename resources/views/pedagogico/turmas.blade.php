<x-app-layout>
    @section('modulo-title')
    <h2 id="admin-section-title" class="header-page-title">Gestão de Turmas (RF-1)</h2>
    <p id="admin-section-sub" class="header-page-sub">Organização das turmas, salas, turnos e coordenadores de turma</p>
    @endsection


    @section('content')
    <div class="card-header">
        <div>
            <h3 class="card-title">Turmas Registadas ({{$turmas->count()}})</h3>
            <p class="card-subtitle">7.ª, 8.ª e 9.ª Classes • Turnos Manhã e Tarde</p>
        </div>
        @if(Auth::user()->isPedagogico || Auth::user()->isSecretaria)
        <button type="button" class="btn btn-primary" onclick="openRegisterModal('turma')">
            + Registar Nova Turma
        </button>
        @endif
    </div>

    <div class="filters-bar">
        <div class="filter-item">
            <label for="flt-classe">Ano Lectivo</label>
            <select id="filterlectivo" class="filter-select" onchange="filter()">
                <option value="">--Clica para Selecionar--</option>
                @foreach($lectivos as $lectivo)
                <option value="{{$lectivo->id}}">{{$lectivo->designacao}}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-item">
            <label for="flt-turma">Turno</label>
            <select id="filterturno" class="filter-select" onchange="filter()">
                <option value="">--Clica para Selecionar--</option>
                <option value="Manhã">Manhã</option>
                <option value="Tarde">Tarde</option>
                <option value="Noite">Noite</option>
            </select>
        </div>
        <div class="filter-item">
            <label for="flt-turma">Classe</label>
            <select id="filterclasse" class="filter-select" onchange="filter()">
                <option value="">--Clica para Selecionar--</option>
                @foreach($classes as $classe)
                <option value="{{$classe->id}}">{{$classe->nome}}Classe</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Classe</th>
                    <th>Designação</th>
                    <th>Lectivo</th>
                    <th>Sala</th>
                    <th class="text-center">Capacidade</th>
                    <th>Coordenador de Turma</th>
                    <th>Acções</th>
                </tr>
            </thead>
            <tbody>
                @forelse($turmas as $turma)
                <tr>
                    <td><strong>{{$turma->classe->nome}} Classe</strong></td>
                    <td><span class="badge badge-orange">Turma {{$turma->designacao}}/{{$turma->turno}}</td>
                    <td>{{$turma->lectivo->designacao}}</td>
                    <td>{{$turma->n_sala}}</td>
                    <td class="text-center">{{$turma->qtd_aluno}} alunos</td>
                    <td><strong>{{$turma->cordenador->funcionario->name}}</strong></td>
                    <td class="flex flex items-center gap-4">
                        <button onclick="return window.location.href=`{{route('Turma.show', $turma->id)}}`" type="button" title="Ficha pedagógica" class="rounded p-1 text-gray-600 hover:bg-gray-100">
                            <i aria-hidden="true" class="fa-solid fa-eye"></i>
                        </button>
                        @if(Auth::user()->isPedagogico || Auth::user()->isSecretaria)
                        <button form="" type="submit" onclick="update(@js($turma))" class="btn btn-soft" title="Actualizar dados"><i aria-hidden="true" class="fa-solid fa-pen-to-square"></i></button>
                        @endif
                        @if(Auth::user()->isPedagogico)
                        <form method="POST" action="{{route('Turma.destroy',$turma->id)}}" onsubmit="return confirm(`Tem a certeza que pretende apagar\n{{$turma->designacao}}:?`)">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline" title="Apagar Dados"> <i aria-hidden="true" class="fa-solid fa-trash-can"></i></button>
                        </form>
                        @endif

                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">Nenhuma turma registada no sistema, consultar pedagogico.</td>
                </tr>
                @endforelse

            </tbody>
        </table>
    </div>

    @endsection


    @if(Auth::user()->isPedagogico || Auth::user()->isSecretaria)
    @section('conteudo')
    <!--Modal register-->
    <div class="modal-head">
        <div>
            <span class="badge badge-orange">Secretaria Pedagógica • RF-1</span>
            <h3 id="modal-title" style="font-size: 18px; font-weight: 800; margin-top: 6px;">Registar Nova Turma</h3>
        </div>
        <button type="button" class="modal-close-x" onclick="forceCloseRegisterModal()" title="Fechar">
            <svg class="svg-icon" viewBox="0 0 24 24">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>
    <form id="form-turma" action="{{route('Turma.store')}}" method="post">
        @csrf
        <div class="form-group">
            <label class="form-label">Ano Lectivo</label>
            <select id="lectivo_id" name="lectivo_id" class="form-control" required>
                <option value="">--Clica para Selecionar--</option>
                @foreach($lectivos as $lectivo)
                <option value="{{$lectivo->id}}">{{$lectivo->designacao}}</option>
                @endforeach
            </select>
        </div>
        <div class="form-row-2">
            <div class="form-group">
                <label class="form-label">Classes</label>
                <select id="classe_id" name="classe_id" class="form-control" required>
                    <option value="">--Clica para Selecionar--</option>
                    @foreach($classes as $classe)
                    <option value="{{$classe->id}}">{{$classe->nome}}Classe</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Designação da Turma</label>
                <input type="text" id="designacao" name="designacao" class="form-control" placeholder="Ex: Turma C" required>
            </div>
        </div>
        <div class="form-row-2">
            <div class="form-group">
                <label class="form-label">Turno</label>
                <select id="turno" name="turno" class="form-control" required>
                    <option value="">--Clica para Selecionar--</option>
                    <option value="Manhã">Manhã</option>
                    <option value="Tarde">Tarde</option>
                    <option value="Noite">Noite</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Sala de Aula</label>
                <input type="number" id="n_sala" name="n_sala" class="form-control" placeholder="Ex: Sala 07" required>
            </div>
        </div>
        <div class="form-row-2">
            <div class="form-group">
                <label class="form-label">Capacidade (Alunos)</label>
                <input type="number" id="qtd_aluno" name="qtd_aluno" class="form-control" value="45" min="15" max="65" required>
            </div>
            <div class="form-group">
                <label class="form-label">Coordenador de Turma</label>
                <select id="cordenador_id" name="cordenador_id" class="form-control" required>
                    <option value="">--Clicar para Selecionar--</option>
                    @foreach($funcionarios as $func)
                    <option value="{{$func->id}}">{{$func->funcionario->name}}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="modal-actions-row">
            <button type="button" class="btn btn-outline" onclick="forceCloseRegisterModal()">Cancelar</button>
            <button type="submit" class="btn btn-primary">Guardar Turma</button>
        </div>
    </form>
    @endsection
    @endif

</x-app-layout>
<script>
    function filter() {
        const turno = document.getElementById('filterturno').value.trim();
        const lectivo = document.getElementById('filterlectivo').value.trim();
        const classe = document.getElementById('filterclasse').value.trim();


        if (!turno && !lectivo && !classe) return;

        const params = new URLSearchParams();
        if (turno) params.append('turno', turno);
        if (lectivo) params.append('lectivo', lectivo);
        if (classe) params.append('classe', classe);

        window.location.href = '/Turma?' + params.toString();

    }

    function update(turma) {
        openRegisterModal('turma')
        document.getElementById('modal-title').textContent = `Editar dados da Turma ${turma.designacao}`;
        document.getElementById('designacao').value = turma.designacao;
        document.getElementById('lectivo_id').value = turma.lectivo_id;
        document.getElementById('classe_id').value = turma.classe_id;
        document.getElementById('n_sala').value = turma.n_sala;
        document.getElementById('qtd_aluno').value = turma.qtd_aluno;
        document.getElementById('turno').value = turma.turno;
        document.getElementById('cordenador_id').value = turma.cordenador_id;


        const formEditar = document.getElementById('form-turma');
        formEditar.method = 'post';
        formEditar.action = `/Turma/${turma.id}`;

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