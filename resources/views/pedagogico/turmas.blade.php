<x-app-layout>
    @section('modulo-title')
    <h2 id="admin-section-title" class="header-page-title">Gestão de Turmas (RF-1)</h2>
    <p id="admin-section-sub" class="header-page-sub">Organização das turmas, salas, turnos e coordenadores de turma</p>
    @endsection

    @section('content')
    <div class="card-header">
        <div>
            <h3 class="card-title">Turmas Registadas (${turmasData.length})</h3>
            <p class="card-subtitle">7.ª, 8.ª e 9.ª Classes • Turnos Manhã e Tarde</p>
        </div>
        <button type="button" class="btn btn-primary" onclick="openRegisterModal('turma')">
            + Registar Nova Turma
        </button>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Classe</th>
                    <th>Designação</th>
                    <th>Turno</th>
                    <th>Sala</th>
                    <th class="text-center">Capacidade</th>
                    <th>Coordenador de Turma</th>
                </tr>
            </thead>
            <tbody>

                <tr>
                    <td><strong>${t.classe}</strong></td>
                    <td><span class="badge badge-orange">${t.designacao}</span></td>
                    <td>${t.turno}</td>
                    <td>${t.sala}</td>
                    <td class="text-center">${t.qtd} alunos</td>
                    <td><strong>${t.coordenador}</strong></td>
                </tr>

            </tbody>
        </table>
    </div>

    @endsection


    @section('conteudo')
<!--Modal register-->
    <div class="modal-head">
        <div>
            <span class="badge badge-orange">Secretaria Pedagógica • RF-1</span>
            <h3 style="font-size: 18px; font-weight: 800; margin-top: 6px;">Registar Nova Turma</h3>
        </div>
        <button type="button" class="modal-close-x" onclick="forceCloseRegisterModal()" title="Fechar">
            <svg class="svg-icon" viewBox="0 0 24 24">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>
    <form onsubmit="saveTurmaModal(event)" method="post">
        @csrf
        <div class="form-group">
                <label class="form-label">Ano Lectivo</label>
                <select id="m-ano-lectivo" name="lectivo_id" class="form-control" required>
                    <option value="">--Clica para Selecionar--</option>
                    @foreach($lectivos as $lectivo)
                      <option value="{{$lectivo->id}}">{{$lectivo->designacao}}</option>
                    @endforeach
                </select>
            </div>
        <div class="form-row-2">
            <div class="form-group">
                <label class="form-label">Classes</label>
                <select id="m-turma-classe" name="classe_id" class="form-control" required>
                    <option value="">--Clica para Selecionar--</option>
                    @foreach($classes as $classe)
                      <option value="{{$classe->id}}">{{$classe->nome}}Classe</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Designação da Turma</label>
                <input type="text" id="m-turma-desig" name="designacao" class="form-control" placeholder="Ex: Turma C" required>
            </div>
        </div>
        <div class="form-row-2">
            <div class="form-group">
                <label class="form-label">Turno</label>
                <select id="m-turma-turno" name="turno" class="form-control" required>
                    <option value="">--Clica para Selecionar--</option>
                    <option value="Manhã">Manhã</option>
                    <option value="Tarde">Tarde</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Sala de Aula</label>
                <input type="number" id="m-turma-sala" name="n_sala" class="form-control" placeholder="Ex: Sala 07" required>
            </div>
        </div>
        <div class="form-row-2">
            <div class="form-group">
                <label class="form-label">Capacidade (Alunos)</label>
                <input type="number" id="m-turma-qtd" name="qtd_aluno" class="form-control" value="45" min="15" max="65" required>
            </div>
            <div class="form-group">
                <label class="form-label">Coordenador de Turma</label>
                <select id="m-turma-coord" name="cordenador_id" class="form-control" required>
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

</x-app-layout>