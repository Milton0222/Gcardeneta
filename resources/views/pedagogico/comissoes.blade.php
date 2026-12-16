<x-app-layout>
    @section('modulo-title')
    <h2 id="admin-section-title" class="header-page-title">Comissões de Avaliação & Membros (RF-8)</h2>
    <p id="admin-section-sub" class="header-page-sub">Criação de comissões de verificação de pautas e designação de membros</p>
    @endsection

    @section('content')
    <div class="card-header">
        <div>
            <h3 class="card-title">Comissões de Avaliação de Notas (${comissoesData.length})</h3>
            <p class="card-subtitle">Conferência e validação de mini-pautas antes da homologação</p>
        </div>
        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
            <button type="button" class="btn btn-soft" onclick="openRegisterModalMembro()">
                + Adicionar Membro na Comissão
            </button>
            <button type="button" class="btn btn-primary" onclick="openRegisterModal()">
                + Criar Nova Comissão
            </button>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 16px;">

        <div style="border: 1px solid var(--border-color); border-left: 4px solid var(--primary); border-radius: 12px; padding: 16px; background: var(--bg-surface-alt);">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 8px; margin-bottom: 10px;">
                <div>
                    <strong style="font-size: 14px; display: block;">${c.designacao}</strong>
                    <span style="font-size: 11.5px; color: var(--text-muted);">${c.trimestre} • Criada em ${c.data}</span>
                </div>
                <span class="badge badge-success">${c.estado}</span>
            </div>

            <div style="margin-top: 12px; padding-top: 10px; border-top: 1px solid var(--border-color);">
                <div style="font-size: 11px; font-weight: 800; text-transform: uppercase; color: var(--primary); margin-bottom: 6px;">
                    Membros Integrantes (${c.membros.length}):
                </div>
                <ul style="list-style: none; display: flex; flex-direction: column; gap: 5px; font-size: 12.5px;">
                    <!--lista de membros-->
                    <li style="display: flex; justify-content: space-between; background: var(--bg-surface); padding: 6px 10px; border-radius: 6px; border: 1px solid var(--border-color);">
                        <span><strong>${m.nome}</strong></span>
                        <span class="badge badge-orange">${m.funcao}</span>
                    </li>

                </ul>
            </div>

            <button type="button" class="btn btn-outline" style="width: 100%; margin-top: 12px; padding: 7px;" onclick="openRegisterModal('membro-comissao', ${c.id})">
                + Adicionar Membro a esta Comissão
            </button>
        </div>

    </div>
    @section('conteudo')
    <div class="modal-head">
        <div>
            <span class="badge badge-orange">Direção Pedagógica • RF-8</span>
            <h3 style="font-size: 18px; font-weight: 800; margin-top: 6px;">Criar Comissão de Avaliação</h3>
        </div>
        <button type="button" class="modal-close-x" onclick="forceCloseRegisterModal()" title="Fechar">
            <svg class="svg-icon" viewBox="0 0 24 24">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>
    <form onsubmit="saveComissaoModal(event)">
        <div class="form-group">
            <label class="form-label">Designação da Comissão</label>
            <input type="text" id="m-com-desig" class="form-control" placeholder="Ex: Comissão de Verificação de Pautas Finais" required>
        </div>
        <div class="form-row-2">
            <div class="form-group">
                <label class="form-label">Trimestre / Período</label>
                <select id="m-com-trim" class="form-control" required>
                    <option value="3.º Trimestre / 2026">3.º Trimestre / 2026</option>
                    <option value="2.º Trimestre / 2026">2.º Trimestre / 2026</option>
                    <option value="1.º Trimestre / 2026">1.º Trimestre / 2026</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Data de Criação</label>
                <input type="date" id="m-com-data" class="form-control" value="2026-11-27" required>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Estado</label>
            <select id="m-com-estado" class="form-control" required>
                <option value="Ativa">Ativa</option>
                <option value="Em Constituição">Em Constituição</option>
            </select>
        </div>
        <div class="modal-actions-row">
            <button type="button" class="btn btn-outline" onclick="forceCloseRegisterModal()">Cancelar</button>
            <button type="submit" class="btn btn-primary">Criar Comissão</button>
        </div>
    </form>

   

   

    @endsection
 <!--modal membro comissao-->
    <div id="register-modal-backdropcm" class="center-modal-backdrop hidden" onclick="closeRegisterModal(event)">
        <div class="center-modal-card" onclick="event.stopPropagation()">
            <div id="register-modal-content">
                 <div class="modal-head">
        <div>
            <span class="badge badge-orange">Tabela comissao_membros • RF-8</span>
            <h3 style="font-size: 18px; font-weight: 800; margin-top: 6px;">Adicionar Membro na Comissão</h3>
        </div>
        <button type="button" class="modal-close-x" onclick="closeRegisterModalMembro()" title="Fechar">
            <svg class="svg-icon" viewBox="0 0 24 24">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>
    <form onsubmit="saveMembroComissaoModal(event)">
        <div class="form-group">
            <label class="form-label">Selecionar Comissão de Avaliação</label>
            <select id="m-mem-comissao" class="form-control" required>${comOptions}</select>
        </div>
        <div class="form-group">
            <label class="form-label">Selecionar Funcionário / Professor</label>
            <select id="m-mem-func" class="form-control" required>${funcOptions}</select>
        </div>
        <div class="form-group">
            <label class="form-label">Função na Comissão</label>
            <select id="m-mem-funcao" class="form-control" required>
                <option value="Presidente">Presidente</option>
                <option value="Relator">Relator</option>
                <option value="Vogal">Vogal</option>
            </select>
        </div>
        <div class="modal-actions-row">
            <button type="button" class="btn btn-outline" onclick="closeRegisterModalMembro()">Cancelar</button>
            <button type="submit" class="btn btn-primary">Adicionar à Comissão</button>
        </div>
    </form>

            </div>
        </div>
    </div>
    @endsection
</x-app-layout>
<script>
    function openRegisterModalMembro(){
      document.getElementById('register-modal-backdropcm').classList.remove('hidden');
    }
    function closeRegisterModalMembro(){
      document.getElementById('register-modal-backdropcm').classList.add('hidden');
    }
</script>