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
                        <button form="" type="submit" class="btn btn-soft" title="Actualizar dados"><i aria-hidden="true" class="fa-solid fa-pen-to-square"></i></button>
                        <form method="POST" action="" onsubmit="return confirm(`Tem a certeza que pretende apagar\n{{$func->funcionario->name}}:?`)">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline" title="Apagar Dados"> <i aria-hidden="true" class="fa-solid fa-trash-can"></i></button>
                        </form>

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
            <h3 style="font-size: 18px; font-weight: 800; margin-top: 6px;">Registar Funcionário / Docente</h3>
        </div>
        <button type="button" class="modal-close-x" onclick="forceCloseRegisterModal()" title="Fechar">
            <svg class="svg-icon" viewBox="0 0 24 24">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>
    <form action="{{route('Funcionario.store')}}" method="post">
        @csrf
        <div class="form-group">
            <label class="form-label">Nome Completo</label>
            <input type="text" id="m-func-nome" name="name" class="form-control" placeholder="Ex: Prof. António Tchivela" required>
        </div>
        <div class="form-row-2">
            <div class="form-group">
                <label class="form-label">Tipo</label>
                <select id="m-func-tipo" name="tipo" class="form-control" required>
                    <option value="">--Clica para Selecionar--</option>
                    <option value="Professor">Professor</option>
                    <option value="Administrativo">Administrativo</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Especialidade</label>
                <input type="text" id="m-func-esp" name="especialidade" class="form-control" placeholder="Ex: História e Geografia" required>
            </div>
        </div>
        <div class="form-row-2">
            <div class="form-group">
                <label class="form-label">Telefone</label>
                <input type="tel" id="m-func-tel" name="telefone" class="form-control" placeholder="+244 923 000 000" required>
            </div>
            <div class="form-group">
                <label class="form-label">E-mail Institucional</label>
                <input type="email" id="m-func-email" name="email" class="form-control" placeholder="nome@colegioquibaula.ed.ao" required>
            </div>
        </div>
        <div class="form-group">
                <label class="form-label">Cargo/Perfil de Acesso</label>
                <select id="m-func-tipo" name="cargo" class="form-control" required>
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