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
                            <tr data-presence-row>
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
                    <h3 class="card-title">Mapa mensal de presenças</h3>
                    <p class="card-subtitle">Registe a situação de cada aluno nos dias úteis. P = Presença; F = Falta.</p>
                </div>
            </div>
            <form method="GET" action="{{ route('Turma.show', $turma->id) }}#marcacao-presencas" style="display:flex;align-items:end;gap:12px;flex-wrap:wrap;margin:16px 0;">
                <div class="filter-item">
                    <label for="mes-presencas">Mês</label>
                    <input id="mes-presencas" type="month" name="mes" class="form-control" value="{{ $month }}" required>
                </div>
                <button type="submit" class="btn btn-outline">Ver mês</button>
            </form>

            @if($matriculasAtivas->isEmpty())
                <p>Nenhum aluno disponível para marcação nesta turma.</p>
            @else
                <form method="POST" action="{{ route('Turma.mapa-presencas.store', $turma->id) }}">
                    @csrf
                    <input type="hidden" name="mes" value="{{ $month }}">
                    <div class="table-responsive" style="overflow-x:auto;">
                        <table style="min-width:1000px;">
                            <thead>
                                <tr>
                                    <th rowspan="2" style="min-width:40px;">Nº</th>
                                    <th rowspan="2" style="min-width:230px;">Aluno</th>
                                    <th colspan="{{ count($attendanceDates) }}" class="text-center">{{ \Carbon\CarbonImmutable::createFromFormat('!Y-m', $month)->format('m/Y') }}</th>
                                    <th colspan="2" class="text-center">Totais do mês</th>
                                </tr>
                                <tr>
                                    @foreach($attendanceDates as $data => $dia)
                                        <th class="text-center" style="min-width:74px;" title="{{ $dia->format('d/m/Y') }}">
                                            {{ $dia->format('d') }}<br>
                                            <small>{{ ['Seg', 'Ter', 'Qua', 'Qui', 'Sex'][$dia->dayOfWeekIso - 1] }}</small>
                                        </th>
                                    @endforeach
                                    <th class="text-center">P</th>
                                    <th class="text-center">F</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $totalPresencasTurma = 0;
                                    $totalFaltasTurma = 0;
                                @endphp
                                @foreach($matriculasAtivas as $matricula)
                                    @php
                                        $presencasDoMes = $matricula->assiduidades
                                            ->filter(fn ($presenca) => $presenca->data && array_key_exists($presenca->data->format('Y-m-d'), $attendanceDates));
                                        $presencasPorData = $presencasDoMes->keyBy(fn ($presenca) => $presenca->data->format('Y-m-d'));
                                        $totalPresencas = $presencasDoMes->where('tipo', 'P')->count();
                                        $totalFaltas = $presencasDoMes->where('tipo', 'F')->count();
                                        $totalPresencasTurma += $totalPresencas;
                                        $totalFaltasTurma += $totalFaltas;
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong>{{ $matricula->aluno->perfilAluno->name }}</strong></td>
                                        @foreach($attendanceDates as $data => $dia)
                                            @php
                                                $marcacao = $presencasPorData->get($data);
                                            @endphp
                                            <td>
                                                <select name="presencas[{{ $matricula->id }}][{{ $data }}]" class="form-control" aria-label="Presença de {{ $matricula->aluno->perfilAluno->name }} em {{ $dia->format('d/m/Y') }}">
                                                    <option value="" @selected(!$marcacao)>-</option>
                                                    <option value="P" @selected($marcacao && $marcacao->tipo === 'P')>P</option>
                                                    <option value="F" @selected($marcacao && $marcacao->tipo === 'F')>F</option>
                                                </select>
                                            </td>
                                        @endforeach
                                        <td class="text-center" data-presence-count="P"><strong>{{ $totalPresencas }}</strong></td>
                                        <td class="text-center" data-presence-count="F"><strong>{{ $totalFaltas }}</strong></td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <th colspan="{{ count($attendanceDates) + 2 }}">Total da turma no mês</th>
                                    <th id="total-presencas-turma" class="text-center">{{ $totalPresencasTurma }}</th>
                                    <th id="total-faltas-turma" class="text-center">{{ $totalFaltasTurma }}</th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <button type="submit" class="btn btn-primary" style="margin-top:16px;">Guardar mapa mensal</button>
                </form>
            @endif
        </section>

        <section id="avaliacoes-provas" data-turma-panel class="card-box" hidden>
            <div class="card-header">
                <div>
                    <h3 class="card-title">Mapa de avaliações</h3>
                    <p class="card-subtitle">MAC = média das avaliações contínuas | NPT = (PP + PT) / 2 | MT = (MAC + NPT) / 2 | MFD = média dos MT.</p>
                </div>
            </div>

            @if($disciplinas->isEmpty())
                <div class="card-box" style="margin-top:16px;">
                    Nenhuma disciplina atribuída a esta turma.
                </div>
            @else
                <form id="mapa-avaliacoes-form" method="POST" action="{{ route('Turma.mapa-avaliacoes.store', $turma->id) }}" style="margin-top:16px;">
                    @csrf
                    <input type="hidden" name="disciplina_id" value="{{ $disciplinaSelecionadaId }}">

                    <div style="display:flex;align-items:end;gap:12px;flex-wrap:wrap;margin-bottom:12px;">
                        <div class="filter-item" style="min-width:260px;">
                            <label for="mapa-disciplina">Disciplina</label>
                            <select id="mapa-disciplina" class="form-control" onchange="window.location.href = '{{ route('Turma.show', $turma->id) }}' + '?disciplina_id=' + encodeURIComponent(this.value)">
                                @foreach($disciplinas as $disciplina)
                                    <option value="{{ $disciplina->id }}" @selected($disciplina->id === $disciplinaSelecionadaId)>
                                        {{ $disciplina->nome }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Guardar mapa</button>
                    </div>

                    <div class="table-responsive" style="overflow-x:auto;">
                        <table style="min-width:1120px;">
                            <thead>
                                <tr>
                                    <th rowspan="2" style="min-width:40px;">Nº</th>
                                    <th rowspan="2" style="min-width:230px;">Nome completo</th>
                                    @foreach([1 => '1º TRIMESTRE', 2 => '2º TRIMESTRE', 3 => '3º TRIMESTRE'] as $numeroTrimestre => $tituloTrimestre)
                                        <th colspan="10" class="text-center">{{ $tituloTrimestre }}</th>
                                    @endforeach
                                    <th rowspan="2" class="text-center" style="min-width:70px;">MFD</th>
                                </tr>
                                <tr>
                                    @foreach([1 => '1º trimestre', 2 => '2º trimestre', 3 => '3º trimestre'] as $numeroTrimestre => $trimestre)
                                        @for($continua = 1; $continua <= 5; $continua++)
                                            <th class="text-center" style="min-width:58px;">AC{{ $continua }}</th>
                                        @endfor
                                        <th class="text-center" style="min-width:58px;">PP</th>
                                        <th class="text-center" style="min-width:58px;">PT</th>
                                        <th class="text-center" style="min-width:58px;">MAC</th>
                                        <th class="text-center" style="min-width:58px;">NPT</th>
                                        <th class="text-center" style="min-width:58px;">MT{{ $numeroTrimestre }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($matriculasAtivas as $matricula)
                                    @php
                                        $avaliacoesDisciplina = $matricula->avaliacoes->where('disciplina_id', $disciplinaSelecionadaId);
                                        $mediasMT = [];
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong>{{ $matricula->aluno->perfilAluno->name }}</strong></td>
                                        @foreach([1 => '1º trimestre', 2 => '2º trimestre', 3 => '3º trimestre'] as $numeroTrimestre => $trimestre)
                                            @php
                                                $avaliacoesTrimestre = $avaliacoesDisciplina->where('trimestre', $trimestre);
                                                $continuas = [];
                                            @endphp
                                            @for($continua = 1; $continua <= 5; $continua++)
                                                @php
                                                    $avaliacaoContinua = $avaliacoesTrimestre
                                                        ->where('tipo', 'Continuas')
                                                        ->where('subtipo', 'MAC')
                                                        ->where('numero', $continua)
                                                        ->first();
                                                    $valorContinua = $avaliacaoContinua ? (float) $avaliacaoContinua->nota : null;
                                                    if ($valorContinua !== null) {
                                                        $continuas[] = $valorContinua;
                                                    }
                                                @endphp
                                                <td>
                                                    <input
                                                        type="number"
                                                        name="notas[{{ $matricula->id }}][{{ $numeroTrimestre }}][c{{ $continua }}]"
                                                        class="form-control mapa-nota"
                                                        style="min-width:55px;"
                                                        min="0"
                                                        max="20"
                                                        step="0.01"
                                                        value="{{ $valorContinua !== null ? number_format($valorContinua, 2, '.', '') : '' }}"
                                                    >
                                                </td>
                                            @endfor
                                            @php
                                                $avaliacaoPP = $avaliacoesTrimestre->where('tipo', 'Prova trimestrais')->where('subtipo', 'PP')->first();
                                                $avaliacaoPT = $avaliacoesTrimestre->where('tipo', 'Prova trimestrais')->where('subtipo', 'PT')->first();
                                                $pp = $avaliacaoPP ? (float) $avaliacaoPP->nota : null;
                                                $pt = $avaliacaoPT ? (float) $avaliacaoPT->nota : null;
                                                $mac = count($continuas) ? array_sum($continuas) / count($continuas) : null;
                                                $npt = ($pp !== null && $pt !== null) ? ($pp + $pt) / 2 : null;
                                                $mt = ($mac !== null && $npt !== null) ? ($mac + $npt) / 2 : null;
                                                if ($mt !== null) {
                                                    $mediasMT[] = $mt;
                                                }
                                            @endphp
                                            <td>
                                                <input type="number" name="notas[{{ $matricula->id }}][{{ $numeroTrimestre }}][PP]" class="form-control mapa-nota" style="min-width:55px;" min="0" max="20" step="0.01" value="{{ $pp !== null ? number_format($pp, 2, '.', '') : '' }}">
                                            </td>
                                            <td>
                                                <input type="number" name="notas[{{ $matricula->id }}][{{ $numeroTrimestre }}][PT]" class="form-control mapa-nota" style="min-width:55px;" min="0" max="20" step="0.01" value="{{ $pt !== null ? number_format($pt, 2, '.', '') : '' }}">
                                            </td>
                                            <td class="text-center" data-mapa-summary="mac-{{ $numeroTrimestre }}"><strong class="mapa-mac">{{ $mac !== null ? number_format($mac, 2, ',', '.') : '-' }}</strong></td>
                                            <td class="text-center" data-mapa-summary="npt-{{ $numeroTrimestre }}"><strong>{{ $npt !== null ? number_format($npt, 2, ',', '.') : '-' }}</strong></td>
                                            <td class="text-center" data-mapa-summary="mt-{{ $numeroTrimestre }}"><strong>{{ $mt !== null ? number_format($mt, 2, ',', '.') : '-' }}</strong></td>
                                        @endforeach
                                        @php
                                            $mfd = count($mediasMT) === 3 ? array_sum($mediasMT) / 3 : null;
                                        @endphp
                                        <td class="text-center" data-mapa-summary="mfd"><strong>{{ $mfd !== null ? number_format($mfd, 2, ',', '.') : '-' }}</strong></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="33">Nenhum aluno disponível para avaliação.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </form>
            @endif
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

                tabs.forEach((tab) => tab.addEventListener('click', () => {
                    activateTab(tab);
                    window.history.replaceState(null, '', `#${tab.dataset.turmaTab}`);
                }));
                const initialTab = Array.from(tabs).find((tab) => tab.dataset.turmaTab === window.location.hash.slice(1));
                activateTab(initialTab || tabs[0]);

                const atualizarTotaisPresencas = () => {
                    let totalPresencasTurma = 0;
                    let totalFaltasTurma = 0;

                    document.querySelectorAll('[data-presence-row]').forEach((linha) => {
                        const marcacoes = Array.from(linha.querySelectorAll('select[name^="presencas["]'))
                            .map((select) => select.value);
                        const presencas = marcacoes.filter((marcacao) => marcacao === 'P').length;
                        const faltas = marcacoes.filter((marcacao) => marcacao === 'F').length;

                        linha.querySelector('[data-presence-count="P"] strong').textContent = presencas;
                        linha.querySelector('[data-presence-count="F"] strong').textContent = faltas;
                        totalPresencasTurma += presencas;
                        totalFaltasTurma += faltas;
                    });

                    const totalPresencas = document.getElementById('total-presencas-turma');
                    const totalFaltas = document.getElementById('total-faltas-turma');
                    if (totalPresencas) totalPresencas.textContent = totalPresencasTurma;
                    if (totalFaltas) totalFaltas.textContent = totalFaltasTurma;
                };

                document.querySelectorAll('select[name^="presencas["]').forEach((select) => {
                    select.addEventListener('change', atualizarTotaisPresencas);
                });

                const formatMedia = (valor) => valor === null
                    ? '-'
                    : valor.toFixed(2).replace('.', ',');

                const atualizarLinhaMapa = (linha) => {
                    const mediasMT = [];

                    for (let trimestre = 1; trimestre <= 3; trimestre++) {
                        const padraoTrimestre = `][${trimestre}]`;
                        const continuas = Array.from(linha.querySelectorAll('.mapa-nota'))
                            .filter((input) => input.name.includes(padraoTrimestre) && input.name.includes('[c'))
                            .map((input) => input.value === '' ? null : Number(input.value))
                            .filter((nota) => nota !== null && Number.isFinite(nota));

                        const encontrarNota = (subtipo) => {
                            const input = Array.from(linha.querySelectorAll('.mapa-nota'))
                                .find((item) => item.name.includes(padraoTrimestre) && item.name.endsWith(`[${subtipo}]`));
                            return input && input.value !== '' ? Number(input.value) : null;
                        };

                        const mac = continuas.length ? continuas.reduce((total, nota) => total + nota, 0) / continuas.length : null;
                        const pp = encontrarNota('PP');
                        const pt = encontrarNota('PT');
                        const npt = pp !== null && pt !== null ? (pp + pt) / 2 : null;
                        const mt = mac !== null && npt !== null ? (mac + npt) / 2 : null;

                        linha.querySelector(`[data-mapa-summary="mac-${trimestre}"] strong`).textContent = formatMedia(mac);
                        linha.querySelector(`[data-mapa-summary="npt-${trimestre}"] strong`).textContent = formatMedia(npt);
                        linha.querySelector(`[data-mapa-summary="mt-${trimestre}"] strong`).textContent = formatMedia(mt);
                        if (mt !== null) mediasMT.push(mt);
                    }

                    const mfd = mediasMT.length === 3
                        ? mediasMT.reduce((total, nota) => total + nota, 0) / 3
                        : null;
                    const celulaMfd = linha.querySelector('[data-mapa-summary="mfd"] strong');
                    if (celulaMfd) celulaMfd.textContent = formatMedia(mfd);
                };

                document.querySelectorAll('#mapa-avaliacoes-form tbody tr').forEach((linha) => {
                    linha.querySelectorAll('.mapa-nota').forEach((input) => {
                        input.addEventListener('input', () => atualizarLinhaMapa(linha));
                    });
                });
            })();
        </script>
    @endsection
</x-app-layout>
