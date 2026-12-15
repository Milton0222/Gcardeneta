<x-app-layout>
    @section('modulo-title')
        <h2 id="admin-section-title" class="header-page-title">Ficha Pedagógica da Turma (RF-1)</h2>
        <p id="admin-section-sub" class="header-page-sub">Lista nominal, marcação de presenças e registo de avaliações e provas.</p>
    @endsection

    @section('content')
        @php
            $matriculasAtivas = $turma->matriculas->where('estado', 'Retido');
        @endphp

        <div class="card-header">
            <div>
                <h3 class="card-title">Turma {{ $turma->designacao }} · {{ $turma->classe->nome }} Classe</h3>
                <p class="card-subtitle">{{ $turma->lectivo->designacao }} · Turno {{ $turma->turno }}</p>
            </div>
            <a href="{{ route('Turma.index') }}" class="btn btn-outline">
                <i aria-hidden="true" class="fa-solid fa-arrow-left"></i> Voltar às turmas
            </a>
        </div>

        @if($errors->any())
            <div class="card-box" style="margin-bottom:16px;border-color:#dc2626;">
                <strong>Não foi possível guardar os dados.</strong>
                <ul style="margin-top:8px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="card-box" aria-labelledby="dados-turma-titulo">
            <h3 id="dados-turma-titulo" class="card-title">Dados da turma</h3>
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;margin-top:18px;">
                <div>
                    <span style="font-size:11px;color:var(--text-muted);text-transform:uppercase;">Classe</span>
                    <p><strong>{{ $turma->classe->nome }} Classe</strong></p>
                </div>
                <div>
                    <span style="font-size:11px;color:var(--text-muted);text-transform:uppercase;">Designação</span>
                    <p><strong>Turma {{ $turma->designacao }}</strong></p>
                </div>
                <div>
                    <span style="font-size:11px;color:var(--text-muted);text-transform:uppercase;">Ano lectivo</span>
                    <p><strong>{{ $turma->lectivo->designacao }}</strong></p>
                </div>
                <div>
                    <span style="font-size:11px;color:var(--text-muted);text-transform:uppercase;">Turno</span>
                    <p><strong>{{ $turma->turno }}</strong></p>
                </div>
                <div>
                    <span style="font-size:11px;color:var(--text-muted);text-transform:uppercase;">Sala</span>
                    <p><strong>{{ $turma->n_sala ?: 'Não indicada' }}</strong></p>
                </div>
                <div>
                    <span style="font-size:11px;color:var(--text-muted);text-transform:uppercase;">Capacidade</span>
                    <p><strong>{{ $turma->qtd_aluno }} alunos</strong></p>
                </div>
                <div>
                    <span style="font-size:11px;color:var(--text-muted);text-transform:uppercase;">Coordenador</span>
                    <p><strong>{{ $turma->cordenador->funcionario->name }}</strong></p>
                </div>
                <div>
                    <span style="font-size:11px;color:var(--text-muted);text-transform:uppercase;">Alunos matriculados</span>
                    <p><strong>{{ $matriculasAtivas->count() }}</strong></p>
                </div>
            </div>
        </section>

        <div class="filters-bar" style="grid-template-columns:repeat(auto-fit,minmax(150px,1fr));margin-top:16px;">
            <button type="button" class="btn btn-primary" data-turma-tab="lista-nominal" aria-pressed="true">
                Lista nominal
            </button>
            <button type="button" class="btn btn-outline" data-turma-tab="marcacao-presencas" aria-pressed="false">
                Presenças
            </button>
            <button type="button" class="btn btn-outline" data-turma-tab="avaliacoes-provas" aria-pressed="false">
                Avaliações e provas
            </button>
        </div>

        <section id="lista-nominal" data-turma-panel class="card-box">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Lista nominal da turma</h3>
                    <p class="card-subtitle">Alunos com matrícula confirmada.</p>
                </div>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Nº</th>
                            <th>Nome completo</th>
                            <th>Género</th>
                            <th>Identidade</th>
                            <th>Código da matrícula</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($matriculasAtivas as $matricula)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $matricula->aluno->perfilAluno->name }}</strong></td>
                                <td>{{ $matricula->aluno->genero === 'M' ? 'Masculino' : 'Feminino' }}</td>
                                <td>{{ $matricula->aluno->itentidade ?: 'Não informado' }}</td>
                                <td>{{ $matricula->cogigo_matricula }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5">Nenhum aluno com matrícula confirmada nesta turma.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section id="marcacao-presencas" data-turma-panel class="card-box" hidden>
            <div class="card-header">
                <div>
                    <h3 class="card-title">Marcação de presenças</h3>
                    <p class="card-subtitle">Registe presença ou falta por aluno e trimestre.</p>
                </div>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Aluno</th>
                            <th>Trimestre</th>
                            <th>Marcação</th>
                            <th>Acção</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($matriculasAtivas as $matricula)
                            <tr>
                                <td><strong>{{ $matricula->aluno->perfilAluno->name }}</strong></td>
                                <td>
                                    <select form="presenca-{{ $matricula->id }}" name="trimestre" class="form-control" required>
                                        <option value="">-- Selecionar --</option>
                                        <option value="1º trimestre">1º trimestre</option>
                                        <option value="2º trimestre">2º trimestre</option>
                                        <option value="3º trimestre">3º trimestre</option>
                                    </select>
                                </td>
                                <td>
                                    <select form="presenca-{{ $matricula->id }}" name="tipo" class="form-control" required>
                                        <option value="">-- Selecionar --</option>
                                        <option value="P">Presença</option>
                                        <option value="F">Falta</option>
                                    </select>
                                </td>
                                <td>
                                    <form id="presenca-{{ $matricula->id }}" method="POST" action="{{ route('Turma.presenca.store', $turma->id) }}">
                                        @csrf
                                        <input type="hidden" name="matricula_id" value="{{ $matricula->id }}">
                                        <button type="submit" class="btn btn-primary">Registar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4">Nenhum aluno disponível para marcação.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section id="avaliacoes-provas" data-turma-panel class="card-box" hidden>
            <div class="card-header">
                <div>
                    <h3 class="card-title">Avaliações e provas</h3>
                    <p class="card-subtitle">Registe notas contínuas ou provas trimestrais.</p>
                </div>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Aluno</th>
                            <th>Disciplina</th>
                            <th>Trimestre</th>
                            <th>Tipo</th>
                            <th>Nota</th>
                            <th>Acção</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($matriculasAtivas as $matricula)
                            <tr>
                                <td><strong>{{ $matricula->aluno->perfilAluno->name }}</strong></td>
                                <td>
                                    <select form="avaliacao-{{ $matricula->id }}" name="disciplina_id" class="form-control" required>
                                        <option value="">-- Selecionar --</option>
                                        @foreach($disciplinas as $disciplina)
                                            <option value="{{ $disciplina->id }}">{{ $disciplina->nome }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <select form="avaliacao-{{ $matricula->id }}" name="trimestre" class="form-control" required>
                                        <option value="">-- Selecionar --</option>
                                        <option value="1º trimestre">1º trimestre</option>
                                        <option value="2º trimestre">2º trimestre</option>
                                        <option value="3º trimestre">3º trimestre</option>
                                    </select>
                                </td>
                                <td>
                                    <select form="avaliacao-{{ $matricula->id }}" name="tipo" class="form-control" required>
                                        <option value="">-- Selecionar --</option>
                                        <option value="Continuas">Avaliação contínua</option>
                                        <option value="Prova trimestrais">Prova trimestral</option>
                                    </select>
                                </td>
                                <td>
                                    <input form="avaliacao-{{ $matricula->id }}" type="number" name="nota" class="form-control" min="0" max="20" step="0.01" required>
                                </td>
                                <td>
                                    <form id="avaliacao-{{ $matricula->id }}" method="POST" action="{{ route('Turma.avaliacao.store', $turma->id) }}">
                                        @csrf
                                        <input type="hidden" name="matricula_id" value="{{ $matricula->id }}">
                                        <button type="submit" class="btn btn-primary">Registar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6">Nenhum aluno disponível para avaliação.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <script>
            (() => {
                const tabs = document.querySelectorAll('[data-turma-tab]');
                const panels = document.querySelectorAll('[data-turma-panel]');

                const activateTab = (tab) => {
                    tabs.forEach((item) => {
                        const active = item === tab;
                        item.setAttribute('aria-pressed', active);
                        item.classList.toggle('btn-primary', active);
                        item.classList.toggle('btn-outline', !active);
                    });

                    panels.forEach((panel) => {
                        panel.hidden = panel.id !== tab.dataset.turmaTab;
                    });
                };

                tabs.forEach((tab) => tab.addEventListener('click', () => activateTab(tab)));
                activateTab(tabs[0]);
            })();
        </script>
    @endsection
</x-app-layout>
