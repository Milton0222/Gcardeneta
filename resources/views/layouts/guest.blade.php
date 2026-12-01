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
    <link rel="stylesheet" href="{{asset('assetes/css/style.css')}}">
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Styles -->
    @livewireStyles
</head>

<body>
     <div id="view-login" class="auth-wrapper">
    <div class="auth-topbar">
      <div class="auth-topbar-inner">
        <button class="btn btn-outline" onclick="return window.location.href='/'">
          <svg class="svg-icon" viewBox="0 0 24 24">
            <line x1="19" y1="12" x2="5" y2="12" />
            <polyline points="12 19 5 12 12 5" />
          </svg>
          Voltar ao Início
        </button>
        <span class="badge badge-orange">Acesso Restrito • Colégio da Quibaúla</span>
      </div>
    </div>

    <main class="auth-main">
      <div class="auth-row">

          <!-- COLUNA 1: DICAS DE SEGURANÇA -->
        <div class="auth-col-security">
          <div>
            <span style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em;">
              Segurança da Informação
            </span>
            <h2 style="font-size: 25px; font-weight: 800; margin-top: 6px;">Dicas de Segurança</h2>
            <p style="font-size: 13px; margin-top: 8px; color: #FFF7ED;">
              Boas práticas obrigatórias para proteção dos dados académicos:
            </p>

            <div class="sec-tip-list">
              <div class="sec-tip-item">
                <svg class="svg-icon" viewBox="0 0 24 24">
                  <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                  <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                </svg>
                <div>
                  <strong>Credenciais Intransmissíveis</strong>
                  <span>Nunca partilhe a sua senha. As palavras-passe são protegidas com hash criptográfico
                    BCrypt.</span>
                </div>
              </div>

              <div class="sec-tip-item">
                <svg class="svg-icon" viewBox="0 0 24 24">
                  <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                </svg>
                <div>
                  <strong>Controlo por Perfil (RBAC)</strong>
                  <span>Cada utilizador acede apenas aos módulos e turmas autorizados pela Direção.</span>
                </div>
              </div>

              <div class="sec-tip-item">
                <svg class="svg-icon" viewBox="0 0 24 24">
                  <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                  <polyline points="16 17 21 12 16 7" />
                  <line x1="21" y1="12" x2="9" y2="12" />
                </svg>
                <div>
                  <strong>Encerre Sessão em Postos Partilhados</strong>
                  <span>Utilize sempre o botão "Terminar Sessão" após lançar notas na secretaria ou sala docente.</span>
                </div>
              </div>

              <div class="sec-tip-item">
                <svg class="svg-icon" viewBox="0 0 24 24">
                  <circle cx="12" cy="12" r="10" />
                  <polyline points="12 6 12 12 16 14" />
                </svg>
                <div>
                  <strong>Trilha de Auditoria Ativa</strong>
                  <span>Todas as alterações de notas, cadastros e homologações ficam registadas nos logs.</span>
                </div>
              </div>
            </div>
          </div>

          <div
            style="margin-top: 20px; padding-top: 12px; border-top: 1px solid rgba(255,255,255,0.25); font-size: 12px;">
            Suporte TI: secretaria@colegioquibaula.ed.ao
          </div>
        </div>
 
        @yield('auth')
        {{ $slot }}


      </div>
    </main>

    <footer class="compact-footer">
      <div class="container compact-footer-inner">
        <span>Colégio da Quibaúla — Gângula, Cuanza-Sul, Angola</span>
        <span>Juvenal Filipe Gando • ISUP 2026</span>
      </div>
    </footer>
    </div>

    @livewireScripts
</body>

</html>