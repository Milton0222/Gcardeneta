<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{asset('assetes/css/style.css')}}">
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styles -->
    @livewireStyles
</head>

<body class="font-sans antialiased">
    @include('sweetalert::alert')
    <x-banner />
    <div class="demo-top-bar">
        <div class="demo-top-inner">
            <div class="demo-brand">
                <span class="pulse-dot"></span>
                <span>CADERNETA DIGITAL • COLÉGIO DA QUIBAÚLA</span>
            </div>
            <div class="demo-nav-group">
                <button class="demo-nav-btn active" id="top-btn-landing" onclick="return window.location.href='/'">Pagina Inicial</button>

            </div>
        </div>
    </div>
    <div id="view-admin" class="admin-shell">

        <div id="sidebar-backdrop" class="sidebar-overlay hidden" onclick="toggleMobileSidebar()"></div>

        <!--  livewire('navigation-menu') MENU LATERAL ESQUERDO RESPONSIVO COM DROPDOWNS -->
        <aside id="admin-sidebar" class="sidebar">
            <div>
                <a href="/">
                    <div class="sidebar-header">
                        <div class="sidebar-brand">
                            <div class="sidebar-logo"></div>
                            <div>
                                <strong style="font-size: 13px; display: block;">Colégio da Quibaúla</strong>
                                <span style="font-size: 11px; color: var(--primary); font-weight: 700;">Caderneta Digital</span>
                            </div>
                        </div>
                        <button class="hamburger-btn" onclick="toggleMobileSidebar()" style="padding: 4px;">
                            <svg class="svg-icon" viewBox="0 0 24 24">
                                <line x1="18" y1="6" x2="6" y2="18" />
                                <line x1="6" y1="6" x2="18" y2="18" />
                            </svg>
                        </button>
                    </div>
                </a>

                <nav class="sidebar-nav">
                    <div class="nav-section-title">Principal</div>
                    <button class="nav-item-btn active" id="nav-dashboard" onclick="return window.location.href=`{{route('dashboard')}}`">
                        <span class="nav-left-label">
                            <svg class="svg-icon" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="7" height="7" />
                                <rect x="14" y="3" width="7" height="7" />
                                <rect x="14" y="14" width="7" height="7" />
                                <rect x="3" y="14" width="7" height="7" />
                            </svg>
                            Dashboard Estatístico
                        </span>
                    </button>

                    <div class="nav-section-title">Módulos & Registos</div>

                    @if(Auth::user()->isPedagogico || Auth::user()->isSecretaria)
                    <!-- Dropdown 1: Secretaria Pedagógica -->
                    <div class="dropdown-group open" id="dd-secretaria">
                        <button type="button" class="dropdown-toggle" onclick="toggleSidebarDropdown('dd-secretaria')">
                            <span class="nav-left-label">
                                <svg class="svg-icon" viewBox="0 0 24 24">
                                    <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z" />
                                </svg>
                                Secretaria Pedagógica
                            </span>
                            <svg class="svg-icon chevron-icon" viewBox="0 0 24 24">
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </button>
                        <div class="dropdown-menu-list">
                            <button class="dropdown-sub-btn" id="sub-sec-turmas" onclick="return window.location.href=`{{route('Turma.index')}}`">Gestão
                                de Turmas</button>
                            <button class="dropdown-sub-btn" id="sub-sec-alunos" onclick=" return window.location.href=`{{route('Aluno.index')}}`">Gestão
                                de Alunos</button>
                            <button class="dropdown-sub-btn" id="sub-sec-disciplinas"
                                onclick="return window.location.href=`{{route('Disciplina.index')}}`">Gestão de Disciplinas</button>
                            <button class="dropdown-sub-btn" id="sub-sec-alunos" onclick=" return window.location.href=`{{route('Encarregado.index')}}`">Gestão
                                de Encarregados</button>
                            <button class="dropdown-sub-btn" id="sub-sec-funcionarios"
                                onclick="return window.location.href=`{{route('Funcionario.index')}}`">Gestão de Funcionários</button>
                        </div>
                    </div>
                    @endif

                    <!-- Dropdown 2: Caderneta Escolar -->
                    @if(Auth::user()->isPedagogico || Auth::user()->isSecretaria || Auth::user()->isAluno || Auth::user()->isEncarregado)
                    <div class="dropdown-group open" id="dd-caderneta">
                        <button type="button" class="dropdown-toggle" onclick="toggleSidebarDropdown('dd-caderneta')">
                            <span class="nav-left-label">
                                <svg class="svg-icon" viewBox="0 0 24 24">
                                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                                </svg>
                                Caderneta Escolar
                            </span>
                            <svg class="svg-icon chevron-icon" viewBox="0 0 24 24">
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </button>
                        <div class="dropdown-menu-list">
                            <button class="dropdown-sub-btn" id="sub-pauta-consulta"
                                onclick="return window.location.href=`{{route('Pauta.index')}}`">Consulta de Pauta e Avaliações</button>
                            <button class="dropdown-sub-btn" id="sub-cad-assiduidade"
                                onclick="return window.location.href=`{{route('consulta.assiduidade')}}`">Mapa de Assiduidade</button>
                        </div>
                    </div>
                    @endif

                    <!-- Dropdown 3: Comissão & Direção Pedagógica -->
                    @if(Auth::user()->isPedagogico || Auth::user()->isSecretaria || Auth::user()->isMembro || Auth::user()->isCordenador)
                    <div class="dropdown-group open" id="dd-direcao">
                        <button type="button" class="dropdown-toggle" onclick="toggleSidebarDropdown('dd-direcao')">
                            <span class="nav-left-label">
                                <svg class="svg-icon" viewBox="0 0 24 24">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                </svg>
                                Comissão & Homologação
                            </span>
                            <svg class="svg-icon chevron-icon" viewBox="0 0 24 24">
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </button>
                        <div class="dropdown-menu-list">
                            @if(Auth::user()->isPedagogico || Auth::user()->isSecretaria)
                            <button class="dropdown-sub-btn" id="sub-dir-auditoria"
                                onclick="return window.location.href=`{{route('Pauta.create')}}`">Homologação</button>
                            <button class="dropdown-sub-btn" id="sub-dir-comissao"
                                onclick="return window.location.href=`{{route('Comissoes.index')}}`">Comissões & Membros</button>
                            @endif
                            @if(Auth::user()->isPedagogico || Auth::user()->isMembro || Auth::user()->isCordenador)
                            <button class="dropdown-sub-btn" id="sub-dir-revisoes"
                                onclick="return window.location.href=`{{route('pauta.revisao')}}`">Revisão de Notas</button>
                            @endif
                        </div>
                    </div>
                    @endif

                    @if(Auth::user()->isPedagogico || Auth::user()->isProfessor)
                    <div class="dropdown-group open" id="dd-professor">
                        <button type="button" class="dropdown-toggle" onclick="toggleSidebarDropdown('dd-professor')">
                            <span class="nav-left-label">
                                <svg class="svg-icon" viewBox="0 0 24 24">
                                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                                </svg>
                                Turmas Pedagógicas
                            </span>
                            <svg class="svg-icon chevron-icon" viewBox="0 0 24 24">
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </button>
                        <div class="dropdown-menu-list">
                            <button class="dropdown-sub-btn" onclick="return window.location.href=`{{route('Turma.index')}}`">Fichas das Turmas</button>
                        </div>
                    </div>
                    @endif

                    <!-- Dropdown 4: Encarregado & Aluno -->
                    @if(Auth::user()->isPedagogico || Auth::user()->isAluno || Auth::user()->isEncarregado)
                    <div class="dropdown-group" id="dd-encarregado">
                        <button type="button" class="dropdown-toggle" onclick="toggleSidebarDropdown('dd-encarregado')">
                            <span class="nav-left-label">
                                <svg class="svg-icon" viewBox="0 0 24 24">
                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                    <circle cx="9" cy="7" r="4" />
                                </svg>
                                Encarregado & Aluno
                            </span>
                            <svg class="svg-icon chevron-icon" viewBox="0 0 24 24">
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </button>
                        <div class="dropdown-menu-list">
                            <button class="dropdown-sub-btn" id="sub-enc-boletim"
                                onclick="return window.location.href=`{{route('Consulta.index')}}`">Boletim Escolar Digital</button>
                        </div>
                    </div>
                    @endif

                    <!-- Dropdown 5: Auditoria -->
                    @if(Auth::user()->isPedagogico)
                    <div class="dropdown-group" id="dd-admin">
                        <button type="button" class="dropdown-toggle" onclick="toggleSidebarDropdown('dd-admin')">
                            <span class="nav-left-label">
                                <svg class="svg-icon" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="3" />
                                    <path
                                        d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z" />
                                </svg>
                                Definições
                            </span>
                            <svg class="svg-icon chevron-icon" viewBox="0 0 24 24">
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </button>
                        <div class="dropdown-menu-list">
                            <button class="dropdown-sub-btn" onclick="return window.location.href=`{{route('Auditoria.index')}}`">Logs de Auditoria</button>
                            <button class="dropdown-sub-btn" onclick="return window.location.href=`{{route('configuracao.index')}}`">Configuração do Sistema</button>
                        </div>
                    </div>
                    @endif
                </nav>
            </div>

            <div class="sidebar-footer">
                Município da Gângula • Cuanza-Sul<br>
                <strong>MED Angola • 2026</strong>
            </div>
        </aside>

        <!-- ÁREA PRINCIPAL DIREITA -->
        <div class="admin-content-area">

            <!-- HEADER SUPERIOR FIXO -->
            <header class="admin-header">
                <div class="header-left">
                    <button class="hamburger-btn" onclick="toggleMobileSidebar()" aria-label="Abrir Menu">
                        <svg class="svg-icon" viewBox="0 0 24 24">
                            <line x1="3" y1="12" x2="21" y2="12" />
                            <line x1="3" y1="6" x2="21" y2="6" />
                            <line x1="3" y1="18" x2="21" y2="18" />
                        </svg>
                    </button>
                    <div>
                        @yield('modulo-title')
                    </div>
                </div>

                <div class="header-right">

                    <!-- Alerta de Logs -->
                    <div class="header-dropdown-wrap">
                        <button type="button" class="icon-badge-btn" onclick="toggleHeaderPopover('logs-popover')"
                            title="Alertas de Logs">
                            <svg class="svg-icon" viewBox="0 0 24 24">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                                <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                            </svg>
                            <span id="logs-badge-count" class="notif-count">4</span>
                        </button>

                        <div id="logs-popover" class="popover-panel hidden">
                            <div class="popover-header">
                                <span>Alertas de Logs & Auditoria</span>
                                <button type="button"
                                    onclick="openAdminSection('adm-logs', document.getElementById('sub-adm-logs')); closeAllPopovers();"
                                    style="font-size: 11px; text-decoration: underline;">
                                    Ver Todos
                                </button>
                            </div>
                            <div id="header-logs-list" class="log-alert-list"></div>
                        </div>
                    </div>

                    <!-- Utilizador + Botão de Opções (Ver Perfil, Mudar Tema, Terminar Sessão) -->
                    <div class="header-dropdown-wrap">
                        <button type="button" class="user-menu-trigger" onclick="toggleHeaderPopover('user-popover')">
                            <div id="hdr-avatar" class="user-avatar-circle">
                                @php
                                $word= explode(" ", Auth::user()->name);
                                $first=$word[0][0];
                                $second=$word[1][0];
                                @endphp
                                {{$first}}{{$second}}
                            </div>
                            <div class="user-info-text">
                                <span id="hdr-user-name" class="user-info-name">{{Auth::user()->name}}</span>
                                <span id="hdr-user-role" class="user-info-role">

                                    @if(Auth::user()->isPedagogico)
                                    Diretor Pedagógico.
                                    @elseif(Auth::user()->isSecretaria)
                                    Secretaria Pedagoógica.
                                    @elseif(Auth::user()->isProfessor)
                                    Professor.
                                    @elseif(Auth::user()->isMembro)
                                    Comissão de Avaliação.
                                    @elseif(Auth::user()->isCordenador)
                                    Coordenador da Comissão.
                                    @elseif(Auth::user()->isEncarregado)
                                    Encarregado de Educação.
                                    @elseif(Auth::user()->isAluno)
                                    Aluno.
                                    @endif
                                </span>
                            </div>
                            <svg class="svg-icon" style="width: 14px; height: 14px;" viewBox="0 0 24 24">
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </button>

                        <div id="user-popover" class="popover-panel user-panel hidden">
                            <button type="button" class="user-option-btn" onclick=" return window.location.href=`{{route('profile.show')}}`">
                                <svg class="svg-icon" viewBox="0 0 24 24">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                                Ver Perfil
                            </button>
                            <button type="button" class="user-option-btn" onclick="toggleThemeMode()">
                                <svg class="svg-icon" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="5" />
                                    <line x1="12" y1="1" x2="12" y2="3" />
                                    <line x1="12" y1="21" x2="12" y2="23" />
                                    <line x1="4.22" y1="4.22" x2="5.64" y2="5.64" />
                                    <line x1="18.36" y1="18.36" x2="19.78" y2="19.78" />
                                    <line x1="1" y1="12" x2="3" y2="12" />
                                    <line x1="21" y1="12" x2="23" y2="12" />
                                </svg>
                                <span id="theme-toggle-label">Mudar Tema (Escuro)</span>
                            </button>
                            <form action="{{route('logout')}}" method="post">
                                @csrf
                                <button type="submit" class="user-option-btn danger" onclick="logoutSession()">
                                    <svg class="svg-icon" viewBox="0 0 24 24">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                        <polyline points="16 17 21 12 16 7" />
                                        <line x1="21" y1="12" x2="9" y2="12" />
                                    </svg>
                                    Terminar Sessão
                                </button>
                            </form>

                        </div>
                    </div>

                </div>
            </header>

            <!-- Page Content -->
            <main class="workspace">
                 @if (session('error'))
                    <div class="card-box" role="alert">{{ session('error') }}</div>
                    @endif

                    @if ($errors->any())
                    <div class="card-box" role="alert">
                        <strong>Não foi possível guardar os dados:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                <div id="sec-dashboard-main" style="display: flex; flex-direction: column; gap: 20px;">
                    @yield('content')
                   
                    {{ $slot }}

                </div>

                <!-- =============================================================== -->
                <!-- SECÇÃO 2: GESTÃO DOS MÓDULOS COM MODAIS DE REGISTO              -->
                <!-- =============================================================== -->
                <div id="sec-subservice-view" class="hidden" style="display: flex; flex-direction: column; gap: 20px;">
                    <div class="card-box" id="subservice-container"></div>
                </div>
            </main>
        </div>
    </div>
    <!-- ===================================================================== -->
    <!-- MODAL CENTRALIZADO DE REGISTO (TURMAS, FUNC., ALUNOS, DISC., COMISSÃO)-->
    <!-- ===================================================================== -->
    <div id="register-modal-backdrop" class="center-modal-backdrop hidden" onclick="closeRegisterModal(event)">
        <div class="center-modal-card" onclick="event.stopPropagation()">
            <div id="register-modal-content">

                @yield('conteudo')

            </div>
        </div>
    </div>


    <!-- ===================================================================== -->
    <!-- MODAL LATERAL DIREITO (SLIDE-OVER): VER PERFIL / LANÇAR NOTAS         -->
    <!-- ===================================================================== -->
    <div id="slide-modal-backdrop" class="modal-backdrop hidden" onclick="closeSlideModal(event)">
        <div class="slide-over-panel" onclick="event.stopPropagation()">
            <div id="slide-modal-body"></div>
            <button type="button" class="btn btn-outline" style="width: 100%; margin-top: 16px;"
                onclick="forceCloseSlideModal()">
                Fechar Painel Lateral
            </button>
        </div>
    </div>

    @stack('modals')

    @livewireScripts
</body>
<script src="{{asset('assetes/js/script.js')}}"></script>

</html>