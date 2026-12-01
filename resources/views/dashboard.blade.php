<x-app-layout>
   
    @section('content')
     <!-- 4 KPIs Dinâmicos -->
          <div class="kpi-grid">
            <div class="kpi-card">
              <div>
                <div class="kpi-label">Alunos Registados</div>
                <div class="kpi-value" id="kpi-total-alunos">1.200</div>
                <div class="kpi-trend" id="kpi-total-turmas">24 Turmas • 7.ª a 9.ª Classes</div>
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
                <div class="kpi-value" id="kpi-total-func">51</div>
                <div class="kpi-trend" id="kpi-total-disc">13 Disciplinas MED Ativas</div>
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
                <div class="kpi-value">84,5%</div>
                <div class="kpi-trend">Média Geral: 13,2 valores</div>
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
                <div class="kpi-value" id="kpi-total-comissoes">2</div>
                <div class="kpi-trend" id="kpi-total-membros">6 Membros Designados</div>
              </div>
              <div class="kpi-icon-circle">
                <svg class="svg-icon svg-icon-lg" viewBox="0 0 24 24">
                  <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                </svg>
              </div>
            </div>
          </div>

          <!-- Gráficos Estatísticos Nativos -->
          <div class="charts-grid" id="dashboard-charts-row">
            <div class="card-box">
              <div class="card-header">
                <div>
                  <h3 class="card-title">Aproveitamento Académico por Classe</h3>
                  <p class="card-subtitle">Percentagem de aprovação (&ge; 10 valores) • I Ciclo 2026</p>
                </div>
                <span class="badge badge-orange">Consolidado</span>
              </div>

              <div class="bar-chart-container">
                <div class="bar-row">
                  <div class="bar-row-meta">
                    <span>7.ª Classe (Manhã / Tarde)</span>
                    <span style="color: var(--primary);">88,2% (Média: 13,8 val.)</span>
                  </div>
                  <div class="bar-track">
                    <div class="bar-fill" style="width: 88.2%;"></div>
                  </div>
                </div>

                <div class="bar-row">
                  <div class="bar-row-meta">
                    <span>8.ª Classe (Manhã / Tarde)</span>
                    <span style="color: var(--primary);">84,0% (Média: 13,1 val.)</span>
                  </div>
                  <div class="bar-track">
                    <div class="bar-fill" style="width: 84%;"></div>
                  </div>
                </div>

                <div class="bar-row">
                  <div class="bar-row-meta">
                    <span>9.ª Classe (Exame I Ciclo)</span>
                    <span style="color: var(--primary);">81,3% (Média: 12,7 val.)</span>
                  </div>
                  <div class="bar-track">
                    <div class="bar-fill" style="width: 81.3%;"></div>
                  </div>
                </div>
              </div>
            </div>

            <div class="card-box">
              <div class="card-header">
                <div>
                  <h3 class="card-title">Situação Pedagógica Global</h3>
                  <p class="card-subtitle">Critérios de transição MED Angola</p>
                </div>
              </div>

              <div class="donut-wrap">
                <svg width="145" height="145" viewBox="0 0 42 42">
                  <circle cx="21" cy="21" r="15.915" fill="transparent" stroke="var(--bg-surface-alt)" stroke-width="5">
                  </circle>
                  <circle cx="21" cy="21" r="15.915" fill="transparent" stroke="#F97316" stroke-width="5"
                    stroke-dasharray="78 22" stroke-dashoffset="25"></circle>
                  <circle cx="21" cy="21" r="15.915" fill="transparent" stroke="#FBBF24" stroke-width="5"
                    stroke-dasharray="15 85" stroke-dashoffset="47"></circle>
                  <circle cx="21" cy="21" r="15.915" fill="transparent" stroke="#EF4444" stroke-width="5"
                    stroke-dasharray="7 93" stroke-dashoffset="32"></circle>
                  <text x="21" y="20.5" text-anchor="middle" font-size="6.5" font-weight="800"
                    fill="var(--text-main)">1.200</text>
                  <text x="21" y="25.5" text-anchor="middle" font-size="3.2" font-weight="600"
                    fill="var(--text-muted)">ALUNOS</text>
                </svg>

                <div class="donut-legend">
                  <div class="legend-item"><span class="legend-dot" style="background: #F97316;"></span> Aptos (78%)
                  </div>
                  <div class="legend-item"><span class="legend-dot" style="background: #FBBF24;"></span> Recurso/Def.
                    (15%)</div>
                  <div class="legend-item"><span class="legend-dot" style="background: #EF4444;"></span> Retidos (7%)
                  </div>
                  <div class="legend-item"><span class="legend-dot" style="background: #94A3B8;"></span> Transferidos
                    (24)</div>
                </div>
              </div>
            </div>
          </div>
