<x-guest-layout>
     @section('auth1')
  Criação de Perfil
  @endsection

    @section('auth')

    <!-- COLUNA 2: FORMULÁRIO DE LOGIN -->
    <div class="auth-col-form">
         <x-validation-errors class="mb-4" />
        <x-validation-errors class="mb-4" />
        <span class="badge badge-orange" style="align-self: flex-start; margin-bottom: 10px;">Portal
            Institucional</span>
        <h2 style="font-size: 24px; font-weight: 800;">Criar conta</h2>
        <p style="font-size: 13px; color: var(--text-muted); margin-top: 4px;">
            Introduza os seus dados de acesso e selecione um perfil abaixo.
        </p>



        <form method="POST" action="{{ route('register') }}">
        @csrf
            <div class="form-group">
                <label class="form-label" for="login-profile">Perfil de Acesso</label>
                <select id="register-profile" class="form-control" required>

                    <option value="">Selecionar</option>
                    <option value="aluno">Aluno</option>
                    <option value="encarregado">Encarregado de Educação</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="login-email">Nome Completo</label>
                <x-input type="text" id="name" name="name" class="form-control"
                    required :value="old('name')" autofocus autocomplete="name" />
                <div id="err-email" class="error-msg hidden">Introduza o primeiro e ultimo nome.</div>
            </div>
            <div class="form-group">
                <label class="form-label" for="login-email">E-mail Institucional</label>
                <x-input type="email" id="email" name="email" class="form-control" placeholder="exemplo@quibaula.ao.co"
                    required :value="old('email')" autofocus autocomplete="username" />
                <div id="err-email" class="error-msg hidden">Introduza um endereço de e-mail válido.</div>
            </div>

            <div class="form-group">
                <label class="form-label" for="login-pwd">Palavra-passe</label>
                <div class="input-with-btn">
                    <input type="password" id="login-pwd" name="password" class="form-control" required>
                    <button type="button" class="eye-toggle-btn" onclick="togglePwdView()" title="Mostrar/Ocultar senha">
                        <svg class="svg-icon" viewBox="0 0 24 24">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </button>
                </div>
                <div id="err-pwd" class="error-msg hidden">A palavra-passe deve ter no mínimo 6 caracteres.</div>
            </div>
            <div class="form-group">
                <label class="form-label" for="login-pwd">Confirmar Palavra-passe</label>
                <div class="input-with-btn">
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                    <button type="button" class="eye-toggle-btn" onclick="togglePwdView()" title="Mostrar/Ocultar senha">
                        <svg class="svg-icon" viewBox="0 0 24 24">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </button>
                </div>
                <div id="err-pwd" class="error-msg hidden">A palavra-passe deve ser igual a anterior.</div>
            </div>

            <button type="submit" class="btn btn-primary"
                style="width: 100%; padding: 12px; font-size: 14px; margin-top: 6px;">
                Criar perfil
            </button>
        </form>
    </div>

    @endsection
   

</x-guest-layout>