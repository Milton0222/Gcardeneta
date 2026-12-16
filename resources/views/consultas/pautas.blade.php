<x-app-layout>
    @section('modulo-title')
        <h2 id="admin-section-title" class="header-page-title">Consulta de Avaliações e Notas</h2>
        <p id="admin-section-sub" class="header-page-sub">Consulte as avaliações dos alunos da turma, por disciplina e trimestre.</p>
    @endsection

    @section('content')
        @if($errors->any())
            <div class="card-box" style="margin-bottom:16px;border-color:#dc2626;">
                <strong>Não foi possível aplicar os filtros.</strong>
                <ul style="margin-top:8px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="card-box">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Pauta da turma</h3>
                    <p class="card-subtitle">MAC = média das avaliações contínuas · NPT = (PP + PT) / 2 · MT = (MAC + NPT) / 2. Escala: 0 a 20 valores.</p>
                </div>
                <button type="button" class="btn btn-outline no-print" onclick="window.print()">Imprimir</button>
            </div>

            <form method="GET" action="{{ route('Pauta.index') }}" class="filters-bar">
                <div class="filter-item">
                    <label for="flt-turma">Turma</label>
                    <select id="flt-turma" name="turma_id" class="filter-select" onchange="this.form.querySelector('[name=disciplina_id]').value = ''; this.form.submit()">
                        <option value="">-- Seleccionar turma --</option>
                        @foreach($turmas as $turma)
                            <option value="{{ $turma->id }}" @selected((string) ($baseFilters['turma_id'] ?? '') === (string) $turma->id)>
                                {{ $turma->classe->nome }}ª Classe · Turma {{ $turma->designacao }} · {{ $turma->lectivo->designacao }} · {{ $turma->turno }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-item">
                    <label for="flt-disciplina">Disciplina</label>
                    <select id="flt-disciplina" name="disciplina_id" class="filter-select" required>
                        <option value="">-- Seleccionar disciplina --</option>
                        @foreach($disciplinas as $disciplina)
                            <option value="{{ $disciplina->id }}" @selected((string) ($filters['disciplina_id'] ?? '') === (string) $disciplina->id)>
                                {{ $disciplina->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-item">
                    <label for="flt-trimestre">Trimestre</label>
                    <select id="flt-trimestre" name="trimestre" class="filter-select" required>
                        <option value="">-- Seleccionar trimestre --</option>
                        @foreach(['1º trimestre', '2º trimestre', '3º trimestre'] as $trimestre)
                            <option value="{{ $trimestre }}" @selected(($filters['trimestre'] ?? '') === $trimestre)>
                                {{ $trimestre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-item">
                    <label for="flt-tipo">Tipo de avaliação</label>
                    <select id="flt-tipo" name="tipo" class="filter-select">
                        <option value="todas" @selected($tipoSelecionado === 'todas')>Todas</option>
                        <option value="continuas" @selected($tipoSelecionado === 'continuas')>Avaliações contínuas</option>
                        <option value="provas" @selected($tipoSelecionado === 'provas')>Provas (PP e PT)</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Consultar</button>
            </form>

            @if(!$turmaSelecionada || empty($filters['disciplina_id']) || empty($filters['trimestre']))
                <p class="card-subtitle" style="margin-top:16px;">Seleccione a turma, a disciplina e o trimestre para consultar as notas.</p>
            @elseif($matriculas->isEmpty())
                <p class="card-subtitle" style="margin-top:16px;">Não há alunos matriculados nesta turma ou não existem alunos associados ao seu perfil.</p>
            @else
                @if($provasSemIdentificacao > 0)
                    <p class="card-subtitle" style="margin:12px 0;">Existem {{ $provasSemIdentificacao }} nota(s) de prova sem identificação PP/PT; estas não podem ser atribuídas a uma das duas provas.</p>
                @endif

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>N.º</th>
                                <th>Nome completo do aluno</th>
                                @if($tipoSelecionado !== 'provas')
                                    @for($numero = 1; $numero <= 5; $numero++)
                                        <th class="text-center">AC{{ $numero }}</th>
                                    @endfor
                                    <th class="text-center">MAC</th>
                                @endif
                                @if($tipoSelecionado !== 'continuas')
                                    <th class="text-center">PP</th>
                                    <th class="text-center">PT</th>
                                    <th class="text-center">NPT</th>
                                @endif
                                @if($tipoSelecionado === 'todas')
                                    <th class="text-center">MT</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($matriculas as $matricula)
                                @php
                                    $dadosNotas = $avaliacoesPorMatricula->get($matricula->id, []);
                                    $formatarNota = fn ($nota) => $nota === null ? '—' : number_format((float) $nota, 2, ',', '.');
                                    $classeNota = fn ($nota) => $nota === null ? '' : ((float) $nota < 10 ? 'badge badge-danger' : 'badge badge-success');
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $matricula->aluno->perfilAluno->name ?? 'Aluno sem nome' }}</strong></td>
                                    @if($tipoSelecionado !== 'provas')
                                        @for($numero = 1; $numero <= 5; $numero++)
                                            @php $notaContinua = $dadosNotas['continuas'][$numero]->nota ?? null; @endphp
                                            <td class="text-center"><span class="{{ $classeNota($notaContinua) }}">{{ $formatarNota($notaContinua) }}</span></td>
                                        @endfor
                                        <td class="text-center"><strong><span class="{{ $classeNota($dadosNotas['mac'] ?? null) }}">{{ $formatarNota($dadosNotas['mac'] ?? null) }}</span></strong></td>
                                    @endif
                                    @if($tipoSelecionado !== 'continuas')
                                        @php
                                            $notaPP = $dadosNotas['pp']->nota ?? null;
                                            $notaPT = $dadosNotas['pt']->nota ?? null;
                                        @endphp
                                        <td class="text-center"><span class="{{ $classeNota($notaPP) }}">{{ $formatarNota($notaPP) }}</span></td>
                                        <td class="text-center"><span class="{{ $classeNota($notaPT) }}">{{ $formatarNota($notaPT) }}</span></td>
                                        <td class="text-center"><strong><span class="{{ $classeNota($dadosNotas['npt'] ?? null) }}">{{ $formatarNota($dadosNotas['npt'] ?? null) }}</span></strong></td>
                                    @endif
                                    @if($tipoSelecionado === 'todas')
                                        <td class="text-center"><strong><span class="{{ $classeNota($dadosNotas['mt'] ?? null) }}">{{ $formatarNota($dadosNotas['mt'] ?? null) }}</span></strong></td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    @endsection
</x-app-layout>