<!-- Painel de Consulta de Pauta e Avaliações -->
          <div class="card-box">
            <div class="card-header">
              <div>
                <h3 class="card-title">
                  <svg class="svg-icon" style="color: var(--primary);" viewBox="0 0 24 24">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                  </svg>
                  Painel de Consulta de Pauta e Avaliações
                </h3>
                <p class="card-subtitle">MT = (MAC + NPT) / 2 &nbsp;|&nbsp; MF = (MT1 + MT2 + MT3) / 3 &nbsp;|&nbsp;
                  Escala: 0 a 20 valores</p>
              </div>

              <div class="no-print" style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center;">
                <span id="pauta-state-pill" class="badge badge-warning">Em Conferência</span>
                <button type="button" class="btn btn-primary" id="btn-homologar-pauta"
                  onclick="homologateCurrentPauta()">
                  <svg class="svg-icon" viewBox="0 0 24 24">
                    <polyline points="20 6 9 17 4 12" />
                  </svg>
                  Homologar Pauta
                </button>
                <button type="button" class="btn btn-outline" onclick="printOrExportPauta()">Imprimir</button>
              </div>
            </div>

            <div class="filters-bar">
              <div class="filter-item">
                <label for="flt-classe">Classe</label>
                <select id="flt-classe" class="filter-select" onchange="renderPautaTable()">
                  <option value="8">8.ª Classe</option>
                  <option value="7">7.ª Classe</option>
                  <option value="9">9.ª Classe</option>
                </select>
              </div>
              <div class="filter-item">
                <label for="flt-turma">Turma</label>
                <select id="flt-turma" class="filter-select" onchange="renderPautaTable()">
                  <option value="A">Turma A (Manhã)</option>
                  <option value="B">Turma B (Tarde)</option>
                </select>
              </div>
              <div class="filter-item">
                <label for="flt-disciplina">Disciplina (MED)</label>
                <select id="flt-disciplina" class="filter-select" onchange="renderPautaTable()">
                  <option value="Matemática">Matemática</option>
                  <option value="Língua Portuguesa">Língua Portuguesa</option>
                  <option value="Física">Física</option>
                  <option value="Biologia">Biologia</option>
                  <option value="Química">Química</option>
                  <option value="História">História</option>
                  <option value="Geografia">Geografia</option>
                </select>
              </div>
              <div class="filter-item">
                <label for="flt-trimestre">Trimestre</label>
                <select id="flt-trimestre" class="filter-select" onchange="renderPautaTable()">
                  <option value="3">3.º Trimestre / Final</option>
                  <option value="1">1.º Trimestre</option>
                  <option value="2">2.º Trimestre</option>
                </select>
              </div>
            </div>

            <div class="table-responsive">
              <table>
                <thead>
                  <tr>
                    <th>N.º</th>
                    <th>Nome Completo do Aluno</th>
                    <th class="text-center">MAC</th>
                    <th class="text-center">NPT</th>
                    <th class="text-center">MT1</th>
                    <th class="text-center">MT2</th>
                    <th class="text-center">MT3</th>
                    <th class="text-center">MF</th>
                    <th class="text-center">Faltas</th>
                    <th class="text-center">Situação MED</th>
                    <th class="text-center no-print">Ações</th>
                  </tr>
                </thead>
                <tbody id="pauta-tbody"></tbody>
              </table>
            </div>
          </div>



    @endsection
</x-app-layout>
