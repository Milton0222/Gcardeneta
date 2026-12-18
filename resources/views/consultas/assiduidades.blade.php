<x-app-layout>

    @section('modulo-title')
        <h2 id="admin-section-title" class="header-page-title">Consulta do Mapa de Assiduidade (RF-11)</h2>
        <p id="admin-section-sub" class="header-page-sub">Consulta em tempo real pelo Encarregado de Educação as presenças e faltas.</p>
    @endsection

    @section('content')
        <section class="card-box">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Mapa de assiduidade do educando</h3>
                    <p class="card-subtitle">Seleccione o educando, a turma e o período pretendido.</p>
                </div>
                @if($matriculaSelecionada)
                    <button type="button" class="btn btn-outline no-print" onclick="window.print()">Imprimir mapa</button>
                @endif
            </div>

            <form method="GET" action="{{ route('consulta.assiduidade') }}" class="filters-bar">
                <div class="filter-item">
                    <label for="assiduidade-aluno">Educando</label>
                    <select id="assiduidade-aluno" name="aluno_id" class="filter-select"
                            onchange="this.form.elements.matricula_id.value=''; this.form.submit()">
                        <option value="">-- Seleccionar educando --</option>
                        @foreach($dados as $aluno)
                            <option value="{{ $aluno->id }}" @selected((string) ($filtros['aluno_id'] ?? '') === (string) $aluno->id)>
                                {{ $aluno->perfilAluno->name ?? 'Aluno sem nome' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-item">
                    <label for="assiduidade-turma">Turma e ano lectivo</label>
                    <select id="assiduidade-turma" name="matricula_id" class="filter-select" @disabled(!$alunoSelecionado)>
                        <option value="">-- Seleccionar turma --</option>
                        @foreach($matriculas as $matricula)
                            <option value="{{ $matricula->id }}" @selected((string) ($filtros['matricula_id'] ?? '') === (string) $matricula->id)>
                                {{ $matricula->turma->lectivo->designacao ?? '' }} ·
                                {{ $matricula->turma->classe->nome ?? '' }}ª Classe ·
                                Turma {{ $matricula->turma->designacao }} ·
                                {{ $matricula->turma->turno }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-item">
                    <label for="assiduidade-periodo">Período</label>
                    <select id="assiduidade-periodo" name="periodo" class="filter-select">
                        <option value="semanal" @selected($periodo === 'semanal')>Semanal</option>
                        <option value="mensal" @selected($periodo === 'mensal')>Mensal</option>
                    </select>
                </div>

                <div class="filter-item">
                    <label for="assiduidade-data">{{ $periodo === 'semanal' ? 'Semana contendo a data' : 'Mês contendo a data' }}</label>
                    <input id="assiduidade-data" type="date" name="data" class="filter-select"
                           value="{{ $dataSelecionada->toDateString() }}" required>
                </div>

                <button type="submit" class="btn btn-primary">Consultar</button>
            </form>

            @if(!$alunoSelecionado)
                <p class="card-subtitle" style="margin-top:16px;">Seleccione um educando para consultar o mapa de assiduidade.</p>
            @elseif($matriculas->isEmpty())
                <p class="card-subtitle" style="margin-top:16px;">Este educando ainda não possui matrículas.</p>
            @elseif(!$matriculaSelecionada)
                <p class="card-subtitle" style="margin-top:16px;">Seleccione a turma e o ano lectivo para consultar o mapa.</p>
            @else
                <div class="boletim-print-header">
                    <p>REPÚBLICA DE ANGOLA · MINISTÉRIO DA EDUCAÇÃO</p>
                    <p><strong>COLÉGIO DA QUIBAÚLA</strong></p>
                    <h2>MAPA DE ASSIDUIDADE</h2>
                    <p>
                        {{ $matriculaSelecionada->turma->lectivo->designacao ?? '' }} ·
                        {{ $matriculaSelecionada->turma->classe->nome ?? '' }}ª Classe ·
                        Turma {{ $matriculaSelecionada->turma->designacao }}
                    </p>
                </div>

                <div class="boletim-summary" style="margin-top:16px;">
                    <div><strong>Aluno</strong>{{ $alunoSelecionado->perfilAluno->name ?? 'Aluno sem nome' }}</div>
                    <div><strong>Período</strong>{{ $periodo === 'semanal' ? 'Semanal' : 'Mensal' }}</div>
                    <div><strong>Referência</strong>{{ $dataSelecionada->format('d/m/Y') }}</div>
                    <div><strong>Presenças</strong>{{ $totalPresencas }}</div>
                    <div><strong>Faltas</strong>{{ $totalFaltas }}</div>
                </div>

                <div class="table-responsive" style="margin-top:16px;">
                    <table>
                        <thead>
                            <tr>
                                <th>Dia</th>
                                <th>Data</th>
                                <th class="text-center">Presença / Falta</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dias as $dia)
                                <tr>
                                    <td>{{ ['Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta'][$dia['data']->dayOfWeekIso - 1] }}</td>
                                    <td>{{ $dia['data']->format('d/m/Y') }}</td>
                                    <td class="text-center">
                                        @if($dia['tipo'] === 'P')
                                            <span class="badge badge-success">Presença</span>
                                        @elseif($dia['tipo'] === 'F')
                                            <span class="badge badge-danger">Falta</span>
                                        @else
                                            <span>—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">Não existem dias úteis no período seleccionado.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="2">Total do período</th>
                                <th class="text-center">{{ $totalPresencas }} presença(s) · {{ $totalFaltas }} falta(s)</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </section>
    @endsection
</x-app-layout>