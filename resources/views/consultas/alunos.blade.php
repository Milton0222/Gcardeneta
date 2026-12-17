<x-app-layout>
    @section('modulo-title')
        <h2 id="admin-section-title" class="header-page-title">Boletim Escolar Digital</h2>
        <p id="admin-section-sub" class="header-page-sub">Consulte os boletins de cada educando por turma e ano lectivo.</p>
    @endsection

    @section('content')
        <style>
            .student-row {
                cursor: pointer;
            }
            .student-row:focus {
                outline: 2px solid var(--primary);
                outline-offset: -2px;
            }
            .boletim-modal-backdrop {
                position: fixed;
                inset: 0;
                z-index: 1000;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
                background: rgba(15, 23, 42, .62);
            }
            .boletim-modal-card {
                width: min(1100px, 100%);
                max-height: 92vh;
                overflow: auto;
                background: var(--bg-surface);
                border: 1px solid var(--border-color);
                border-radius: 14px;
                padding: 20px;
                box-shadow: var(--shadow-lg);
            }
            .boletim-modal-head {
                display: flex;
                justify-content: space-between;
                gap: 12px;
                align-items: flex-start;
                margin-bottom: 16px;
            }
            .boletim-modal-head h3 {
                margin: 4px 0;
                font-size: 19px;
            }
            .boletim-modal-toolbar {
                display: grid;
                grid-template-columns: minmax(260px, 1fr) auto;
                gap: 12px;
                align-items: end;
                margin-bottom: 16px;
            }
            .boletim-print-header {
                display: none;
                text-align: center;
                margin-bottom: 14px;
            }
            .boletim-print-header h2 {
                margin: 3px 0;
                font-size: 17px;
            }
            .boletim-table {
                min-width: 920px;
            }
            .boletim-table th,
            .boletim-table td {
                padding: 7px 8px;
                text-align: center;
            }
            .boletim-table td:first-child {
                text-align: left;
                min-width: 180px;
            }
            .boletim-summary {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
                gap: 10px;
                margin-top: 14px;
            }
            .boletim-summary div {
                border: 1px solid var(--border-color);
                border-radius: 8px;
                padding: 10px;
                background: var(--bg-surface-alt);
            }
            .boletim-summary strong {
                display: block;
                color: var(--text-muted);
                font-size: 11px;
                text-transform: uppercase;
                margin-bottom: 3px;
            }
            .boletim-personal-grid {
                display: grid;
                grid-template-columns: 130px 1fr;
                gap: 16px;
                margin: 14px 0;
            }
            .boletim-photo {
                width: 130px;
                height: 150px;
                object-fit: cover;
                border: 1px solid var(--border-color);
                border-radius: 8px;
                background: var(--bg-surface-alt);
            }
            .boletim-photo-placeholder {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 130px;
                height: 150px;
                border: 1px solid var(--border-color);
                border-radius: 8px;
                background: var(--bg-surface-alt);
                color: var(--text-muted);
                text-align: center;
                font-size: 12px;
            }

            @media print {
                @page {
                    size: A4 landscape;
                    margin: 8mm;
                }
                .demo-top-bar,
                .sidebar,
                .admin-header,
                .screen-only,
                .boletim-modal-toolbar,
                .boletim-modal-close,
                .boletim-modal-actions {
                    display: none !important;
                }
                .workspace {
                    padding: 0 !important;
                }
                .boletim-modal-backdrop {
                    position: static !important;
                    display: block !important;
                    padding: 0 !important;
                    background: #fff !important;
                }
                .boletim-modal-card {
                    width: 100% !important;
                    max-height: none !important;
                    overflow: visible !important;
                    border: none !important;
                    box-shadow: none !important;
                    padding: 0 !important;
                }
                .boletim-print-header {
                    display: block;
                }
                .boletim-table {
                    min-width: 0;
                    font-size: 8px;
                }
                .boletim-table th,
                .boletim-table td {
                    padding: 3px 4px;
                    border: 1px solid #000;
                }
            }
        </style>

        <section class="card-box screen-only">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Educandos ({{ $dados->count() }})</h3>
                    <p class="card-subtitle">Clique num educando para ver as turmas onde frequentou ou frequenta.</p>
                </div>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Nome Completo</th>
                            <th>Género</th>
                            <th>Idade</th>
                            <th>Identidade</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dados as $aluno)
                            <tr class="student-row"
                                tabindex="0"
                                data-aluno-id="{{ $aluno->id }}"
                                onclick="openStudentBoletim(this)"
                                onkeydown="if(event.key === 'Enter' || event.key === ' ') { event.preventDefault(); openStudentBoletim(this); }">
                                <td><strong>{{ $aluno->perfilAluno->name ?? 'Aluno sem nome' }}</strong></td>
                                <td>{{ $aluno->genero }}</td>
                                <td>
                                    <span class="badge badge-orange">
                                        {{ \Carbon\Carbon::parse($aluno->data_nascimento)->age }} anos
                                    </span>
                                </td>
                                <td>{{ $aluno->itentidade ?: '—' }}</td>
                                <td>
                                    <span class="badge {{ $aluno->estado === 'Retido' ? 'badge-success' : 'badge-warning' }}">
                                        {{ $aluno->estado }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5">Nenhum educando associado.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        @push('modals')
            <div id="boletim-modal" class="boletim-modal-backdrop hidden" onclick="closeBoletimModal(event)">
                <div class="boletim-modal-card" onclick="event.stopPropagation()">
                    <div class="boletim-modal-head">
                        <div>
                            <span class="badge badge-orange">Boletim Escolar Digital</span>
                            <h3 id="boletim-aluno-nome">Seleccionar educando</h3>
                            <p id="boletim-aluno-sub" class="card-subtitle"></p>
                        </div>
                        <button type="button" class="modal-close-x boletim-modal-close" onclick="closeBoletimModal()" title="Fechar">
                            <svg class="svg-icon" viewBox="0 0 24 24">
                                <line x1="18" y1="6" x2="6" y2="18" />
                                <line x1="6" y1="6" x2="18" y2="18" />
                            </svg>
                        </button>
                    </div>

                    <div class="boletim-modal-toolbar">
                        <div class="filter-item">
                            <label for="boletim-turma">Turma e ano lectivo</label>
                            <select id="boletim-turma" class="filter-select" onchange="carregarBoletim(this.value)">
                                <option value="">-- Seleccionar turma --</option>
                            </select>
                        </div>
                        <button type="button" id="boletim-print" class="btn btn-outline boletim-modal-actions" onclick="window.print()" disabled>
                            Imprimir boletim
                        </button>
                    </div>

                    <div id="boletim-loading" class="card-subtitle" style="display:none;">A carregar boletim...</div>
                    <div id="boletim-error" class="card-subtitle" style="display:none;color:#dc2626;"></div>
                    <div id="boletim-conteudo"></div>
                </div>
            </div>
        @endpush
    @endsection

    <script>
        const consultaShowTemplate = @json(route('Consulta.show', ['Consultum' => '__ID__']));
        let alunoAtualId = null;

        async function openStudentBoletim(row) {
            alunoAtualId = row.dataset.alunoId;
            const modal = document.getElementById('boletim-modal');
            const select = document.getElementById('boletim-turma');
            const loading = document.getElementById('boletim-loading');
            const error = document.getElementById('boletim-error');
            const content = document.getElementById('boletim-conteudo');

            modal.classList.remove('hidden');
            select.innerHTML = '<option value="">-- Seleccionar turma --</option>';
            select.disabled = true;
            content.innerHTML = '';
            error.style.display = 'none';
            loading.style.display = 'block';
            document.getElementById('boletim-print').disabled = true;

            try {
                const response = await fetch(consultaShowTemplate.replace('__ID__', alunoAtualId), {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Não foi possível carregar as turmas.');
                }

                document.getElementById('boletim-aluno-nome').textContent = data.aluno.nome;
                document.getElementById('boletim-aluno-sub').textContent =
                    data.turmas.length ? 'Seleccione a turma para visualizar o boletim.' : 'Este educando ainda não possui matrículas.';

                data.turmas.forEach(turma => {
                    const option = document.createElement('option');
                    option.value = turma.matricula_id;
                    option.textContent =
                        `${turma.ano_lectivo} · ${turma.classe}ª Classe · Turma ${turma.designacao} · ${turma.turno} · ${turma.estado}`;
                    select.appendChild(option);
                });
                select.disabled = false;
            } catch (exception) {
                error.textContent = exception.message;
                error.style.display = 'block';
            } finally {
                loading.style.display = 'none';
            }
        }

        async function carregarBoletim(matriculaId) {
            const content = document.getElementById('boletim-conteudo');
            const error = document.getElementById('boletim-error');
            const loading = document.getElementById('boletim-loading');
            const printButton = document.getElementById('boletim-print');

            content.innerHTML = '';
            error.style.display = 'none';
            printButton.disabled = true;

            if (!matriculaId) {
                return;
            }

            loading.style.display = 'block';

            try {
                const url = new URL(consultaShowTemplate.replace('__ID__', alunoAtualId), window.location.origin);
                url.searchParams.set('matricula_id', matriculaId);
                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Não foi possível carregar o boletim.');
                }

                renderBoletim(data);
                printButton.disabled = false;
            } catch (exception) {
                error.textContent = exception.message;
                error.style.display = 'block';
            } finally {
                loading.style.display = 'none';
            }
        }

        function renderBoletim(data) {
            const formatar = valor => valor === null ? '—' : Number(valor).toLocaleString('pt-AO', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
            const situacao = valor => {
                if (valor === 'Apto') return 'badge-success';
                if (valor === 'Recurso') return 'badge-warning';
                return 'badge-danger';
            };

            const headerTrimestres = data.trimestres.map((trimestre, index) =>
                `<th colspan="2">MT${index + 1}<br><small>Faltas</small></th>`
            ).join('');
            const linhas = data.disciplinas.map(disciplina => `
                <tr>
                    <td><strong>${escapeHtml(disciplina.disciplina)}</strong></td>
                    ${disciplina.trimestres.map((media, index) =>
                        `<td>${formatar(media)}</td><td>${data.faltas[index]}</td>`
                    ).join('')}
                    <td><strong>${formatar(disciplina.mfd)}</strong></td>
                    <td>${formatar(disciplina.exame)}</td>
                    <td><strong>${formatar(disciplina.mf)}</strong></td>
                    <td><span class="badge ${situacao(disciplina.situacao)}">${escapeHtml(disciplina.situacao)}</span></td>
                </tr>
            `).join('');
            const foto = data.aluno.foto_url
                ? `<img class="boletim-photo" src="${escapeHtml(data.aluno.foto_url)}" alt="Foto de ${escapeHtml(data.aluno.nome)}">`
                : '<div class="boletim-photo-placeholder">Foto não disponível</div>';
            const formatarData = valor => valor
                ? new Date(`${valor}T00:00:00`).toLocaleDateString('pt-AO')
                : 'Não informada';

            document.getElementById('boletim-conteudo').innerHTML = `
                <div class="boletim-print-header">
                    <p>REPÚBLICA DE ANGOLA · MINISTÉRIO DA EDUCAÇÃO</p>
                    <p><strong>COLÉGIO DA QUIBAÚLA</strong></p>
                    <h2>BOLETIM ESCOLAR</h2>
                    <p>${escapeHtml(data.matricula.ano_lectivo)} · ${escapeHtml(data.matricula.classe)}ª Classe · Turma ${escapeHtml(data.matricula.turma)}</p>
                </div>
                <div class="boletim-personal-grid">
                    ${foto}
                    <div class="boletim-summary" style="margin-top:0;">
                        <div><strong>Aluno</strong>${escapeHtml(data.aluno.nome)}</div>
                        <div><strong>Processo Nº</strong>${escapeHtml(data.matricula.codigo)}</div>
                        <div><strong>Género</strong>${escapeHtml(data.aluno.genero)}</div>
                        <div><strong>Data de nascimento</strong>${formatarData(data.aluno.data_nascimento)}</div>
                        <div><strong>Nº de identificação</strong>${escapeHtml(data.aluno.identidade || 'Não informado')}</div>
                        <div><strong>Data de emissão</strong>${formatarData(data.aluno.data_emissao)}</div>
                        <div><strong>Nome do pai</strong>${escapeHtml(data.aluno.nome_pai || 'Não informado')}</div>
                        <div><strong>Nome da mãe</strong>${escapeHtml(data.aluno.nome_mae || 'Não informado')}</div>
                        <div><strong>Encarregado</strong>${escapeHtml(data.aluno.encarregado.nome)}</div>
                        <div><strong>Parentesco</strong>${escapeHtml(data.aluno.encarregado.parentesco)}</div>
                        <div><strong>Telefone do encarregado</strong>${escapeHtml(data.aluno.encarregado.telefone)}</div>
                        <div><strong>Classe / Turma</strong>${escapeHtml(data.matricula.classe)}ª · ${escapeHtml(data.matricula.turma)}</div>
                        <div><strong>Ano lectivo</strong>${escapeHtml(data.matricula.ano_lectivo)}</div>
                    </div>
                </div>
                <div class="table-responsive" style="margin-top:14px;">
                    <table class="boletim-table">
                        <thead>
                            <tr>
                                <th rowspan="2">Disciplina</th>
                                ${headerTrimestres}
                                <th rowspan="2">MFD</th>
                                <th rowspan="2">Exame</th>
                                <th rowspan="2">MF</th>
                                <th rowspan="2">Resultado</th>
                            </tr>
                            <tr>
                                ${data.trimestres.map(() => '<th>MTT</th><th>J/I</th>').join('')}
                            </tr>
                        </thead>
                        <tbody>
                            ${linhas || '<tr><td colspan="12">Não existem avaliações para esta turma.</td></tr>'}
                        </tbody>
                    </table>
                </div>
                <div class="boletim-summary">
                    <div><strong>Média geral</strong>${formatar(data.media_geral)}</div>
                    <div><strong>Estado da matrícula</strong>${escapeHtml(data.matricula.estado)}</div>
                </div>
            `;
        }

        function escapeHtml(value) {
            return String(value ?? '')
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');
        }

        function closeBoletimModal(event) {
            if (event && event.target !== event.currentTarget) {
                return;
            }
            document.getElementById('boletim-modal').classList.add('hidden');
        }
    </script>
</x-app-layout>
