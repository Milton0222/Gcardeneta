<x-app-layout>
    @section('modulo-title')
        <h2 id="admin-section-title" class="header-page-title">Comissões de Avaliação & Membros</h2>
        <p id="admin-section-sub" class="header-page-sub">Registe comissões, edite os dados, adicione membros e remova elementos.</p>
    @endsection

    @section('content')
        @if($errors->any())
            <div class="card-box" style="margin-bottom:16px;border-color:#dc2626;">
                <strong>Não foi possível concluir a operação.</strong>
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
                    <h3 class="card-title">Comissões de Avaliação de Notas ({{ $comissoes->count() }})</h3>
                    <p class="card-subtitle">Conferência e validação de mini-pautas antes da homologação.</p>
                </div>
                <button type="button" class="btn btn-primary" onclick="openCommissionModal()">
                    + Criar Nova Comissão
                </button>
            </div>

            @if($comissoes->isEmpty())
                <p class="card-subtitle">Ainda não existem comissões registadas.</p>
            @else
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:16px;">
                    @foreach($comissoes as $comissao)
                        <article style="border:1px solid var(--border-color);border-left:4px solid var(--primary);border-radius:12px;padding:16px;background:var(--bg-surface-alt);">
                            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:10px;">
                                <div>
                                    <strong style="font-size:15px;display:block;">{{ $comissao->designacao }}</strong>
                                    <span style="font-size:12px;color:var(--text-muted);">
                                        Coordenador: {{ $comissao->cordenador->funcionario->name ?? 'Não definido' }}
                                    </span>
                                </div>
                                <span class="badge {{ $comissao->estado === 'Ativa' ? 'badge-success' : 'badge-orange' }}">
                                    {{ $comissao->estado }}
                                </span>
                            </div>

                            <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:14px;">
                                <button type="button" class="btn btn-outline"
                                    data-id="{{ $comissao->id }}"
                                    data-designacao="{{ $comissao->designacao }}"
                                    data-estado="{{ $comissao->estado }}"
                                    data-cordenador="{{ $comissao->cordenador_id }}"
                                    onclick="openCommissionModal(this)">
                                    Editar comissão
                                </button>
                                @if(Auth::user()->isPedagogico)
                                <form method="POST" action="{{ route('Comissoes.destroy', $comissao->id) }}"
                                    onsubmit="return confirm('Tem a certeza que pretende remover esta comissão?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline" style="color:#dc2626;">Remover comissão</button>
                                </form>
                                @endif
                            </div>

                            <div style="margin-top:16px;padding-top:12px;border-top:1px solid var(--border-color);">
                                <div style="font-size:11px;font-weight:800;text-transform:uppercase;color:var(--primary);margin-bottom:8px;">
                                    Membros integrantes ({{ $comissao->membros->count() }})
                                </div>

                                @forelse($comissao->membros as $membro)
                                    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;background:var(--bg-surface);padding:8px 10px;border-radius:8px;border:1px solid var(--border-color);margin-bottom:6px;">
                                        <div>
                                            <strong>{{ $membro->funcionario->funcionario->name ?? 'Funcionário sem nome' }}</strong>
                                            <span class="badge badge-orange">{{ $membro->funcao }}</span>
                                        </div>
                                        @if(Auth::user()->isPedagogico)
                                        <form method="POST" action="{{ route('Comissoes.membro.destroy', $membro->id) }}"
                                            onsubmit="return confirm('Remover este membro da comissão?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline" style="padding:5px 8px;color:#dc2626;">
                                                Remover
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                @empty
                                    <p class="card-subtitle">Nenhum membro registado nesta comissão.</p>
                                @endforelse

                                <button type="button" class="btn btn-soft" style="width:100%;margin-top:10px;"
                                    onclick="openMemberModal({{ $comissao->id }})">
                                    + Adicionar membro
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        @section('conteudo')
            <div class="modal-head">
                <div>
                    <span class="badge badge-orange">Direção Pedagógica • RF-8</span>
                    <h3 id="commission-modal-title" style="font-size:18px;font-weight:800;margin-top:6px;">Criar Comissão de Avaliação</h3>
                </div>
                <button type="button" class="modal-close-x" onclick="forceCloseRegisterModal()" title="Fechar">
                    <svg class="svg-icon" viewBox="0 0 24 24">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                </button>
            </div>

            <form id="commission-form" method="POST" action="{{ route('Comissoes.store') }}">
                @csrf
                <input type="hidden" name="_method" value="POST">
                <div class="form-group">
                    <label class="form-label" for="commission-designacao">Designação da Comissão</label>
                    <input type="text" id="commission-designacao" name="designacao" class="form-control"
                        maxlength="30" placeholder="Ex: Comissão de Verificação de Pautas" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="commission-cordenador">Coordenador da Comissão</label>
                    <select id="commission-cordenador" name="cordenador_id" class="form-control" required>
                        <option value="">-- Seleccionar coordenador --</option>
                        @foreach($funcionarios as $funcionario)
                            <option value="{{ $funcionario->id }}">
                                {{ $funcionario->funcionario->name ?? 'Funcionário sem nome' }}
                                · {{ $funcionario->tipo }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="commission-estado">Estado</label>
                    <select id="commission-estado" name="estado" class="form-control" required>
                        <option value="Ativa">Ativa</option>
                        <option value="Em Constituição">Em Constituição</option>
                        <option value="Inativa">Inativa</option>
                    </select>
                </div>
                <div class="modal-actions-row">
                    <button type="button" class="btn btn-outline" onclick="forceCloseRegisterModal()">Cancelar</button>
                    <button id="commission-submit" type="submit" class="btn btn-primary">Criar Comissão</button>
                </div>
            </form>
        @endsection

        @push('modals')
            <div id="member-modal-backdrop" class="center-modal-backdrop hidden" onclick="closeMemberModal(event)">
                <div class="center-modal-card" onclick="event.stopPropagation()">
                    <div class="modal-head">
                        <div>
                            <span class="badge badge-orange">Membros da Comissão • RF-8</span>
                            <h3 style="font-size:18px;font-weight:800;margin-top:6px;">Adicionar Membro</h3>
                        </div>
                        <button type="button" class="modal-close-x" onclick="closeMemberModal()" title="Fechar">
                            <svg class="svg-icon" viewBox="0 0 24 24">
                                <line x1="18" y1="6" x2="6" y2="18" />
                                <line x1="6" y1="6" x2="18" y2="18" />
                            </svg>
                        </button>
                    </div>

                    <form id="member-form" method="POST" action="">
                        @csrf
                        <div class="form-group">
                            <label class="form-label" for="member-funcionario">Funcionário / Professor</label>
                            <select id="member-funcionario" name="funcionario_id" class="form-control" required>
                                <option value="">-- Seleccionar funcionário --</option>
                                @foreach($funcionarios as $funcionario)
                                    <option value="{{ $funcionario->id }}">
                                        {{ $funcionario->funcionario->name ?? 'Funcionário sem nome' }}
                                        · {{ $funcionario->tipo }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="member-funcao">Função na Comissão</label>
                            <select id="member-funcao" name="funcao" class="form-control" required>
                                <option value="Presidente">Presidente</option>
                                <option value="Relator">Relator</option>
                                <option value="Vogal">Vogal</option>
                            </select>
                        </div>
                        <div class="modal-actions-row">
                            <button type="button" class="btn btn-outline" onclick="closeMemberModal()">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Adicionar à Comissão</button>
                        </div>
                    </form>
                </div>
            </div>
        @endpush
    @endsection

    <script>
        const commissionUpdateTemplate = @json(route('Comissoes.update', ['Comisso' => '__ID__']));
        const memberStoreTemplate = @json(route('Comissoes.membro.store', ['comissao' => '__ID__']));

        function openCommissionModal(button = null) {
            const form = document.getElementById('commission-form');
            const method = form.querySelector('[name="_method"]');
            const title = document.getElementById('commission-modal-title');
            const submit = document.getElementById('commission-submit');

            form.reset();
            method.value = 'POST';
            form.action = @json(route('Comissoes.store'));
            title.textContent = 'Criar Comissão de Avaliação';
            submit.textContent = 'Criar Comissão';

            if (button) {
                method.value = 'PUT';
                form.action = commissionUpdateTemplate.replace('__ID__', button.dataset.id);
                title.textContent = 'Editar Comissão de Avaliação';
                submit.textContent = 'Salvar Alterações';
                document.getElementById('commission-designacao').value = button.dataset.designacao;
                document.getElementById('commission-cordenador').value = button.dataset.cordenador;
                document.getElementById('commission-estado').value = button.dataset.estado;
            }

            document.getElementById('register-modal-backdrop').classList.remove('hidden');
        }

        function openMemberModal(comissaoId) {
            const form = document.getElementById('member-form');
            form.reset();
            form.action = memberStoreTemplate.replace('__ID__', comissaoId);
            document.getElementById('member-modal-backdrop').classList.remove('hidden');
        }

        function closeMemberModal(event) {
            if (event && event.target !== event.currentTarget) {
                return;
            }
            document.getElementById('member-modal-backdrop').classList.add('hidden');
        }
    </script>
</x-app-layout>
