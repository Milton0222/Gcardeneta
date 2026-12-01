<x-guest-layout>
   

       
        @section('auth')
              <!-- COLUNA 2: FORMULÁRIO DE LOGIN -->
        <div class="auth-col-form">
             <x-validation-errors class="mb-4" />
          <span class="badge badge-orange" style="align-self: flex-start; margin-bottom: 10px;">Portal
            Institucional</span>
          <h2 style="font-size: 24px; font-weight: 800;">Iniciar Sessão</h2>
          <p style="font-size: 13px; color: var(--text-muted); margin-top: 4px;">
            Introduza os seus dados de acesso ou selecione um perfil abaixo.
          </p>

         <!-- <div class="quick-profiles">
            <span class="quick-profiles-label">Acesso Rápido (Perfis):</span>
            <div class="quick-profiles-grid">
              <button type="button" class="quick-btn" onclick="fillLoginPreset('diretor')">Diretor Pedagógico</button>
              <button type="button" class="quick-btn" onclick="fillLoginPreset('secretaria')">Secretaria
                Pedagógica</button>
              <button type="button" class="quick-btn" onclick="fillLoginPreset('professor')">Professor</button>
              <button type="button" class="quick-btn" onclick="fillLoginPreset('encarregado')">Encarregado</button>
            </div>
          </div>-->

          <form id="login-form1"  action="{{route('login')}}" method="post">
             @csrf
           <!-- <div class="form-group">
              <label class="form-label" for="login-profile">Perfil de Acesso</label>
              <select id="login-profile" class="form-control">
                <option value="diretor">Diretor Pedagógico</option>
                <option value="secretaria">Secretaria Pedagógica</option>
                <option value="professor">Professor / Coordenador</option>
                <option value="encarregado">Encarregado de Educação</option>
              </select>
            </div>-->

            <div class="form-group">
              <label class="form-label" for="login-email">E-mail Institucional</label>
              <x-input type="email" id="email" name="email" class="form-control" placeholder="exemplo@quibaula.ao.co"
                required :value="old('email')" autofocus autocomplete="username" />
              <div id="err-email" class="error-msg hidden">Introduza um endereço de e-mail válido.</div>
            </div>

            <div class="form-group">
              <label class="form-label" for="login-pwd">Palavra-passe</label>
              <div class="input-with-btn">
                <input type="password" id="login-pwd" name="password" class="form-control"  required>
                <button type="button" class="eye-toggle-btn" onclick="togglePwdView()" title="Mostrar/Ocultar senha">
                  <svg class="svg-icon" viewBox="0 0 24 24">
                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                    <circle cx="12" cy="12" r="3" />
                  </svg>
                </button>
              </div>
              <div id="err-pwd" class="error-msg hidden">A palavra-passe deve ter no mínimo 6 caracteres.</div>
            </div>

            <button type="submit" class="btn btn-primary"
              style="width: 100%; padding: 12px; font-size: 14px; margin-top: 6px;">
              Entrar no Sistema
            </button>
          </form>
        </div>

        @endsection

    
</x-guest-layout>
