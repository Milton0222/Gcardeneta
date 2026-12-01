  // -----------------------------------------------------------------------
    // 1. BASE DE DADOS EM MEMÓRIA (ALINHADA COM O DIAGRAMA ER DO CAPÍTULO 3)
    // -----------------------------------------------------------------------
    const turmasData = [
      { id: 1, designacao: 'Turma A', classe: '7.ª Classe', turno: 'Manhã', sala: 'Sala 01', qtd: 48, coordenador: 'Prof.ª Teresa Mateus' },
      { id: 2, designacao: 'Turma B', classe: '7.ª Classe', turno: 'Tarde', sala: 'Sala 02', qtd: 46, coordenador: 'Prof. Domingos Silva' },
      { id: 3, designacao: 'Turma A', classe: '8.ª Classe', turno: 'Manhã', sala: 'Sala 05', qtd: 50, coordenador: 'Prof. Manuel António' },
      { id: 4, designacao: 'Turma B', classe: '8.ª Classe', turno: 'Tarde', sala: 'Sala 06', qtd: 45, coordenador: 'Prof.ª Esperança Neto' },
      { id: 5, designacao: 'Turma A', classe: '9.ª Classe', turno: 'Manhã', sala: 'Sala 09', qtd: 44, coordenador: 'Prof. Carlos Quibeta' }
    ];

    const funcionariosData = [
      { id: 1, nome: 'Dr. Fernando Almeida', tipo: 'Diretor Pedagógico', especialidade: 'Administração Escolar', telefone: '+244 923 450 112', email: 'diretor.pedagogico@colegioquibaula.ed.ao' },
      { id: 2, nome: 'Sra. Cláudia Neves', tipo: 'Secretaria Pedagógica', especialidade: 'Gestão Académica', telefone: '+244 923 450 115', email: 'secretaria@colegioquibaula.ed.ao' },
      { id: 3, nome: 'Prof. Manuel António', tipo: 'Professor', especialidade: 'Matemática e Física', telefone: '+244 931 882 104', email: 'prof.manuel@colegioquibaula.ed.ao' },
      { id: 4, nome: 'Prof.ª Teresa Mateus', tipo: 'Professor', especialidade: 'Língua Portuguesa', telefone: '+244 924 110 340', email: 'teresa.mateus@colegioquibaula.ed.ao' },
      { id: 5, nome: 'Prof. Carlos Quibeta', tipo: 'Professor', especialidade: 'Biologia e Química', telefone: '+244 952 601 229', email: 'carlos.quibeta@colegioquibaula.ed.ao' }
    ];

    const disciplinasData = [
      { id: 1, nome: 'Matemática', carga_horaria: 5, classe: '8.ª Classe', professor: 'Prof. Manuel António', turma: 'Turma A' },
      { id: 2, nome: 'Língua Portuguesa', carga_horaria: 5, classe: '8.ª Classe', professor: 'Prof.ª Teresa Mateus', turma: 'Turma A' },
      { id: 3, nome: 'Física', carga_horaria: 3, classe: '8.ª Classe', professor: 'Prof. Manuel António', turma: 'Turma A' },
      { id: 4, nome: 'Biologia', carga_horaria: 3, classe: '9.ª Classe', professor: 'Prof. Carlos Quibeta', turma: 'Turma A' }
    ];

    const alunosData = [
      { id: 1, nome: 'Ana Bela Muachissengue', genero: 'Feminino', nascimento: '2012-04-15', turma: '8.ª Classe - Turma A', encarregado: 'Sr. Pedro Muachissengue', parentesco: 'Pai', telefone: '+244 923 111 222', modalidade: 'Matrícula Normal' },
      { id: 2, nome: 'Carlos Alberto Nunda', genero: 'Masculino', nascimento: '2012-08-22', turma: '8.ª Classe - Turma A', encarregado: 'Sra. Maria Nunda', parentesco: 'Mãe', telefone: '+244 924 333 444', modalidade: 'Matrícula Normal' },
      { id: 3, nome: 'João Carlos Cassinda', genero: 'Masculino', nascimento: '2012-02-10', turma: '8.ª Classe - Turma A', encarregado: 'Sr. António Cassinda', parentesco: 'Pai', telefone: '+244 923 450 998', modalidade: 'Matrícula Normal' },
      { id: 4, nome: 'Luísa Cambinda', genero: 'Feminino', nascimento: '2013-06-03', turma: '7.ª Classe - Turma A', encarregado: 'Sr. José Cambinda', parentesco: 'Tio', telefone: '+244 951 777 888', modalidade: 'Fora de Prazo' }
    ];

    const comissoesData = [
      {
        id: 1,
        designacao: 'Comissão de Conferência do I Ciclo (7.ª e 8.ª Classes)',
        trimestre: '3.º Trimestre / 2026',
        data: '2026-11-20',
        estado: 'Ativa',
        membros: [
          { nome: 'Prof. Manuel António', funcao: 'Presidente' },
          { nome: 'Prof.ª Teresa Mateus', funcao: 'Relator' },
          { nome: 'Sra. Cláudia Neves', funcao: 'Vogal' }
        ]
      },
      {
        id: 2,
        designacao: 'Comissão de Exames da 9.ª Classe',
        trimestre: '3.º Trimestre / 2026',
        data: '2026-11-24',
        estado: 'Ativa',
        membros: [
          { nome: 'Prof. Carlos Quibeta', funcao: 'Presidente' },
          { nome: 'Dr. Fernando Almeida', funcao: 'Vogal' }
        ]
      }
    ];

    const pautaDatabase = {
      '8-A': [
        { num: '01', name: 'Ana Bela Muachissengue', mac: 14.5, npt: 15.5, mt1: 14.0, mt2: 14.5, faltas: 1, otherDef: [] },
        { num: '02', name: 'Carlos Alberto Nunda', mac: 8.0, npt: 9.0, mt1: 8.5, mt2: 8.5, faltas: 4, otherDef: ['Língua Portuguesa'] },
        { num: '03', name: 'Domingas Cassinda', mac: 12.5, npt: 13.5, mt1: 12.0, mt2: 13.0, faltas: 0, otherDef: [] },
        { num: '04', name: 'João Carlos Cassinda', mac: 14.0, npt: 15.0, mt1: 14.5, mt2: 14.5, faltas: 2, otherDef: [] },
        { num: '05', name: 'Mariana Tchivela', mac: 16.0, npt: 17.0, mt1: 16.0, mt2: 16.5, faltas: 0, otherDef: [] }
      ],
      '8-B': [
        { num: '01', name: 'António Kapenda', mac: 11.0, npt: 12.0, mt1: 11.5, mt2: 11.5, faltas: 2, otherDef: [] },
        { num: '02', name: 'Esperança Lourenço', mac: 13.5, npt: 14.5, mt1: 13.0, mt2: 14.0, faltas: 1, otherDef: [] }
      ],
      '7-A': [
        { num: '01', name: 'Isabel Chivela', mac: 13.0, npt: 14.0, mt1: 13.5, mt2: 13.5, faltas: 1, otherDef: [] },
        { num: '02', name: 'Luísa Cambinda', mac: 11.5, npt: 12.5, mt1: 11.0, mt2: 12.0, faltas: 0, otherDef: [] }
      ],
      '7-B': [
        { num: '01', name: 'Rosa Domingos', mac: 15.0, npt: 14.0, mt1: 14.5, mt2: 14.5, faltas: 0, otherDef: [] }
      ],
      '9-A': [
        { num: '01', name: 'Beatriz Lombe', mac: 15.0, npt: 16.0, mt1: 15.5, mt2: 15.5, faltas: 0, otherDef: [] },
        { num: '02', name: 'Francisco Tchimboto', mac: 7.0, npt: 8.0, mt1: 7.5, mt2: 7.5, faltas: 3, otherDef: ['Química'] },
        { num: '03', name: 'Helena Ngueve', mac: 4.0, npt: 4.5, mt1: 4.0, mt2: 4.2, faltas: 7, otherDef: ['Física'] }
      ],
      '9-B': [
        { num: '01', name: 'Samuel Gando', mac: 16.5, npt: 17.5, mt1: 16.5, mt2: 17.0, faltas: 0, otherDef: [] }
      ]
    };

    const homologatedPautas = {};
    let currentSubSection = 'sec-turmas';

    const systemLogs = [
      { time: 'Hoje, 14:32', user: 'Prof. Manuel António', module: 'Caderneta Escolar', detail: 'Lançou notas MAC/NPT da 8.ª Classe Turma A (Matemática).' },
      { time: 'Hoje, 11:15', user: 'Dr. Fernando Almeida', module: 'Homologação', detail: 'Homologou a Mini-Pauta de Biologia da 7.ª Classe Turma A.' },
      { time: 'Hoje, 09:40', user: 'Sr. António Cassinda', module: 'Encarregado', detail: 'Submeteu pedido de revisão de nota em Física (João Cassinda).' },
      { time: 'Ontem, 16:05', user: 'Sra. Cláudia Neves', module: 'Secretaria', detail: 'Registou matrícula fora de prazo: Luísa Cambinda (7.ª A).' }
    ];

    let currentUser = {
      name: 'Dr. Fernando Almeida',
      role: 'Diretor Pedagógico',
      email: 'diretor.pedagogico@colegioquibaula.ed.ao',
      initials: 'FA',
      department: 'Direção Pedagógica • Colégio da Quibaúla',
      phone: '+244 923 450 112'
    };

    const userPresets = {
      diretor: { name: 'Dr. Fernando Almeida', role: 'Diretor Pedagógico', email: 'diretor.pedagogico@colegioquibaula.ed.ao', initials: 'FA', department: 'Direção Pedagógica', phone: '+244 923 450 112' },
      secretaria: { name: 'Sra. Cláudia Neves', role: 'Secretaria Pedagógica', email: 'secretaria@colegioquibaula.ed.ao', initials: 'CN', department: 'Secretaria Académica', phone: '+244 923 450 115' },
      professor: { name: 'Prof. Manuel António', role: 'Professor • Matemática', email: 'prof.manuel@colegioquibaula.ed.ao', initials: 'PM', department: 'Coordenação de Ciências Exatas', phone: '+244 931 882 104' },
      encarregado: { name: 'Sr. António Cassinda', role: 'Encarregado de Educação', email: 'antonio.cassinda@gmail.com', initials: 'AC', department: 'Encarregado (Educando: João Cassinda - 8.ª A)', phone: '+244 923 450 998' }
    };

    // -----------------------------------------------------------------------
    // 2. NAVEGAÇÃO ENTRE VISTAS & AUTENTICAÇÃO
    // -----------------------------------------------------------------------
    function switchMainView(viewId) {
      ['landing', 'login', 'admin'].forEach(v => {
        document.getElementById(`view-${v}`).classList.add('hidden');
        const btn = document.getElementById(`top-btn-${v}`);
        if (btn) btn.classList.remove('active');
      });
      document.getElementById(`view-${viewId}`).classList.remove('hidden');
      const activeBtn = document.getElementById(`top-btn-${viewId}`);
      if (activeBtn) activeBtn.classList.add('active');
      closeAllPopovers();
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function fillLoginPreset(key) {
      const p = userPresets[key];
      if (!p) return;
      document.getElementById('login-profile').value = key;
      document.getElementById('login-email').value = p.email;
      document.getElementById('login-pwd').value = 'Quibaula@2026';
      document.getElementById('err-email').classList.add('hidden');
      document.getElementById('err-pwd').classList.add('hidden');
    }

    function togglePwdView() {
      const inp = document.getElementById('login-pwd');
      inp.type = inp.type === 'password' ? 'text' : 'password';
    }

    function submitLoginForm(e) {
      e.preventDefault();
      const key = document.getElementById('login-profile').value;
      const email = document.getElementById('login-email').value.trim();
      const pwd = document.getElementById('login-pwd').value.trim();

      document.getElementById('err-email').classList.add('hidden');
      document.getElementById('err-pwd').classList.add('hidden');

      let ok = true;
      if (!email || !email.includes('@')) {
        document.getElementById('err-email').classList.remove('hidden');
        ok = false;
      }
      if (!pwd || pwd.length < 6) {
        document.getElementById('err-pwd').classList.remove('hidden');
        ok = false;
      }
      if (!ok) return;

      quickLogin(key, 'dashboard', email);
    }

    function quickLogin(profileKey, targetSection = 'dashboard', customEmail = null) {
      const preset = userPresets[profileKey] || userPresets.diretor;
      currentUser = { ...preset, email: customEmail || preset.email };

      document.getElementById('hdr-avatar').textContent = currentUser.initials;
      document.getElementById('hdr-user-name').textContent = currentUser.name;
      document.getElementById('hdr-user-role').textContent = currentUser.role;

      switchMainView('admin');
      if (targetSection === 'dashboard' || targetSection === 'pauta-consulta') {
        openAdminSection(targetSection, document.getElementById(targetSection === 'dashboard' ? 'nav-dashboard' : 'sub-pauta-consulta'));
      } else {
        openAdminSection(targetSection, document.getElementById(`sub-${targetSection}`));
      }

      pushSystemLog(currentUser.name, 'Autenticação', `Iniciou sessão (${currentUser.role}).`);
      showToast(`Bem-vindo(a), ${currentUser.name}!`);
    }

    function logoutSession() {
      pushSystemLog(currentUser.name, 'Segurança', 'Terminou sessão com segurança.');
      closeAllPopovers();
      switchMainView('login');
      showToast('Sessão encerrada com segurança.');
    }

    // -----------------------------------------------------------------------
    // 3. SIDEBAR DROPDOWNS & HEADER POPOVERS
    // -----------------------------------------------------------------------
    function toggleSidebarDropdown(groupId) {
      const group = document.getElementById(groupId);
      if (group) group.classList.toggle('open');
    }

    function toggleMobileSidebar() {
      document.getElementById('admin-sidebar').classList.toggle('open');
      document.getElementById('sidebar-backdrop').classList.toggle('hidden');
    }

    function toggleHeaderPopover(popoverId) {
      const target = document.getElementById(popoverId);
      const isHidden = target.classList.contains('hidden');
      closeAllPopovers();
      if (isHidden) target.classList.remove('hidden');
    }

    function closeAllPopovers() {
      document.querySelectorAll('.popover-panel').forEach(p => p.classList.add('hidden'));
    }

    document.addEventListener('click', (e) => {
      if (!e.target.closest('.header-dropdown-wrap')) {
        closeAllPopovers();
      }
    });

    function toggleThemeMode() {
      document.body.classList.toggle('dark-theme');
      const isDark = document.body.classList.contains('dark-theme');
      document.getElementById('theme-toggle-label').textContent = isDark ? 'Mudar Tema (Claro Laranja)' : 'Mudar Tema (Escuro)';
      closeAllPopovers();
      showToast(isDark ? 'Tema Escuro ativado.' : 'Tema Claro (Laranja Institucional) ativado.');
    }

    // -----------------------------------------------------------------------
    // 4. NAVEGAÇÃO ENTRE DASHBOARD E SUBMÓDULOS (COM TABELAS & MODAIS)
    // -----------------------------------------------------------------------
    function openAdminSection(sectionKey, triggerEl) {
      document.querySelectorAll('.nav-item-btn, .dropdown-sub-btn').forEach(el => el.classList.remove('active'));
      if (triggerEl) triggerEl.classList.add('active');

      const mainDash = document.getElementById('sec-dashboard-main');
      const subView = document.getElementById('sec-subservice-view');
      const chartsRow = document.getElementById('dashboard-charts-row');

      if (sectionKey === 'dashboard') {
        mainDash.classList.remove('hidden');
        chartsRow.classList.remove('hidden');
        subView.classList.add('hidden');
        document.getElementById('admin-section-title').textContent = 'Dashboard Estatístico';
        document.getElementById('admin-section-sub').textContent = 'Indicadores académicos e consulta rápida de pautas • Ano Letivo 2026';
      } else if (sectionKey === 'pauta-consulta') {
        mainDash.classList.remove('hidden');
        chartsRow.classList.add('hidden');
        subView.classList.add('hidden');
        document.getElementById('admin-section-title').textContent = 'Consulta de Pauta e Avaliações';
        document.getElementById('admin-section-sub').textContent = 'Filtros por Classe, Turma, Disciplina MED e Trimestre';
      } else {
        currentSubSection = sectionKey;
        mainDash.classList.add('hidden');
        subView.classList.remove('hidden');
        renderSubServiceContent(sectionKey);
      }

      if (window.innerWidth <= 992) {
        document.getElementById('admin-sidebar').classList.remove('open');
        document.getElementById('sidebar-backdrop').classList.add('hidden');
      }
    }

    function updateDashboardCounters() {
      document.getElementById('kpi-total-alunos').textContent = (1196 + alunosData.length).toLocaleString('pt-PT');
      document.getElementById('kpi-total-turmas').textContent = `${19 + turmasData.length} Turmas • 7.ª a 9.ª Classes`;
      document.getElementById('kpi-total-func').textContent = 46 + funcionariosData.length;
      document.getElementById('kpi-total-disc').textContent = `${9 + disciplinasData.length} Disciplinas MED Ativas`;
      document.getElementById('kpi-total-comissoes').textContent = comissoesData.length;
      const totalMembros = comissoesData.reduce((acc, c) => acc + c.membros.length, 0);
      document.getElementById('kpi-total-membros').textContent = `${totalMembros} Membros Designados`;
    }

    function renderSubServiceContent(key) {
      const container = document.getElementById('subservice-container');

      if (key === 'sec-turmas') {
        document.getElementById('admin-section-title').textContent = 'Gestão de Turmas (RF-1)';
        document.getElementById('admin-section-sub').textContent = 'Organização das turmas, salas, turnos e coordenadores de turma';
        container.innerHTML = `
          <div class="card-header">
            <div>
              <h3 class="card-title">Turmas Registadas (${turmasData.length})</h3>
              <p class="card-subtitle">7.ª, 8.ª e 9.ª Classes • Turnos Manhã e Tarde</p>
            </div>
            <button type="button" class="btn btn-primary" onclick="openRegisterModal('turma')">
              + Registar Nova Turma
            </button>
          </div>
          <div class="table-responsive">
            <table>
              <thead>
                <tr><th>Classe</th><th>Designação</th><th>Turno</th><th>Sala</th><th class="text-center">Capacidade</th><th>Coordenador de Turma</th></tr>
              </thead>
              <tbody>
                ${turmasData.map(t => `
                  <tr>
                    <td><strong>${t.classe}</strong></td>
                    <td><span class="badge badge-orange">${t.designacao}</span></td>
                    <td>${t.turno}</td>
                    <td>${t.sala}</td>
                    <td class="text-center">${t.qtd} alunos</td>
                    <td><strong>${t.coordenador}</strong></td>
                  </tr>
                `).join('')}
              </tbody>
            </table>
          </div>
        `;
      } else if (key === 'sec-disciplinas') {
        document.getElementById('admin-section-title').textContent = 'Gestão de Disciplinas (RF-2)';
        document.getElementById('admin-section-sub').textContent = 'Matriz curricular do MED Angola e alocação de docentes';
        container.innerHTML = `
          <div class="card-header">
            <div>
              <h3 class="card-title">Disciplinas & Alocação Docente (${disciplinasData.length})</h3>
              <p class="card-subtitle">Plano de estudos emanado pelo Ministério da Educação</p>
            </div>
            <button type="button" class="btn btn-primary" onclick="openRegisterModal('disciplina')">
              + Registar Nova Disciplina
            </button>
          </div>
          <div class="table-responsive">
            <table>
              <thead>
                <tr><th>Disciplina</th><th class="text-center">Carga Horária</th><th>Classe</th><th>Turma</th><th>Professor Atribuído</th></tr>
              </thead>
              <tbody>
                ${disciplinasData.map(d => `
                  <tr>
                    <td><strong>${d.nome}</strong></td>
                    <td class="text-center">${d.carga_horaria}h / semana</td>
                    <td>${d.classe}</td>
                    <td><span class="badge badge-orange">${d.turma}</span></td>
                    <td><strong>${d.professor}</strong></td>
                  </tr>
                `).join('')}
              </tbody>
            </table>
          </div>
        `;
      } else if (key === 'sec-alunos') {
        document.getElementById('admin-section-title').textContent = 'Gestão de Alunos & Matrículas (RF-3)';
        document.getElementById('admin-section-sub').textContent = 'Inscrição de alunos, vínculo familiar e estado académico';
        container.innerHTML = `
          <div class="card-header">
            <div>
              <h3 class="card-title">Fichas de Matrícula de Alunos (${alunosData.length})</h3>
              <p class="card-subtitle">Registo nominal e encarregados de educação vinculados</p>
            </div>
            <button type="button" class="btn btn-primary" onclick="openRegisterModal('aluno')">
              + Registar Novo Aluno
            </button>
          </div>
          <div class="table-responsive">
            <table>
              <thead>
                <tr><th>Nome Completo</th><th>Género</th><th>Turma</th><th>Encarregado (${'Parentesco'})</th><th>Contacto</th><th>Modalidade</th></tr>
              </thead>
              <tbody>
                ${alunosData.map(a => `
                  <tr>
                    <td><strong>${a.nome}</strong></td>
                    <td>${a.genero}</td>
                    <td><span class="badge badge-orange">${a.turma}</span></td>
                    <td>${a.encarregado} <small style="color:var(--text-muted);">(${a.parentesco})</small></td>
                    <td>${a.telefone}</td>
                    <td><span class="badge ${a.modalidade === 'Matrícula Normal' ? 'badge-success' : 'badge-warning'}">${a.modalidade}</span></td>
                  </tr>
                `).join('')}
              </tbody>
            </table>
          </div>
        `;
      } else if (key === 'sec-funcionarios') {
        document.getElementById('admin-section-title').textContent = 'Gestão de Funcionários & Docentes';
        document.getElementById('admin-section-sub').textContent = 'Cadastro de professores, secretaria pedagógica e direção';
        container.innerHTML = `
          <div class="card-header">
            <div>
              <h3 class="card-title">Corpo Docente e Administrativo (${funcionariosData.length})</h3>
              <p class="card-subtitle">Quadro de pessoal ativo do Colégio da Quibaúla</p>
            </div>
            <button type="button" class="btn btn-primary" onclick="openRegisterModal('funcionario')">
              + Registar Funcionário
            </button>
          </div>
          <div class="table-responsive">
            <table>
              <thead>
                <tr><th>Nome Completo</th><th>Cargo / Tipo</th><th>Especialidade</th><th>Telefone</th><th>E-mail Institucional</th></tr>
              </thead>
              <tbody>
                ${funcionariosData.map(f => `
                  <tr>
                    <td><strong>${f.nome}</strong></td>
                    <td><span class="badge badge-orange">${f.tipo}</span></td>
                    <td>${f.especialidade}</td>
                    <td>${f.telefone}</td>
                    <td>${f.email}</td>
                  </tr>
                `).join('')}
              </tbody>
            </table>
          </div>
        `;
      } else if (key === 'dir-comissao') {
        document.getElementById('admin-section-title').textContent = 'Comissões de Avaliação & Membros (RF-8)';
        document.getElementById('admin-section-sub').textContent = 'Criação de comissões de verificação de pautas e designação de membros';
        container.innerHTML = `
          <div class="card-header">
            <div>
              <h3 class="card-title">Comissões de Avaliação de Notas (${comissoesData.length})</h3>
              <p class="card-subtitle">Conferência e validação de mini-pautas antes da homologação</p>
            </div>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
              <button type="button" class="btn btn-soft" onclick="openRegisterModal('membro-comissao')">
                + Adicionar Membro na Comissão
              </button>
              <button type="button" class="btn btn-primary" onclick="openRegisterModal('comissao')">
                + Criar Nova Comissão
              </button>
            </div>
          </div>

          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 16px;">
            ${comissoesData.map(c => `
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
                    ${c.membros.map(m => `
                      <li style="display: flex; justify-content: space-between; background: var(--bg-surface); padding: 6px 10px; border-radius: 6px; border: 1px solid var(--border-color);">
                        <span><strong>${m.nome}</strong></span>
                        <span class="badge badge-orange">${m.funcao}</span>
                      </li>
                    `).join('')}
                  </ul>
                </div>

                <button type="button" class="btn btn-outline" style="width: 100%; margin-top: 12px; padding: 7px;" onclick="openRegisterModal('membro-comissao', ${c.id})">
                  + Adicionar Membro a esta Comissão
                </button>
              </div>
            `).join('')}
          </div>
        `;
      } else if (key === 'adm-logs') {
        document.getElementById('admin-section-title').textContent = 'Logs de Auditoria do Sistema (RF-12)';
        document.getElementById('admin-section-sub').textContent = 'Registo cronológico de operações críticas';
        container.innerHTML = `
          <div class="card-header">
            <div>
              <h3 class="card-title">Trilha de Auditoria (${systemLogs.length} registos)</h3>
              <p class="card-subtitle">Monitorização de integridade e segurança da informação</p>
            </div>
            <span class="badge badge-success">Auditoria Ativa</span>
          </div>
          <div class="table-responsive">
            <table>
              <thead>
                <tr><th>Data / Hora</th><th>Utilizador</th><th>Módulo</th><th>Descrição</th></tr>
              </thead>
              <tbody>
                ${systemLogs.map(l => `
                  <tr>
                    <td style="font-weight: 700; color: var(--primary);">${l.time}</td>
                    <td><strong>${l.user}</strong></td>
                    <td><span class="badge badge-orange">${l.module}</span></td>
                    <td>${l.detail}</td>
                  </tr>
                `).join('')}
              </tbody>
            </table>
          </div>
        `;
      } else if (key === 'enc-boletim') {
        document.getElementById('admin-section-title').textContent = 'Boletim Escolar Digital (RF-11)';
        document.getElementById('admin-section-sub').textContent = 'Educando: João Carlos Cassinda • 8.ª Classe - Turma A';
        container.innerHTML = `
          <div class="card-header">
            <div>
              <h3 class="card-title">Boletim Individual de Aproveitamento</h3>
              <p class="card-subtitle">Consulta em tempo real pelo Encarregado de Educação</p>
            </div>
            <button class="btn btn-primary" onclick="openAdminSection('pauta-consulta', document.getElementById('sub-pauta-consulta'))">Ver Pauta Geral</button>
          </div>
          <div class="table-responsive">
            <table>
              <thead>
                <tr><th>Disciplina</th><th class="text-center">MAC</th><th class="text-center">NPT</th><th class="text-center">MT1</th><th class="text-center">MT2</th><th class="text-center">MF</th><th class="text-center">Situação</th></tr>
              </thead>
              <tbody>
                <tr><td><strong>Língua Portuguesa</strong></td><td class="text-center">13,0</td><td class="text-center">13,5</td><td class="text-center">12,5</td><td class="text-center">13,0</td><td class="text-center"><strong>13,0</strong></td><td class="text-center"><span class="badge badge-success">Positiva</span></td></tr>
                <tr><td><strong>Matemática</strong></td><td class="text-center">14,0</td><td class="text-center">15,0</td><td class="text-center">14,5</td><td class="text-center">14,5</td><td class="text-center"><strong>14,5</strong></td><td class="text-center"><span class="badge badge-success">Positiva</span></td></tr>
                <tr><td><strong>Física</strong></td><td class="text-center">8,5</td><td class="text-center">9,0</td><td class="text-center">9,0</td><td class="text-center">8,5</td><td class="text-center"><strong>8,8</strong></td><td class="text-center"><span class="badge badge-warning">Deficiência</span></td></tr>
                <tr><td><strong>Biologia</strong></td><td class="text-center">15,0</td><td class="text-center">14,0</td><td class="text-center">14,0</td><td class="text-center">14,5</td><td class="text-center"><strong>14,3</strong></td><td class="text-center"><span class="badge badge-success">Positiva</span></td></tr>
              </tbody>
            </table>
          </div>
        `;
      } else {
        document.getElementById('admin-section-title').textContent = 'Gestão Académica Integrada';
        document.getElementById('admin-section-sub').textContent = 'Colégio da Quibaúla • Município da Gângula';
        container.innerHTML = `
          <div class="card-header">
            <div>
              <h3 class="card-title">Atalhos Rápidos de Registo</h3>
              <p class="card-subtitle">Selecione uma operação para abrir o respetivo formulário modal</p>
            </div>
          </div>
          <div style="display: flex; flex-wrap: wrap; gap: 10px;">
            <button class="btn btn-primary" onclick="openRegisterModal('turma')">+ Registar Turma</button>
            <button class="btn btn-primary" onclick="openRegisterModal('funcionario')">+ Registar Funcionário</button>
            <button class="btn btn-primary" onclick="openRegisterModal('aluno')">+ Registar Aluno</button>
            <button class="btn btn-primary" onclick="openRegisterModal('disciplina')">+ Registar Disciplina</button>
            <button class="btn btn-soft" onclick="openRegisterModal('comissao')">+ Criar Comissão</button>
            <button class="btn btn-soft" onclick="openRegisterModal('membro-comissao')">+ Adicionar Membro na Comissão</button>
          </div>
        `;
      }
    }

    // -----------------------------------------------------------------------
    // 5. MODAIS DE REGISTO (TURMAS, FUNCIONÁRIOS, ALUNOS, DISCIPLINAS, COMISSÃO)
    // -----------------------------------------------------------------------
    function openRegisterModal(type, preselectId = null) {
      const box = document.getElementById('register-modal-content');
      const closeBtnHtml = `
        <button type="button" class="modal-close-x" onclick="forceCloseRegisterModal()" title="Fechar">
          <svg class="svg-icon" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
      `;

      if (type === 'turma') {
        const profOptions = funcionariosData
          .filter(f => f.tipo === 'Professor')
          .map(p => `<option value="${p.nome}">${p.nome}</option>`).join('');

        box.innerHTML = `
          <div class="modal-head">
            <div>
              <span class="badge badge-orange">Secretaria Pedagógica • RF-1</span>
              <h3 style="font-size: 18px; font-weight: 800; margin-top: 6px;">Registar Nova Turma</h3>
            </div>
            ${closeBtnHtml}
          </div>
          <form onsubmit="saveTurmaModal(event)">
            <div class="form-row-2">
              <div class="form-group">
                <label class="form-label">Classe</label>
                <select id="m-turma-classe" class="form-control" required>
                  <option value="7.ª Classe">7.ª Classe</option>
                  <option value="8.ª Classe">8.ª Classe</option>
                  <option value="9.ª Classe">9.ª Classe</option>
                </select>
              </div>
              <div class="form-group">
                <label class="form-label">Designação da Turma</label>
                <input type="text" id="m-turma-desig" class="form-control" placeholder="Ex: Turma C" required>
              </div>
            </div>
            <div class="form-row-2">
              <div class="form-group">
                <label class="form-label">Turno</label>
                <select id="m-turma-turno" class="form-control" required>
                  <option value="Manhã">Manhã</option>
                  <option value="Tarde">Tarde</option>
                </select>
              </div>
              <div class="form-group">
                <label class="form-label">Sala de Aula</label>
                <input type="text" id="m-turma-sala" class="form-control" placeholder="Ex: Sala 07" required>
              </div>
            </div>
            <div class="form-row-2">
              <div class="form-group">
                <label class="form-label">Capacidade (Alunos)</label>
                <input type="number" id="m-turma-qtd" class="form-control" value="45" min="15" max="65" required>
              </div>
              <div class="form-group">
                <label class="form-label">Coordenador de Turma</label>
                <select id="m-turma-coord" class="form-control" required>${profOptions}</select>
              </div>
            </div>
            <div class="modal-actions-row">
              <button type="button" class="btn btn-outline" onclick="forceCloseRegisterModal()">Cancelar</button>
              <button type="submit" class="btn btn-primary">Guardar Turma</button>
            </div>
          </form>
        `;
      } else if (type === 'funcionario') {
        box.innerHTML = `
          <div class="modal-head">
            <div>
              <span class="badge badge-orange">Recursos Humanos • Tabela Funcionários</span>
              <h3 style="font-size: 18px; font-weight: 800; margin-top: 6px;">Registar Funcionário / Docente</h3>
            </div>
            ${closeBtnHtml}
          </div>
          <form onsubmit="saveFuncionarioModal(event)">
            <div class="form-group">
              <label class="form-label">Nome Completo</label>
              <input type="text" id="m-func-nome" class="form-control" placeholder="Ex: Prof. António Tchivela" required>
            </div>
            <div class="form-row-2">
              <div class="form-group">
                <label class="form-label">Tipo / Perfil</label>
                <select id="m-func-tipo" class="form-control" required>
                  <option value="Professor">Professor</option>
                  <option value="Secretaria Pedagógica">Secretaria Pedagógica</option>
                  <option value="Diretor Pedagógico">Diretor Pedagógico</option>
                </select>
              </div>
              <div class="form-group">
                <label class="form-label">Especialidade</label>
                <input type="text" id="m-func-esp" class="form-control" placeholder="Ex: História e Geografia" required>
              </div>
            </div>
            <div class="form-row-2">
              <div class="form-group">
                <label class="form-label">Telefone</label>
                <input type="tel" id="m-func-tel" class="form-control" placeholder="+244 923 000 000" required>
              </div>
              <div class="form-group">
                <label class="form-label">E-mail Institucional</label>
                <input type="email" id="m-func-email" class="form-control" placeholder="nome@colegioquibaula.ed.ao" required>
              </div>
            </div>
            <div class="modal-actions-row">
              <button type="button" class="btn btn-outline" onclick="forceCloseRegisterModal()">Cancelar</button>
              <button type="submit" class="btn btn-primary">Registar Funcionário</button>
            </div>
          </form>
        `;
      } else if (type === 'aluno') {
        const turmaOptions = turmasData
          .map(t => `<option value="${t.classe} - ${t.designacao}">${t.classe} - ${t.designacao} (${t.turno})</option>`).join('');

        box.innerHTML = `
          <div class="modal-head">
            <div>
              <span class="badge badge-orange">Secretaria Pedagógica • RF-3</span>
              <h3 style="font-size: 18px; font-weight: 800; margin-top: 6px;">Registar Aluno & Encarregado</h3>
            </div>
            ${closeBtnHtml}
          </div>
          <form onsubmit="saveAlunoModal(event)">
            <div class="form-group">
              <label class="form-label">Nome Completo do Aluno</label>
              <input type="text" id="m-alu-nome" class="form-control" placeholder="Ex: Sebastião Manuel Ngueve" required>
            </div>
            <div class="form-row-2">
              <div class="form-group">
                <label class="form-label">Género</label>
                <select id="m-alu-gen" class="form-control" required>
                  <option value="Masculino">Masculino</option>
                  <option value="Feminino">Feminino</option>
                </select>
              </div>
              <div class="form-group">
                <label class="form-label">Data de Nascimento</label>
                <input type="date" id="m-alu-nasc" class="form-control" value="2012-05-10" required>
              </div>
            </div>
            <div class="form-row-2">
              <div class="form-group">
                <label class="form-label">Turma de Alocação</label>
                <select id="m-alu-turma" class="form-control" required>${turmaOptions}</select>
              </div>
              <div class="form-group">
                <label class="form-label">Modalidade de Matrícula</label>
                <select id="m-alu-mod" class="form-control" required>
                  <option value="Matrícula Normal">Matrícula Normal</option>
                  <option value="Fora de Prazo">Matrícula Fora de Prazo</option>
                  <option value="Transferência">Transferência</option>
                </select>
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">Nome do Encarregado de Educação</label>
              <input type="text" id="m-alu-enc" class="form-control" placeholder="Ex: Sr. Domingos Ngueve" required>
            </div>
            <div class="form-row-2">
              <div class="form-group">
                <label class="form-label">Parentesco</label>
                <select id="m-alu-par" class="form-control" required>
                  <option value="Pai">Pai</option>
                  <option value="Mãe">Mãe</option>
                  <option value="Tutor / Tio(a)">Tutor / Tio(a)</option>
                </select>
              </div>
              <div class="form-group">
                <label class="form-label">Telefone do Encarregado</label>
                <input type="tel" id="m-alu-tel" class="form-control" placeholder="+244 923 000 000" required>
              </div>
            </div>
            <div class="modal-actions-row">
              <button type="button" class="btn btn-outline" onclick="forceCloseRegisterModal()">Cancelar</button>
              <button type="submit" class="btn btn-primary">Confirmar Matrícula</button>
            </div>
          </form>
        `;
      } else if (type === 'disciplina') {
        const profOptions = funcionariosData
          .filter(f => f.tipo === 'Professor')
          .map(p => `<option value="${p.nome}">${p.nome}</option>`).join('');

        box.innerHTML = `
          <div class="modal-head">
            <div>
              <span class="badge badge-orange">Matriz Curricular MED • RF-2</span>
              <h3 style="font-size: 18px; font-weight: 800; margin-top: 6px;">Registar Disciplina & Alocação</h3>
            </div>
            ${closeBtnHtml}
          </div>
          <form onsubmit="saveDisciplinaModal(event)">
            <div class="form-row-2">
              <div class="form-group">
                <label class="form-label">Nome da Disciplina</label>
                <input type="text" id="m-disc-nome" class="form-control" placeholder="Ex: Empreendedorismo" required>
              </div>
              <div class="form-group">
                <label class="form-label">Carga Horária Semanal (h)</label>
                <input type="number" id="m-disc-carga" class="form-control" value="3" min="1" max="10" required>
              </div>
            </div>
            <div class="form-row-2">
              <div class="form-group">
                <label class="form-label">Classe</label>
                <select id="m-disc-classe" class="form-control" required>
                  <option value="7.ª Classe">7.ª Classe</option>
                  <option value="8.ª Classe">8.ª Classe</option>
                  <option value="9.ª Classe">9.ª Classe</option>
                </select>
              </div>
              <div class="form-group">
                <label class="form-label">Turma</label>
                <input type="text" id="m-disc-turma" class="form-control" value="Turma A" required>
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">Professor Atribuído</label>
              <select id="m-disc-prof" class="form-control" required>${profOptions}</select>
            </div>
            <div class="modal-actions-row">
              <button type="button" class="btn btn-outline" onclick="forceCloseRegisterModal()">Cancelar</button>
              <button type="submit" class="btn btn-primary">Guardar Disciplina</button>
            </div>
          </form>
        `;
      } else if (type === 'comissao') {
        box.innerHTML = `
          <div class="modal-head">
            <div>
              <span class="badge badge-orange">Direção Pedagógica • RF-8</span>
              <h3 style="font-size: 18px; font-weight: 800; margin-top: 6px;">Criar Comissão de Avaliação</h3>
            </div>
            ${closeBtnHtml}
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
        `;
      } else if (type === 'membro-comissao') {
        const comOptions = comissoesData
          .map(c => `<option value="${c.id}" ${preselectId === c.id ? 'selected' : ''}>${c.designacao}</option>`).join('');
        const funcOptions = funcionariosData
          .map(f => `<option value="${f.nome}">${f.nome} (${f.tipo})</option>`).join('');

        box.innerHTML = `
          <div class="modal-head">
            <div>
              <span class="badge badge-orange">Tabela comissao_membros • RF-8</span>
              <h3 style="font-size: 18px; font-weight: 800; margin-top: 6px;">Adicionar Membro na Comissão</h3>
            </div>
            ${closeBtnHtml}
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
              <button type="button" class="btn btn-outline" onclick="forceCloseRegisterModal()">Cancelar</button>
              <button type="submit" class="btn btn-primary">Adicionar à Comissão</button>
            </div>
          </form>
        `;
      }

      document.getElementById('register-modal-backdrop').classList.remove('hidden');
    }

    function closeRegisterModal(e) {
      if (e.target.id === 'register-modal-backdrop') {
        forceCloseRegisterModal();
      }
    }

    function forceCloseRegisterModal() {
      document.getElementById('register-modal-backdrop').classList.add('hidden');
    }

    // Handlers de Submissão dos 6 Modais
    function saveTurmaModal(e) {
      e.preventDefault();
      const classe = document.getElementById('m-turma-classe').value;
      const designacao = document.getElementById('m-turma-desig').value.trim();
      const turno = document.getElementById('m-turma-turno').value;
      const sala = document.getElementById('m-turma-sala').value.trim();
      const qtd = parseInt(document.getElementById('m-turma-qtd').value, 10);
      const coordenador = document.getElementById('m-turma-coord').value;

      turmasData.push({ id: turmasData.length + 1, classe, designacao, turno, sala, qtd, coordenador });
      updateDashboardCounters();
      forceCloseRegisterModal();
      renderSubServiceContent('sec-turmas');
      pushSystemLog(currentUser.name, 'Secretaria (RF-1)', `Registou ${classe} - ${designacao} (${turno}).`);
      showToast(`Turma "${classe} - ${designacao}" registada com sucesso!`);
    }

    function saveFuncionarioModal(e) {
      e.preventDefault();
      const nome = document.getElementById('m-func-nome').value.trim();
      const tipo = document.getElementById('m-func-tipo').value;
      const especialidade = document.getElementById('m-func-esp').value.trim();
      const telefone = document.getElementById('m-func-tel').value.trim();
      const email = document.getElementById('m-func-email').value.trim();

      funcionariosData.push({ id: funcionariosData.length + 1, nome, tipo, especialidade, telefone, email });
      updateDashboardCounters();
      forceCloseRegisterModal();
      renderSubServiceContent('sec-funcionarios');
      pushSystemLog(currentUser.name, 'Recursos Humanos', `Cadastrou ${nome} (${tipo}).`);
      showToast(`Funcionário "${nome}" registado com sucesso!`);
    }

    function saveAlunoModal(e) {
      e.preventDefault();
      const nome = document.getElementById('m-alu-nome').value.trim();
      const genero = document.getElementById('m-alu-gen').value;
      const nascimento = document.getElementById('m-alu-nasc').value;
      const turma = document.getElementById('m-alu-turma').value;
      const modalidade = document.getElementById('m-alu-mod').value;
      const encarregado = document.getElementById('m-alu-enc').value.trim();
      const parentesco = document.getElementById('m-alu-par').value;
      const telefone = document.getElementById('m-alu-tel').value.trim();

      alunosData.push({ id: alunosData.length + 1, nome, genero, nascimento, turma, encarregado, parentesco, telefone, modalidade });
      updateDashboardCounters();
      forceCloseRegisterModal();
      renderSubServiceContent('sec-alunos');
      pushSystemLog(currentUser.name, 'Secretaria (RF-3)', `Matriculou o aluno ${nome} na ${turma}.`);
      showToast(`Aluno "${nome}" registado com sucesso!`);
    }

    function saveDisciplinaModal(e) {
      e.preventDefault();
      const nome = document.getElementById('m-disc-nome').value.trim();
      const carga_horaria = parseInt(document.getElementById('m-disc-carga').value, 10);
      const classe = document.getElementById('m-disc-classe').value;
      const turma = document.getElementById('m-disc-turma').value.trim();
      const professor = document.getElementById('m-disc-prof').value;

      disciplinasData.push({ id: disciplinasData.length + 1, nome, carga_horaria, classe, turma, professor });
      updateDashboardCounters();
      forceCloseRegisterModal();
      renderSubServiceContent('sec-disciplinas');
      pushSystemLog(currentUser.name, 'Secretaria (RF-2)', `Registou disciplina ${nome} (${classe}) atribuída a ${professor}.`);
      showToast(`Disciplina "${nome}" registada e atribuída com sucesso!`);
    }

    function saveComissaoModal(e) {
      e.preventDefault();
      const designacao = document.getElementById('m-com-desig').value.trim();
      const trimestre = document.getElementById('m-com-trim').value;
      const data = document.getElementById('m-com-data').value;
      const estado = document.getElementById('m-com-estado').value;

      comissoesData.push({
        id: comissoesData.length + 1,
        designacao,
        trimestre,
        data,
        estado,
        membros: [{ nome: currentUser.name, funcao: 'Presidente' }]
      });
      updateDashboardCounters();
      forceCloseRegisterModal();
      renderSubServiceContent('dir-comissao');
      pushSystemLog(currentUser.name, 'Comissão (RF-8)', `Criou a comissão "${designacao}".`);
      showToast(`Comissão "${designacao}" criada com sucesso!`);
    }

    function saveMembroComissaoModal(e) {
      e.preventDefault();
      const comId = parseInt(document.getElementById('m-mem-comissao').value, 10);
      const nome = document.getElementById('m-mem-func').value;
      const funcao = document.getElementById('m-mem-funcao').value;

      const com = comissoesData.find(c => c.id === comId);
      if (com) {
        const exists = com.membros.some(m => m.nome === nome);
        if (exists) {
          showToast('Este funcionário já integra a comissão selecionada.');
          return;
        }
        com.membros.push({ nome, funcao });
        updateDashboardCounters();
        forceCloseRegisterModal();
        renderSubServiceContent('dir-comissao');
        pushSystemLog(currentUser.name, 'Comissão (RF-8)', `Adicionou ${nome} (${funcao}) à "${com.designacao}".`);
        showToast(`Membro "${nome}" adicionado à comissão!`);
      }
    }

    // -----------------------------------------------------------------------
    // 6. PERFIL DO UTILIZADOR & PAUTAS
    // -----------------------------------------------------------------------
    function openProfileModal() {
      closeAllPopovers();
      const body = document.getElementById('slide-modal-body');
      body.innerHTML = `
        <div>
          <div class="modal-head">
            <div>
              <span class="badge badge-orange">Conta Institucional</span>
              <h3 style="font-size: 18px; font-weight: 800; margin-top: 6px;">Perfil do Utilizador</h3>
            </div>
          </div>
          <div style="display: flex; align-items: center; gap: 14px; padding: 16px; border-radius: 12px; background: var(--primary-subtle); border: 1px solid var(--primary-border); margin-bottom: 18px;">
            <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--primary); color: #fff; font-size: 17px; font-weight: 800; display: flex; align-items: center; justify-content: center;">
              ${currentUser.initials}
            </div>
            <div>
              <strong style="font-size: 15px; display: block;">${currentUser.name}</strong>
              <span style="font-size: 12px; color: var(--primary-hover); font-weight: 700;">${currentUser.role}</span>
            </div>
          </div>
          <div style="display: flex; flex-direction: column; gap: 10px; font-size: 13px;">
            <div style="padding: 10px; border-radius: 8px; border: 1px solid var(--border-color);">
              <span style="font-size: 11px; color: var(--text-muted); display: block;">E-MAIL INSTITUCIONAL</span>
              <strong>${currentUser.email}</strong>
            </div>
            <div style="padding: 10px; border-radius: 8px; border: 1px solid var(--border-color);">
              <span style="font-size: 11px; color: var(--text-muted); display: block;">UNIDADE</span>
              <strong>${currentUser.department}</strong>
            </div>
            <div style="padding: 10px; border-radius: 8px; border: 1px solid var(--border-color);">
              <span style="font-size: 11px; color: var(--text-muted); display: block;">TELEFONE</span>
              <strong>${currentUser.phone}</strong>
            </div>
          </div>
        </div>
      `;
      document.getElementById('slide-modal-backdrop').classList.remove('hidden');
    }

    function closeSlideModal(e) {
      if (e.target.id === 'slide-modal-backdrop') forceCloseSlideModal();
    }

    function forceCloseSlideModal() {
      document.getElementById('slide-modal-backdrop').classList.add('hidden');
    }

    function getPautaKey() {
      const c = document.getElementById('flt-classe').value;
      const t = document.getElementById('flt-turma').value;
      const d = document.getElementById('flt-disciplina').value;
      return `${c}-${t}-${d}`;
    }

    function evaluateMedStatus(classe, disciplina, mf, otherDef) {
      if (mf >= 10) return { text: 'Apto', cls: 'badge-success' };
      if (classe === '7' || classe === '8') {
        const simultaneous = (disciplina === 'Matemática' && otherDef.includes('Língua Portuguesa')) ||
                             (disciplina === 'Língua Portuguesa' && otherDef.includes('Matemática'));
        return simultaneous ? { text: 'Retido (Mat+Port)', cls: 'badge-danger' } : { text: 'Transita c/ Deficiência', cls: 'badge-warning' };
      }
      return (mf >= 5 && otherDef.length < 3) ? { text: 'Recurso', cls: 'badge-warning' } : { text: 'Retido (< 5 val.)', cls: 'badge-danger' };
    }

    function renderPautaTable() {
      const classe = document.getElementById('flt-classe').value;
      const turma = document.getElementById('flt-turma').value;
      const disciplina = document.getElementById('flt-disciplina').value;
      const key = `${classe}-${turma}`;
      const pautaFullKey = getPautaKey();
      const isHomologated = !!homologatedPautas[pautaFullKey];

      const pill = document.getElementById('pauta-state-pill');
      const btnHom = document.getElementById('btn-homologar-pauta');
      if (isHomologated) {
        pill.textContent = 'Homologada (Bloqueada)';
        pill.className = 'badge badge-success';
        btnHom.disabled = true;
        btnHom.style.opacity = '0.55';
      } else {
        pill.textContent = 'Em Conferência';
        pill.className = 'badge badge-warning';
        btnHom.disabled = false;
        btnHom.style.opacity = '1';
      }

      const list = pautaDatabase[key] || [];
      document.getElementById('pauta-tbody').innerHTML = list.map((st, idx) => {
        const mt3 = (st.mac + st.npt) / 2;
        const mf = (st.mt1 + st.mt2 + mt3) / 3;
        const status = evaluateMedStatus(classe, disciplina, mf, st.otherDef);
        return `
          <tr>
            <td><strong>${st.num}</strong></td>
            <td><strong>${st.name}</strong></td>
            <td class="text-center">${st.mac.toFixed(1)}</td>
            <td class="text-center">${st.npt.toFixed(1)}</td>
            <td class="text-center">${st.mt1.toFixed(1)}</td>
            <td class="text-center">${st.mt2.toFixed(1)}</td>
            <td class="text-center" style="font-weight: 800; color: var(--primary);">${mt3.toFixed(1)}</td>
            <td class="text-center" style="font-weight: 800; color: ${mf >= 10 ? 'var(--success-text)' : 'var(--danger-text)'};">${mf.toFixed(1)}</td>
            <td class="text-center">${st.faltas}</td>
            <td class="text-center"><span class="badge ${status.cls}">${status.text}</span></td>
            <td class="text-center no-print">
              <button type="button" class="btn btn-soft" style="padding: 5px 10px; font-size: 11px;" onclick="openEditGradeModal('${key}', ${idx})">
                ${isHomologated ? 'Detalhes' : 'Lançar / Editar'}
              </button>
            </td>
          </tr>
        `;
      }).join('');
    }

    function openEditGradeModal(classTurmaKey, studentIndex) {
      const pautaFullKey = getPautaKey();
      const isHomologated = !!homologatedPautas[pautaFullKey];
      const st = pautaDatabase[classTurmaKey][studentIndex];
      const disciplina = document.getElementById('flt-disciplina').value;

      document.getElementById('slide-modal-body').innerHTML = `
        <div>
          <div class="modal-head">
            <div>
              <span class="badge badge-orange">Caderneta Digital • RF-5</span>
              <h3 style="font-size: 18px; font-weight: 800; margin-top: 6px;">Avaliação Individual</h3>
            </div>
          </div>
          <div style="padding: 12px; border-radius: 10px; background: var(--primary-subtle); border: 1px solid var(--primary-border); margin-bottom: 14px;">
            <strong style="font-size: 14px; display: block;">${st.name} (N.º ${st.num})</strong>
            <span style="font-size: 12px; color: var(--text-secondary);">Disciplina: <strong>${disciplina}</strong></span>
          </div>
          <form onsubmit="saveSingleStudentGrade(event, '${classTurmaKey}', ${studentIndex})">
            <div class="form-group">
              <label class="form-label">Avaliação Contínua (MAC: 0 a 20)</label>
              <input type="number" step="0.5" min="0" max="20" id="edit-mac" class="form-control" value="${st.mac}" ${isHomologated ? 'disabled' : ''} required>
            </div>
            <div class="form-group">
              <label class="form-label">Prova Trimestral (NPT: 0 a 20)</label>
              <input type="number" step="0.5" min="0" max="20" id="edit-npt" class="form-control" value="${st.npt}" ${isHomologated ? 'disabled' : ''} required>
            </div>
            <div class="form-group">
              <label class="form-label">Faltas no Trimestre</label>
              <input type="number" min="0" max="60" id="edit-faltas" class="form-control" value="${st.faltas}" ${isHomologated ? 'disabled' : ''} required>
            </div>
            ${!isHomologated ? `<button type="submit" class="btn btn-primary" style="width: 100%;">Guardar & Recalcular Médias</button>` : ''}
          </form>
        </div>
      `;
      document.getElementById('slide-modal-backdrop').classList.remove('hidden');
    }

    function saveSingleStudentGrade(e, classTurmaKey, studentIndex) {
      e.preventDefault();
      const mac = parseFloat(document.getElementById('edit-mac').value);
      const npt = parseFloat(document.getElementById('edit-npt').value);
      const faltas = parseInt(document.getElementById('edit-faltas').value, 10);
      const st = pautaDatabase[classTurmaKey][studentIndex];
      st.mac = mac;
      st.npt = npt;
      st.faltas = faltas;
      renderPautaTable();
      forceCloseSlideModal();
      pushSystemLog(currentUser.name, 'Caderneta Escolar', `Atualizou notas de ${st.name} (MAC: ${mac}, NPT: ${npt}).`);
      showToast(`Notas de ${st.name} atualizadas!`);
    }

    function homologateCurrentPauta() {
      const pautaFullKey = getPautaKey();
      homologatedPautas[pautaFullKey] = true;
      renderPautaTable();
      pushSystemLog(currentUser.name, 'Homologação (RF-9)', `Homologou oficialmente a pauta ${pautaFullKey}.`);
      showToast(`Pauta (${pautaFullKey}) homologada oficialmente!`);
    }

    function printOrExportPauta() {
      pushSystemLog(currentUser.name, 'Exportação', `Imprimiu a pauta ${getPautaKey()}.`);
      window.print();
    }

    function renderHeaderLogs() {
      document.getElementById('logs-badge-count').textContent = systemLogs.length;
      document.getElementById('header-logs-list').innerHTML = systemLogs.slice(0, 5).map(l => `
        <div class="log-alert-item">
          <div class="log-alert-time">${l.time} • ${l.module}</div>
          <div style="font-weight: 700; margin: 2px 0;">${l.user}</div>
          <div style="color: var(--text-secondary);">${l.detail}</div>
        </div>
      `).join('');
    }

    function pushSystemLog(user, module, detail) {
      const now = new Date();
      const timeStr = 'Hoje, ' + now.toLocaleTimeString('pt-AO', { hour: '2-digit', minute: '2-digit' });
      systemLogs.unshift({ time: timeStr, user, module, detail });
      renderHeaderLogs();
    }

    function showToast(message) {
      const stack = document.getElementById('toast-stack');
      const div = document.createElement('div');
      div.className = 'toast-msg';
      div.innerHTML = `
        <svg class="svg-icon" style="color: #FB923C;" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <span>${message}</span>
      `;
      stack.appendChild(div);
      setTimeout(() => {
        div.style.opacity = '0';
        div.style.transition = 'opacity 0.25s ease';
        setTimeout(() => div.remove(), 250);
      }, 3400);
    }

    window.addEventListener('DOMContentLoaded', () => {
      updateDashboardCounters();
      renderPautaTable();
      renderHeaderLogs();
    });