<x-app-layout>

  @section('modulo-title')
  <h2 id="admin-section-title" class="header-page-title">Gestão de Alunos & Matrículas (RF-3)</h2>
  <p id="admin-section-sub" class="header-page-sub">Inscrição de alunos, vínculo familiar e estado académico.</p>
  @endsection

  @section('content')
  @if (session('error'))
  <div class="card-box" role="alert">{{ session('error') }}</div>
  @endif

  @if ($errors->any())
  <div class="card-box" role="alert">
    <strong>Não foi possível guardar os dados:</strong>
    <ul>
      @foreach ($errors->all() as $error)
      <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
  @endif

  <div class="card-header">
    <div>
      <h3 class="card-title">Fichas de Matrícula de Alunos ({{$alunos->count()}})</h3>
      <p class="card-subtitle">Registo nominal e encarregados de educação vinculados</p>
    </div>
    <button type="button" class="btn btn-primary" onclick="openRegisterModal()">
      + Registar Novo Aluno
    </button>
  </div>
  <div class="filters-bar">
    <div class="filter-item">
      <label for="flt-classe">Identidade ou Nª de Inscrição</label>
      <input type="text" id="filteridentidade" class="filter-select" placeholder="informe o nº de bi ou id de cadastro" oninput="filter()">
    </div>
    <div class="filter-item">
      <label for="flt-turma">Encarregado</label>
      <select id="filterencarregado" class="filter-select" onchange="filter()">
        <option value="">--Clica para Selecionar--</option>
        @foreach($encarregados as $encare)
        <option value="{{$encare->id}}">{{$encare->perfilEncarregado->name}}-#{{$encare->telefone}}</option>
        @endforeach
      </select>
    </div>
  </div>
  <div class="table-responsive">
    <table>
      <thead>
        <tr>
          <th>Nome Completo</th>
          <th>Género</th>
          <th>Idade</th>
          <th>Encarregado</th>
          <th>Contacto do Encarregado</th>
          <th>Estado</th>
          <th>Acções</th>
        </tr>
      </thead>
      <tbody>
        @forelse($alunos as $aluno)
        @php
        $data_nas=explode('-',$aluno->data_nascimento);
        $idade=date('Y')-$data_nas[0];

        @endphp
        <tr>
          <td><strong>{{$aluno->perfilAluno->name}}</strong></td>
          <td>{{$aluno->genero}}</td>
          <td><span class="badge badge-orange">{{$idade}}</span></td>
          <td>{{$aluno->encarregado->perfilEncarregado->name}} <small style="color:var(--text-muted);">({{$aluno->encarregado->parentesco}})</small></td>
          <td>{{$aluno->encarregado->telefone}}</td>
          <td><span class="badge {{$aluno->estado === 'Retido' ? 'badge-success' : 'badge-warning'}}">{{$aluno->estado}}</span></td>
          <td class="flex flex items-center gap-4">
            <button onclick="return window.location.href=`{{route('Aluno.show', $aluno->id)}}`" type="button"  title="Ficha técnica" class="rounded p-1 text-gray-600 hover:bg-gray-100">
              <i aria-hidden="true" class="fa-solid fa-eye"></i>
            </button>
            <button form="" type="submit" onclick="update('{{$aluno->id}}','{{$aluno->perfilAluno->name}}','{{$aluno->perfilAluno->email}}',
            '{{$aluno->genero}}','{{$aluno->data_nascimento}}',
            '{{$aluno->itentidade}}','{{$aluno->data_emissao}}',
            '{{$aluno->nome_pai}}',
            '{{$aluno->nome_mae}}')" class="btn btn-soft" title="Actualizar dados"><i aria-hidden="true" class="fa-solid fa-pen-to-square"></i></button>
            <form method="POST" action="{{route('Aluno.destroy',$aluno->id)}}" onsubmit="return confirm(`Tem a certeza que pretende apagar\n{{$aluno->perfilAluno->name}}:?`)">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-outline" title="Apagar Dados"> <i aria-hidden="true" class="fa-solid fa-trash-can"></i></button>
            </form>

          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6">Nenhum Aluno Registado!.</td>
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
      <h3 id="modal-title" style="font-size: 18px; font-weight: 800; margin-top: 6px;">Registar Aluno & Encarregado</h3>
    </div>
    <button type="button" class="modal-close-x" onclick="forceCloseRegisterModal()" title="Fechar">
      <svg class="svg-icon" viewBox="0 0 24 24">
        <line x1="18" y1="6" x2="6" y2="18" />
        <line x1="6" y1="6" x2="18" y2="18" />
      </svg>
    </button>
  </div>
  <form id="form-aluno" action="{{route('Aluno.store')}}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="form-group">
      <label class="form-label">Nome Completo do Aluno</label>
      <input type="text" id="nome" name="name" class="form-control" placeholder="Ex: Sebastião Manuel Ngueve" required>
    </div>
    <div class="form-row-2">
      <div class="form-group">
        <label class="form-label">Género</label>
        <select id="genero" name="genero" class="form-control" required>
          <option value="">--Selecionar--</option>
          <option value="M">Masculino</option>
          <option value="F">Feminino</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Data de Nascimento</label>
        <input type="date" id="data_nascimento" name="data_nascimento" class="form-control" value="2012-05-10" required>
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Email do Aluno</label>
      <input type="email" id="email" name="email" class="form-control" placeholder="Ex: Sebastião Manuel Ngueve" required>
    </div>
    <div class="form-row-2">
      <div class="form-group">
        <label class="form-label">Nº BI</label>
        <input type="text" minlength="10" maxlength="14" id="itentidade" name="itentidade" class="form-control">
      </div>
      <div class="form-group">
        <label class="form-label">Data de emissão</label>
        <input type="date" id="data_emissao" name="data_emissao" class="form-control">
      </div>
    </div>

    <div class="form-row-2">
      <div class="form-group">
        <label class="form-label">Nome do Pai</label>
        <input type="text" id="nome_pai" name="nome_pai" class="form-control" required>
      </div>
      <div class="form-group">
        <label class="form-label">Nome da Mãe</label>
        <input type="text" id="nome_mae" name="nome_mae" class="form-control" required>
      </div>
    </div>

    <div id="outros">

      <hr class="mb-10" style="margin-bottom: 10px;">
      <div class="form-row-2">
        <div class="form-group">
          <label class="form-label">Turma de Alocação</label>
          <select id="turma_id" name="turma_id" class="form-control">
            <option value="">--Selecionar</option>
            @foreach($turmas as $turma)
            <option value="{{$turma->id}}">{{$turma->designacao}}-#{{$turma->turno}}-#{{$turma->classe->nome}}Classe</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Foto Tipo Passe</label>
          <input type="file" name="foto" id="foto" accept=".jpg" class="form-control">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Dados do Encarregado</label>
        <select id="opcao" name="opcao" class="form-control" onchange="verificar()">
          <option value="">--Selecionar--</option>
          <option value="2">Selecionar Encarregado</option>
          <option value="1">Cadastrar Encarregado</option>
        </select>
      </div>

      <hr class="mb-10" style="margin-bottom: 10px;">
      <div id="encarregado-div">

        <div class="form-group">
          <label class="form-label">Nome do Encarregado de Educação</label>
          <input type="text" id="nome_encarregado" name="nome_encarregado" class="form-control" placeholder="Ex: Sr. Domingos Ngueve">
        </div>
        <div class="form-row-2">
          <div class="form-group">
            <label class="form-label">Parentesco</label>
            <select id="parentesco" name="parentesco" class="form-control">
              <option value="">--Selecionar--</option>
              <option value="Pai">Pai</option>
              <option value="Mãe">Mãe</option>
              <option value="Tutor / Tio(a)">Tutor / Tio(a)</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Telefone do Encarregado</label>
            <input type="tel" id="telefone" name="telefone" class="form-control" placeholder="+244 923 000 000">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Email do Encarregado</label>
          <input type="email" id="email_encarregado" name="email_encarregado" class="form-control">
        </div>
      </div>
      <div id="parentesco-div">

        <div class="form-row-2">
          <div class="form-group">
            <label class="form-label">Parentesco</label>
            <select id="parentesco1" name="parentesco1" class="form-control">
              <option value="">--Selecionar--</option>
              <option value="Pai">Pai</option>
              <option value="Mãe">Mãe</option>
              <option value="Tutor / Tio(a)">Tutor / Tio(a)</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Encarregado</label>
            <select id="encarregado_id" name="encarregado_id" class="form-control">
              <option value="">--Selecionar--</option>
              @foreach($encarregados as $encare)
              <option value="{{$encare->id}}">{{$encare->perfilEncarregado->name}}-#{{$encare->telefone}}</option>
              @endforeach
            </select>
          </div>
        </div>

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
  const div_encarregado = document.getElementById('encarregado-div');
  const div_parentesco = document.getElementById('parentesco-div');

  //desabilitar

  div_encarregado.style.display = 'none';
  div_parentesco.style.display = 'none';

  function verificar() {
    const opcao1 = document.getElementById('opcao').value;



    if (opcao1 == 1) {
      div_encarregado.style.display = 'block';
      div_parentesco.style.display = 'none';
    }
    if (opcao1 == 2) {
      div_encarregado.style.display = 'none';
      div_parentesco.style.display = 'block';
    }
  }

  function update(id, name, email, genero, nascimento, itentidade, data_emissao, nome_pai, nome_mae) {
    openRegisterModal();

    //ocultar os campos de matricula e de encarregado
    const outros_dados = document.getElementById('outros');
    outros_dados.style.display = 'none';

    //exibir dados pessoas no formulario
    document.getElementById('modal-title').textContent = `Editar dados do Aluno: ${name}`;
    document.getElementById('nome').value = name;
    document.getElementById('email').value = email;
    document.getElementById('genero').value = genero;
    document.getElementById('nome_pai').value = nome_pai;
    document.getElementById('nome_mae').value = nome_mae;
    document.getElementById('data_nascimento').value = nascimento;
    document.getElementById('data_emissao').value = data_emissao;
    document.getElementById('itentidade').value = itentidade;

    //modificar formulario
    const formEditar = document.getElementById('form-aluno');
    formEditar.method = 'post';
    formEditar.action = `/Aluno/${id}`


    let methodInput = formEditar.querySelector('input[name="_method"]');
    if (!methodInput) {
      methodInput = document.createElement('input');
      methodInput.type = 'hidden';
      methodInput.name = '_method';
      formEditar.appendChild(methodInput);
    }
    methodInput.value = 'PUT';
  }

  function filter() {
    const identidade = document.getElementById('filteridentidade').value.trim();
    const encarregado = document.getElementById('filterencarregado').value.trim();

    if (!identidade && !encarregado) return;

    const params = new URLSearchParams();
    if (identidade) params.append('identidade', identidade);
    if (encarregado) params.append('encarregado', encarregado);
    window.location.href = '/Aluno?' + params.toString();
  }
</script>