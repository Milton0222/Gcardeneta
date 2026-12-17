<x-app-layout>
    @section('modulo-title')
        <h2 id="admin-section-title" class="header-page-title">Homologação de Pautas</h2>
        <p id="admin-section-sub" class="header-page-sub">Homologação de mini-pautas por disciplina e pautas finais gerais por turma.</p>
    @endsection

    @section('content')
        @php
            $tipoMiniPauta = $tipoSelecionado === 'Mini Pauta';
            $pautaPronta = $turmaSelecionada && $trimestreSelecionado
                && ($tipoMiniPauta ? $disciplinaSelecionada : $disciplinas->isNotEmpty());
            $formatarNota = fn ($nota) => $nota === null ? '—' : number_format((float) $nota, 2, ',', '.');
            $classeNota = fn ($nota) => $nota === null
                ? ''
                : ((float) $nota < 10 ? 'badge badge-danger' : 'badge badge-success');
        @endphp

        <style>
            .homologacao-head {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
                gap: 12px;
                margin-bottom: 16px;
            }
            .homologacao-head div {
                border: 1px solid var(--border-color);
                border-radius: 8px;
                padding: 10px 12px;
                background: var(--bg-surface-alt);
            }
            .homologacao-head strong {
                display: block;
                font-size: 11px;
                text-transform: uppercase;
                color: var(--text-muted);
                margin-bottom: 3px;
            }
            .pauta-print-header {
                display: none;
                text-align: center;
                margin-bottom: 14px;
            }
            .pauta-print-header h2 {
                font-size: 16px;
                margin: 2px 0;
            }
            .pauta-print-header p {
                font-size: 11px;
                margin: 2px 0;
            }
            .pauta-print-footer {
                display: none;
            }
            .pauta-tabela {
                min-width: 900px;
            }
            .pauta-tabela th,
            .pauta-tabela td {
                padding: 7px 8px;
                text-align: center;
            }
            .pauta-tabela td.nome-aluno {
                text-align: left;
                min-width: 220px;
            }
            .pauta-tabela th.disciplina-col {
                min-width: 88px;
            }

            @media print {
                @page {
                    size: A4 landscape;
                    margin: 8mm;
                }
                body {
                    background: #fff !important;
                    color: #000 !important;
                }
                .workspace {
                    padding: 0 !important;
                }
                .card-box {
                    padding: 0 !important;
                    border: none !important;
                    box-shadow: none !important;
                }
                .card-header,
                .filters-bar,
                .no-print,
                .homologacao-head {
                    display: none !important;
                }
                .pauta-print-header {
                    display: block;
                }
                .pauta-print-footer {
                    display: grid;
                    grid-template-columns: repeat(3, 1fr);
                    gap: 24px;
                    margin-top: 34px;
                    text-align: center;
                    font-size: 9px;
                }
                .pauta-print-footer div {
                    border-top: 1px solid #000;
                    padding-top: 4px;
                }
                .table-responsive {
                    overflow: visible !important;
                    border: none !important;
                }
                .pauta-tabela {
                    min-width: 0;
                    font-size: 7.5px;
                }
                .pauta-tabela th,
                .pauta-tabela td {
                    padding: 3px 4px;
                    border: 1px solid #000;
                }
                .pauta-tabela td.nome-aluno {
                    min-width: 140px;
                }
                .pauta-tabela th.disciplina-col {
                    min-width: 0;
                }
            }
        </style>

        @if($errors->any())
            <div class="card-box" style="margin-bottom:16px;border-color:#dc2626;">
                <strong>Não foi possível homologar a pauta.</strong>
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
                    <h3 class="card-title">Seleccionar pauta para homologação</h3>
                    <p class="card-subtitle">Mini-pauta: uma disciplina. Pauta final: todas as disciplinas da turma.</p>
                </div>
                @if($pautaPronta)
                    <button type="button" class="btn btn-outline no-print" onclick="window.print()">Imprimir pauta</button>
                @endif
            </div>

            <form method="GET" action="{{ route('Pauta.create') }}" class="filters-bar no-print">
                <div class="filter-item">
                    <label for="flt-turma">Turma</label>
                    <select id="flt-turma" name="turma_id" class="filter-select" required onchange="const disciplina = this.form.querySelector('[name=disciplina_id]'); if (disciplina) disciplina.value = ''; this.form.submit()">
                        <option value="">-- Seleccionar turma --</option>
                        @foreach($turmas as $turma)
                            <option value="{{ $turma->id }}" @selected((string) ($baseFilters['turma_id'] ?? '') === (string) $turma->id)>
                                {{ $turma->classe->nome }}ª Classe · Turma {{ $turma->designacao }} · {{ $turma->lectivo->designacao }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-item">
                    <label for="flt-tipo">Tipo de pauta</label>
                    <select id="flt-tipo" name="tipo" class="filter-select" onchange="this.form.submit()">
                        <option value="Mini Pauta" @selected($tipoSelecionado === 'Mini Pauta')>Mini-pauta por disciplina</option>
                        <option value="Final" @selected($tipoSelecionado === 'Final')>Pauta final geral</option>
                    </select>
                </div>
                <div class="filter-item">
                    <label for="flt-trimestre">Trimestre</label>
                    <select id="flt-trimestre" name="trimestre" class="filter-select" required>
                        <option value="">-- Seleccionar trimestre --</option>
                        @foreach(['1º trimestre', '2º trimestre', '3º trimestre'] as $trimestre)
                            <option value="{{ $trimestre }}" @selected($trimestreSelecionado === $trimestre)>
                                {{ $trimestre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @if($tipoMiniPauta)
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
                @endif
                <button type="submit" class="btn btn-primary">Consultar pauta</button>
            </form>

            @if(!$pautaPronta)
                <p class="card-subtitle" style="margin-top:16px;">
                    Seleccione a turma, o tipo de pauta, o trimestre
                    @if($tipoMiniPauta) e a disciplina @endif
                    para consultar e homologar.
                </p>
            @elseif($matriculas->isEmpty())
                <p class="card-subtitle" style="margin-top:16px;">Não há alunos matriculados nesta turma.</p>
            @else
                <div class="pauta-print-header">
                    <p>REPÚBLICA DE ANGOLA · MINISTÉRIO DA EDUCAÇÃO</p>
                    <p><strong>COLÉGIO DA QUIBAÚLA</strong></p>
                    <h2>{{ $tipoMiniPauta ? 'MINI-PAUTA' : 'PAUTA FINAL' }}</h2>
                    <p>
                        {{ $turmaSelecionada->classe->nome }}ª Classe · Turma {{ $turmaSelecionada->designacao }}
                        · {{ $trimestreSelecionado }} · Ano lectivo {{ $turmaSelecionada->lectivo->designacao }}
                    </p>
                    @if($tipoMiniPauta)
                        <p><strong>Disciplina:</strong> {{ $disciplinaSelecionada->nome }}</p>
                    @endif
                </div>

                <div class="homologacao-head">
                    <div><strong>Turma</strong>{{ $turmaSelecionada->classe->nome }}ª Classe · {{ $turmaSelecionada->designacao }}</div>
                    <div><strong>Trimestre</strong>{{ $trimestreSelecionado }}</div>
                    <div><strong>Tipo</strong>{{ $tipoMiniPauta ? 'Mini-pauta por disciplina' : 'Pauta final geral' }}</div>
                    @if($tipoMiniPauta)
                        <div><strong>Disciplina</strong>{{ $disciplinaSelecionada->nome }}</div>
                    @endif
                    @if($pautaExistente)
                        <div><strong>Estado</strong>Homologada em {{ $pautaExistente->data_homologado?->format('d/m/Y') }}</div>
                    @endif
                </div>

                @if($tipoMiniPauta)
                    <div class="table-responsive">
                        <table class="pauta-tabela">
                            <thead>
                                <tr>
                                    <th>N.º</th>
                                    <th>Nome completo do aluno</th>
                                    @for($numero = 1; $numero <= 5; $numero++)
                                        <th>AC{{ $numero }}</th>
                                    @endfor
                                    <th>MAC</th>
                                    <th>PP</th>
                                    <th>PT</th>
                                    <th>NPT</th>
                                    <th>MT</th>
                                    <th>Situação</th>
                                    <th>Observações</th>
                                    <th>N/O</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($matriculas as $matricula)
                                    @php
                                        $dados = $dadosMiniPauta->get($matricula->id, []);
                                        $notaPP = $dados['pp']->nota ?? null;
                                        $notaPT = $dados['pt']->nota ?? null;
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="nome-aluno"><strong>{{ $matricula->aluno->perfilAluno->name ?? 'Aluno sem nome' }}</strong></td>
                                        @for($numero = 1; $numero <= 5; $numero++)
                                            @php $nota = $dados['continuas'][$numero]->nota ?? null; @endphp
                                            <td><span class="{{ $classeNota($nota) }}">{{ $formatarNota($nota) }}</span></td>
                                        @endfor
                                        <td><strong><span class="{{ $classeNota($dados['mc'] ?? null) }}">{{ $formatarNota($dados['mc'] ?? null) }}</span></strong></td>
                                        <td><span class="{{ $classeNota($notaPP) }}">{{ $formatarNota($notaPP) }}</span></td>
                                        <td><span class="{{ $classeNota($notaPT) }}">{{ $formatarNota($notaPT) }}</span></td>
                                        <td><strong><span class="{{ $classeNota($dados['npt'] ?? null) }}">{{ $formatarNota($dados['npt'] ?? null) }}</span></strong></td>
                                        <td><strong><span class="{{ $classeNota($dados['mt'] ?? null) }}">{{ $formatarNota($dados['mt'] ?? null) }}</span></strong></td>
                                        <td>{{ $dados['situacao'] ?? 'N/Apto' }}</td>
                                        <td></td>
                                        <td>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="pauta-tabela">
                            <thead>
                                <tr>
                                    <th rowspan="2">N.º</th>
                                    <th rowspan="2">Nome completo do aluno</th>
                                    @foreach($disciplinas as $disciplina)
                                        <th colspan="4" class="disciplina-col">{{ $disciplina->nome }}</th>
                                    @endforeach
                                    <th rowspan="2">MF geral</th>
                                    <th rowspan="2">Resultado</th>
                                    <th rowspan="2">Observações</th>
                                    <th rowspan="2">N/O</th>
                                </tr>
                                <tr>
                                    @foreach($disciplinas as $disciplina)
                                        <th>MED</th>
                                        <th>NE</th>
                                        <th>MF</th>
                                        <th>RES</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($matriculas as $matricula)
                                    @php $dadosAluno = $dadosPautaFinal->get($matricula->id, []); @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="nome-aluno"><strong>{{ $matricula->aluno->perfilAluno->name ?? 'Aluno sem nome' }}</strong></td>
                                        @foreach($disciplinas as $disciplina)
                                            @php
                                                $dadosDisciplina = $dadosAluno['disciplinas']->get($disciplina->id, []);
                                            @endphp
                                            <td><span class="{{ $classeNota($dadosDisciplina['mc'] ?? null) }}">{{ $formatarNota($dadosDisciplina['mc'] ?? null) }}</span></td>
                                            <td><span class="{{ $classeNota($dadosDisciplina['npt'] ?? null) }}">{{ $formatarNota($dadosDisciplina['npt'] ?? null) }}</span></td>
                                            <td><strong><span class="{{ $classeNota($dadosDisciplina['mt'] ?? null) }}">{{ $formatarNota($dadosDisciplina['mt'] ?? null) }}</span></strong></td>
                                            <td>{{ $dadosDisciplina['situacao'] ?? 'N/Apto' }}</td>
                                        @endforeach
                                        <td><strong><span class="{{ $classeNota($dadosAluno['mf'] ?? null) }}">{{ $formatarNota($dadosAluno['mf'] ?? null) }}</span></strong></td>
                                        <td>{{ $dadosAluno['situacao'] ?? 'N/Apto' }}</td>
                                        <td></td>
                                        <td>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <div class="pauta-print-footer">
                    <div><strong>O(A) COORDENADOR(A)</strong></div>
                    <div><strong>O SUBDIRECTOR PEDAGÓGICO</strong></div>
                    <div><strong>O(A) DIRECTOR(A)</strong></div>
                </div>

                <form method="POST" action="{{ route('Pauta.store') }}" class="filters-bar no-print" style="margin-top:16px;">
                    @csrf
                    <input type="hidden" name="turma_id" value="{{ $turmaSelecionada->id }}">
                    <input type="hidden" name="tipo" value="{{ $tipoSelecionado }}">
                    <input type="hidden" name="trimestre" value="{{ $trimestreSelecionado }}">
                    @if($tipoMiniPauta)
                        <input type="hidden" name="disciplina_id" value="{{ $disciplinaSelecionada->id }}">
                    @endif
                    <div class="filter-item">
                        <label for="comissao_id">Comissão de homologação</label>
                        <select id="comissao_id" name="comissao_id" class="filter-select" required>
                            <option value="">-- Seleccionar comissão --</option>
                            @foreach($comissoes as $comissao)
                                <option value="{{ $comissao->id }}">{{ $comissao->designacao }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        {{ $pautaExistente ? 'Rehomologar pauta' : 'Homologar pauta' }}
                    </button>
                </form>
            @endif
        </section>
    @endsection
</x-app-layout>
