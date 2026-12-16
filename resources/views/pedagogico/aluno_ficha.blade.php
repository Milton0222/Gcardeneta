<x-app-layout>
  @section('modulo-title')
    <h2 id="admin-section-title" class="header-page-title">Ficha do Aluno e Histórico Pedagógico (RF-3)</h2>
    <p id="admin-section-sub" class="header-page-sub">Consulta dos dados pessoais, contactos, parentes e matrícula académica.</p>
  @endsection

  @section('content')
    @php
      $idade = \Carbon\Carbon::parse($aluno->data_nascimento)->age;
      $matriculasPendentes = $aluno->matriculas->where('estado', 'Pendente');
    @endphp

    <div class="card-header">
      <div>
        <h3 class="card-title">{{ $aluno->perfilAluno->name }}</h3>
        <p class="card-subtitle">
          {{ $aluno->genero === 'M' ? 'Masculino' : 'Feminino' }} ·
          {{ $idade }} anos ·
          Estado: {{ $aluno->estado }}
        </p>
      </div>
      <a href="{{ route('Aluno.index') }}" class="btn btn-outline">
        <i aria-hidden="true" class="fa-solid fa-arrow-left"></i> Voltar aos alunos
      </a>
    </div>

    <div class="filters-bar" style="grid-template-columns: repeat(auto-fit, minmax(130px, 1fr));">
      <button type="button" class="btn btn-primary" data-aluno-tab="dados-aluno" aria-pressed="true">
        Dados do aluno
      </button>
      <button type="button" class="btn btn-outline" data-aluno-tab="historico-academico" aria-pressed="false">
        Histórico académico
      </button>
    </div>

    <section id="dados-aluno" data-aluno-panel>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px;">
        <article class="card-box">
          <h3 class="card-title">Dados pessoais</h3>
          <p class="card-subtitle">Identificação e nascimento do aluno</p>
         
          <dl style="display:flex;gap:10px;margin-top:10px;">
             @if($fotoMatricula)
            <img
              src="{{ asset('assetes/arquivos/' . $fotoMatricula->foto) }}"
              alt="Foto tipo passe de {{ $aluno->perfilAluno->name }}"
              style="display:block;width:90px;height:90px;object-fit:cover;margin:10px 0;border-radius:50%;border:1px solid var(--border-color);"
            >
          @else
            <p class="card-subtitle" style="margin-top:18px;">Nenhuma foto foi carregada para este aluno.</p>
          @endif
            <div><dt style="font-size:11px;color:var(--text-muted);text-transform:uppercase;">Nome completo</dt><dd>{{ $aluno->perfilAluno->name }}</dd></div>
            <div><dt style="font-size:11px;color:var(--text-muted);text-transform:uppercase;">Género</dt><dd>{{ $aluno->genero === 'M' ? 'Masculino' : 'Feminino' }}</dd></div>
          </dl>
           <div><dt style="font-size:11px;color:var(--text-muted);text-transform:uppercase;">Data de nascimento</dt><dd>{{ \Carbon\Carbon::parse($aluno->data_nascimento)->format('d/m/Y') }} ({{ $idade }} anos)</dd></div>
           <div><dt style="font-size:11px;color:var(--text-muted);text-transform:uppercase;">Nº de Identificação</dt><dd>{{ $aluno->itentidade ?: 'Não informado' }}</dd></div>
            <div><dt style="font-size:11px;color:var(--text-muted);text-transform:uppercase;">Data de emissão</dt><dd>{{ $aluno->data_emissao ? \Carbon\Carbon::parse($aluno->data_emissao)->format('d/m/Y') : 'Não informada' }}</dd></div>
        </article>

        <article class="card-box">
          <h3 class="card-title">Dados de contacto</h3>
          <p class="card-subtitle">Dados do aluno e do encarregado</p>
          <dl style="display:grid;gap:12px;margin-top:18px;">
            <div><dt style="font-size:11px;color:var(--text-muted);text-transform:uppercase;">Email do aluno</dt><dd>{{ $aluno->perfilAluno->email }}</dd></div>
            <div><dt style="font-size:11px;color:var(--text-muted);text-transform:uppercase;">Encarregado</dt><dd>{{ $aluno->encarregado->perfilEncarregado->name }}</dd></div>
            <div><dt style="font-size:11px;color:var(--text-muted);text-transform:uppercase;">Email do encarregado</dt><dd>{{ $aluno->encarregado->perfilEncarregado->email }}</dd></div>
            <div><dt style="font-size:11px;color:var(--text-muted);text-transform:uppercase;">Telefone</dt><dd>{{ $aluno->encarregado->telefone }}</dd></div>
          </dl>
        </article>

        <article class="card-box">
          <h3 class="card-title">Dados dos parentes</h3>
          <p class="card-subtitle">Filiação e parentesco do encarregado</p>
          <dl style="display:grid;gap:12px;margin-top:18px;">
            <div><dt style="font-size:11px;color:var(--text-muted);text-transform:uppercase;">Nome do pai</dt><dd>{{ $aluno->nome_pai }}</dd></div>
            <div><dt style="font-size:11px;color:var(--text-muted);text-transform:uppercase;">Nome da mãe</dt><dd>{{ $aluno->nome_mae }}</dd></div>
            <div><dt style="font-size:11px;color:var(--text-muted);text-transform:uppercase;">Parentesco do encarregado</dt><dd>{{ $aluno->encarregado->parentesco ?: 'Não informado' }}</dd></div>
          </dl>
        </article>
      </div>

      <section class="card-box" style="margin-top:16px;">
        <div class="card-header">
          <div>
            <h3 class="card-title">Matrícula e turma</h3>
            <p class="card-subtitle">Confirme matrículas pendentes ou adicione o aluno a uma turma.</p>
          </div>
        </div>

        @forelse($matriculasPendentes as $matricula)
          <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;padding:12px;border:1px solid var(--border-color);border-radius:var(--radius-md);margin-bottom:12px;">
            <div>
              <strong>{{ $matricula->turma->designacao }}</strong>
              <p class="card-subtitle">
                {{ $matricula->turma->classe->nome ?? 'Classe não informada' }} ·
                {{ $matricula->turma->lectivo->designacao ?? 'Ano lectivo não informado' }} ·
                {{ $matricula->turma->turno }}
              </p>
              <small>Código: {{ $matricula->cogigo_matricula }}</small>
            </div>
            <form method="POST" action="{{ route('Aluno.matricula.confirm', [$aluno->id, $matricula->id]) }}" onsubmit="return confirm('Confirmar esta matrícula?')">
              @csrf
              @method('PATCH')
              <button type="submit" class="btn btn-primary">Confirmar matrícula</button>
            </form>
          </div>
        @empty
          <p class="card-subtitle" style="margin-bottom:14px;">Não há matrículas pendentes para confirmação.</p>
        @endforelse

        <form method="POST" action="{{ route('Aluno.matricula.store', $aluno->id) }}" style="margin-top:16px;">
          @csrf
          <div class="form-row-2">
            <div class="form-group">
              <label for="turma_id" class="form-label">Adicionar a uma turma</label>
              <select id="turma_id" name="turma_id" class="form-control" required>
                <option value="">-- Selecionar turma --</option>
                @foreach($turmas as $turma)
                  <option value="{{ $turma->id }}">
                    {{ $turma->designacao }} · {{ $turma->classe->nome ?? 'Classe não informada' }} ·
                    {{ $turma->lectivo->designacao ?? 'Ano lectivo não informado' }} · {{ $turma->turno }}
                  </option>
                @endforeach
              </select>
            </div>
            <div style="display:flex;align-items:center;">
              <button type="submit" class="btn btn-primary">Adicionar matrícula</button>
            </div>
          </div>
        </form>
      </section>
    </section>

    <section id="historico-academico" data-aluno-panel hidden>
      <div class="card-box">
        <div class="card-header">
          <div>
            <h3 class="card-title">Histórico académico</h3>
            <p class="card-subtitle">Matrículas do aluno por turma e ano lectivo.</p>
          </div>
        </div>
        <div class="table-responsive">
          <table>
            <thead>
              <tr>
                <th>Código</th>
                <th>Ano lectivo</th>
                <th>Classe</th>
                <th>Turma</th>
                <th>Turno</th>
                <th>Estado</th>
              </tr>
            </thead>
            <tbody>
              @forelse($aluno->matriculas as $matricula)
                <tr>
                  <td>{{ $matricula->cogigo_matricula }}</td>
                  <td>{{ $matricula->turma->lectivo->designacao ?? 'Não informado' }}</td>
                  <td>{{ $matricula->turma->classe->nome ?? 'Não informada' }}</td>
                  <td>{{ $matricula->turma->designacao }}</td>
                  <td>{{ $matricula->turma->turno }}</td>
                  <td>
                    <span class="badge {{ $matricula->estado === 'Pendente' ? 'badge-warning' : 'badge-success' }}">
                      {{ $matricula->estado === 'Retido' ? 'Confirmada' : $matricula->estado }}
                    </span>
                  </td>
                </tr>
              @empty
                <tr><td colspan="6">Nenhuma matrícula registada.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <script>
      (() => {
        const tabs = document.querySelectorAll('[data-aluno-tab]');
        const panels = document.querySelectorAll('[data-aluno-panel]');

        const activateTab = (tab) => {
          tabs.forEach((item) => {
            const active = item === tab;
            item.setAttribute('aria-pressed', active);
            item.classList.toggle('btn-primary', active);
            item.classList.toggle('btn-outline', !active);
          });

          panels.forEach((panel) => {
            panel.hidden = panel.id !== tab.dataset.alunoTab;
          });
        };

        tabs.forEach((tab) => tab.addEventListener('click', () => activateTab(tab)));
        activateTab(tabs[0]);
      })();
    </script>
  @endsection
</x-app-layout>