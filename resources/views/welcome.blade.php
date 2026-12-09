<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Caderneta Digital| Bem vindo</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.bunny.net">
  <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{asset('assetes/css/style.css')}}">

</head>

<body class="antialiased" id="loading">
  <!-- ===================================================================== -->
  <!-- BARRA SUPERIOR DE APRESENTAÇÃO DO TFC                                 -->
  <!-- ===================================================================== -->
  <div class="demo-top-bar">
    <div class="demo-top-inner">
      <div class="demo-brand">
        <span class="pulse-dot"></span>
        <span>CADERNETA DIGITAL • COLÉGIO DA QUIBAÚLA</span>
      </div>
      <div class="demo-nav-group">
        <button class="demo-nav-btn active" id="top-btn-landing" onclick="return window.location.href='#loading'">Início</button>
        <button class="demo-nav-btn" id="top-btn-login" onclick="window.location.href='#modulos'">Modulos</button>
        @if(Auth::user()) <button class="demo-nav-btn" id="top-btn-admin" onclick="return window.location.href=`{{route('dashboard')}}`">Painel
          Administrativo</button>
        @endif
      </div>
    </div>
  </div>

  <!-- Notificações Toast -->
  <div id="toast-stack" class="toast-stack"></div>

  <!-- ===================================================================== -->
  <!-- VISTA 1: LANDING PAGE SINTÉTICA COM FOTO ESCOLAR E FOOTER ENXUTO      -->
  <!-- ===================================================================== -->
  <div id="view-landing" style="display: flex; flex-direction: column; flex: 1;">

    <header class="landing-header">
      <div class="container landing-header-inner">
        <div class="school-brand">
          <div class="school-emblem">
            <svg class="svg-icon svg-icon-lg" viewBox="0 0 24 24">
              <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
              <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
            </svg>
            <span>MED • AO</span>
          </div>
          <div>
            <h1 class="school-title">Colégio da Quibaúla</h1>
            <p class="school-subtitle">Plataforma Web de Gestão de Caderneta Escolar • Gângula, Cuanza-Sul</p>
          </div>
        </div>

        @if(!Auth::user())
        <button class="btn btn-primary" onclick=" return window.location.href=`{{route('login')}}`">
          <svg class="svg-icon" viewBox="0 0 24 24">
            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
            <polyline points="10 17 15 12 10 7" />
            <line x1="15" y1="12" x2="3" y2="12" />
          </svg>
          Aceder ao Sistema
        </button>
        @else
        <button class="demo-nav-btn" id="top-btn-admin" onclick="return window.location.href=`{{route('dashboard')}}`">Painel
          Administrativo</button>
        @endif
      </div>
    </header>

    <!-- Banner Hero Sintético com Fotografia Escolar no Fundo -->
    <section class="hero-photo-banner">
      <div class="container">
        <div class="hero-photo-content">
          <span class="hero-pill">Ensino Secundário (I Ciclo) • 7.ª, 8.ª e 9.ª Classes</span>
          <h2 class="hero-photo-title">
            Gestão Digital da <span>Caderneta Escolar</span> e Acompanhamento Familiar.
          </h2>
          <p class="hero-photo-desc">
            Registo automatizado de avaliações contínuas, provas trimestrais, assiduidade e consulta em tempo real pelos
            Encarregados de Educação.
          </p>
          <div class="hero-actions">
            @if(!Auth::user())
            <button class="btn btn-primary" onclick="return window.location.href=`{{route('login')}}`">Iniciar Sessão</button>
            <button class="btn btn-outline"
              style="background: rgba(255,255,255,0.12); color: #fff; border-color: rgba(255,255,255,0.35);"
              onclick="return window.location.href=`{{route('register')}}`">
              Criar conta
            </button>
            @endif
          </div>
        </div>
      </div>
    </section>

    <!-- 4 Cartões Sintéticos dos Módulos -->
    <section class="modules-compact-section" id="modulos">
      <div class="container">
        <div class="modules-compact-grid">
          <div class="module-mini-card">
            <div>
              <div class="module-mini-head">
                <div class="module-mini-icon">
                  <svg class="svg-icon" viewBox="0 0 24 24">
                    <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z" />
                  </svg>
                </div>
                <h3>Secretaria Pedagógica</h3>
              </div>
              <p>Gestão de turmas, disciplinas MED, funcionários e matrículas de alunos.</p>
            </div>
            <button class="btn btn-soft" style="width: 100%;"
              onclick="quickLogin('secretaria', 'sec-turmas')">Aceder</button>
          </div>

          <div class="module-mini-card">
            <div>
              <div class="module-mini-head">
                <div class="module-mini-icon">
                  <svg class="svg-icon" viewBox="0 0 24 24">
                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                  </svg>
                </div>
                <h3>Caderneta & Pautas</h3>
              </div>
              <p>Lançamento de notas (MAC/NPT), faltas e cálculo automático de médias (MT/MF).</p>
            </div>
            <button class="btn btn-soft" style="width: 100%;"
              onclick="quickLogin('professor', 'pauta-consulta')">Aceder</button>
          </div>

          <div class="module-mini-card">
            <div>
              <div class="module-mini-head">
                <div class="module-mini-icon">
                  <svg class="svg-icon" viewBox="0 0 24 24">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                  </svg>
                </div>
                <h3>Comissão & Homologação</h3>
              </div>
              <p>Validação por comissão de notas, homologação oficial e revisão de pautas.</p>
            </div>
            <button class="btn btn-soft" style="width: 100%;"
              onclick="quickLogin('diretor', 'dir-comissao')">Aceder</button>
          </div>

          <div class="module-mini-card">
            <div>
              <div class="module-mini-head">
                <div class="module-mini-icon">
                  <svg class="svg-icon" viewBox="0 0 24 24">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                  </svg>
                </div>
                <h3>Portal do Encarregado</h3>
              </div>
              <p>Consulta online do boletim escolar e assiduidade do educando.</p>
            </div>
            <button class="btn btn-soft" style="width: 100%;"
              onclick="quickLogin('encarregado', 'enc-boletim')">Aceder</button>
          </div>
        </div>
      </div>
    </section>

    <!-- Rodapé Enxuto (Localização, Contacto e Criação do Sistema) -->
    <footer class="compact-footer">
      <div class="container compact-footer-inner">
        <div class="footer-item">
          <svg class="svg-icon" viewBox="0 0 24 24">
            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
            <circle cx="12" cy="10" r="3" />
          </svg>
          <span><strong>Localização:</strong> Município da Gângula, Cuanza-Sul, Angola</span>
        </div>
        <div class="footer-item">
          <svg class="svg-icon" viewBox="0 0 24 24">
            <path
              d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
          </svg>
          <span><strong>Contacto:</strong> +244 923 450 112 | secretaria@colegioquibaula.ed.ao</span>
        </div>
        <div class="footer-item">
          <svg class="svg-icon" viewBox="0 0 24 24">
            <polyline points="16 18 22 12 16 6" />
            <polyline points="8 6 2 12 8 18" />
          </svg>
          <span><strong>Criação:</strong> Juvenal Filipe Gando • ISUP 2026</span>
        </div>
      </div>
    </footer>
  </div>


</body>

</html>