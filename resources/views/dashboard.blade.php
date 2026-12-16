<x-app-layout>

  @section('modulo-title')
  <h2 id="admin-section-title" class="header-page-title">Dashboard Estatístico</h2>
  <p id="admin-section-sub" class="header-page-sub">
    Indicadores académicos e consulta rápida de pautas
    @if($anoLectivo)
      · Ano lectivo {{ $anoLectivo->designacao }}
    @else
      · Todos os anos lectivos
    @endif
  </p>
  @endsection

  @section('content')
  <div class="kpi-grid">
    <div class="kpi-card">
      <div>
        <div class="kpi-label">Alunos Matriculados</div>
        <div class="kpi-value" id="kpi-total-alunos">{{ number_format($totalAlunos, 0, ',', '.') }}</div>
        <div class="kpi-trend" id="kpi-total-turmas">
          {{ $totalTurmas }} Turmas ·
          {{ $classes->isNotEmpty() ? $classes->pluck('nome')->implode(', ').' Classes' : 'Sem classes' }}
        </div>
      </div>
      <div class="kpi-icon-circle">
        <svg class="svg-icon svg-icon-lg" viewBox="0 0 24 24">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
          <circle cx="9" cy="7" r="4" />
        </svg>
      </div>
    </div>

    <div class="kpi-card">
      <div>
        <div class="kpi-label">Corpo Docente & Staff</div>
        <div class="kpi-value" id="kpi-total-func">{{ number_format($totalFuncionarios, 0, ',', '.') }}</div>
        <div class="kpi-trend" id="kpi-total-disc">{{ $totalDisciplinas }} Disciplinas Atribuídas</div>
      </div>
      <div class="kpi-icon-circle">
        <svg class="svg-icon svg-icon-lg" viewBox="0 0 24 24">
          <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
          <path d="M6 12v5c3 3 9 3 12 0v-5" />
        </svg>
      </div>
    </div>

    <div class="kpi-card">
      <div>
        <div class="kpi-label">Taxa de Aprovação</div>
        <div class="kpi-value">{{ $taxaAprovacao === null ? '—' : number_format($taxaAprovacao, 1, ',', '.').'%' }}</div>
        <div class="kpi-trend">
          Média Geral:
          {{ $mediaGeral === null ? '—' : number_format($mediaGeral, 2, ',', '.') . ' valores' }}
        </div>
      </div>
      <div class="kpi-icon-circle">
        <svg class="svg-icon svg-icon-lg" viewBox="0 0 24 24">
          <polyline points="22 7 13.5 15.5 8.5 10.5 2 17" />
          <polyline points="16 7 22 7 22 13" />
        </svg>
      </div>
    </div>

    <div class="kpi-card">
      <div>
        <div class="kpi-label">Comissões de Avaliação</div>
        <div class="kpi-value" id="kpi-total-comissoes">{{ number_format($totalComissoes, 0, ',', '.') }}</div>
        <div class="kpi-trend" id="kpi-total-membros">{{ $totalMembros }} Membros Designados</div>
      </div>
      <div class="kpi-icon-circle">
        <svg class="svg-icon svg-icon-lg" viewBox="0 0 24 24">
          <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
        </svg>
      </div>
    </div>
  </div>

  <div class="charts-grid" id="dashboard-charts-row">
    <div class="card-box">
      <div class="card-header">
        <div>
          <h3 class="card-title">Aproveitamento Académico por Classe</h3>
          <p class="card-subtitle">Percentagem de resultados finais homologados com situação Apto.</p>
        </div>
        <span class="badge {{ $totalResultados ? 'badge-success' : 'badge-warning' }}">
          {{ $totalResultados ? 'Consolidado' : 'Sem resultados finais' }}
        </span>
      </div>

      <div class="bar-chart-container">
        @forelse($aproveitamentoPorClasse as $dadosClasse)
          <div class="bar-row">
            <div class="bar-row-meta">
              <span>{{ $dadosClasse['nome'] }}.ª Classe</span>
              @if($dadosClasse['total'])
                <span style="color: var(--primary);">
                  {{ number_format($dadosClasse['taxa'], 1, ',', '.') }}%
                  (Média: {{ number_format($dadosClasse['media'], 2, ',', '.') }} val.)
                </span>
              @else
                <span style="color: var(--text-muted);">Sem pauta final homologada</span>
              @endif
            </div>
            <div class="bar-track">
              <div class="bar-fill" style="width: {{ number_format($dadosClasse['taxa'] ?? 0, 1, '.', '') }}%;"></div>
            </div>
          </div>
        @empty
          <p class="card-subtitle">Não existem turmas para apresentar neste ano lectivo.</p>
        @endforelse
      </div>
    </div>

    <div class="card-box">
      <div class="card-header">
        <div>
          <h3 class="card-title">Situação Pedagógica Global</h3>
          <p class="card-subtitle">Pautas finais homologadas e matrículas transferidas.</p>
        </div>
      </div>

      @php
        $coresSituacao = [
          'Aptos' => '#22C55E',
          'Recurso' => '#FBBF24',
          'Não aptos' => '#EF4444',
          'Transferidos' => '#94A3B8',
        ];
        $percentuaisSituacao = [];
        foreach ($situacaoAlunos as $situacao => $quantidade) {
          $percentuaisSituacao[$situacao] = $totalSituacoes
            ? ($quantidade / $totalSituacoes) * 100
            : 0;
        }
        $offsetSituacao = 25;
      @endphp

      <div class="donut-wrap">
        <svg width="145" height="145" viewBox="0 0 42 42">
          <circle cx="21" cy="21" r="15.915" fill="transparent" stroke="var(--bg-surface-alt)" stroke-width="5">
          </circle>
          @foreach($situacaoAlunos as $situacao => $quantidade)
            @php
              $percentual = $percentuaisSituacao[$situacao];
              $dashArray = number_format($percentual, 2, '.', '').' '.number_format(100 - $percentual, 2, '.', '');
            @endphp
            @if($percentual > 0)
              <circle cx="21" cy="21" r="15.915" fill="transparent" stroke="{{ $coresSituacao[$situacao] }}" stroke-width="5"
                stroke-dasharray="{{ $dashArray }}" stroke-dashoffset="{{ $offsetSituacao }}"></circle>
            @endif
            @php $offsetSituacao -= $percentual; @endphp
          @endforeach
          <text x="21" y="20.5" text-anchor="middle" font-size="6.5" font-weight="800"
            fill="var(--text-main)">{{ number_format($totalSituacoes, 0, ',', '.') }}</text>
          <text x="21" y="25.5" text-anchor="middle" font-size="3.2" font-weight="600"
            fill="var(--text-muted)">ALUNOS</text>
        </svg>

        <div class="donut-legend">
          @foreach($situacaoAlunos as $situacao => $quantidade)
            <div class="legend-item">
              <span class="legend-dot" style="background: {{ $coresSituacao[$situacao] }};"></span>
              {{ $situacao }} ({{ number_format($quantidade, 0, ',', '.') }} · {{ number_format($percentuaisSituacao[$situacao], 1, ',', '.') }}%)
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
  @endsection
</x-app-layout>