<x-app-layout>
    @section('modulo-title')
        <h2 id="admin-section-title" class="header-page-title">Configuração do Sistema</h2>
        <p id="admin-section-sub" class="header-page-sub">Gestão de anos lectivos, classes e níveis de acesso.</p>
    @endsection

    @section('content')
       

        @if (session('error'))
            <div class="card-box" role="alert">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="card-box" role="alert">
                <strong>Não foi possível guardar as alterações:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card-box w-full min-w-0 p-2 grid grid-cols-3 sm:grid-cols-3 gap-2" role="group" aria-label="Navegar pelas secções de configuração" style="display: flex; gap: 5px; margin: auto;">
            <button type="button" class="btn btn-primary w-full  justify-center whitespace-normal text-center" data-config-tab="anos-lectivos" aria-controls="anos-lectivos" aria-pressed="true">Anos lectivos</button>
            <button type="button" class="btn btn-outline w-full  justify-center whitespace-normal text-center" data-config-tab="classes" aria-controls="classes" aria-pressed="false">Classes</button>
            <button type="button" class="btn btn-outline w-full  justify-center whitespace-normal text-center" data-config-tab="niveis-acesso" aria-controls="niveis-acesso" aria-pressed="false">Níveis de acesso</button>
        </div>

        <section id="anos-lectivos" class="card-box w-full min-w-0" data-config-panel role="region" aria-labelledby="titulo-anos-lectivos">
            <div class="card-header">
                <div>
                    <h3 id="titulo-anos-lectivos" class="card-title">Anos lectivos</h3>
                    <p class="card-subtitle">Registe e actualize os períodos escolares.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('configuracao.anos.store') }}" class="filters-bar">
                @csrf
                <div class="filter-item">
                    <label for="novo-ano-designacao">Designação</label>
                    <input id="novo-ano-designacao" name="designacao" class="form-control" value="{{ old('designacao') }}" placeholder="2026/2027" required maxlength="30">
                </div>
                <div class="filter-item">
                    <label for="novo-ano-inicio">Data de início</label>
                    <input id="novo-ano-inicio" type="date" name="data_inicio" class="form-control" value="{{ old('data_inicio') }}" required>
                </div>
                <div class="filter-item">
                    <label for="novo-ano-fim">Data de fim</label>
                    <input id="novo-ano-fim" type="date" name="data_fim" class="form-control" value="{{ old('data_fim') }}" required>
                </div>
                <div class="filter-item">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary">Adicionar ano lectivo</button>
                </div>
            </form>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Designação</th>
                            <th>Data de início</th>
                            <th>Data de fim</th>
                            <th>Acções</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($anosLectivos as $anoLectivo)
                            <tr>
                                <td>
                                    <form id="actualizar-ano-{{ $anoLectivo->id }}" method="POST" action="{{ route('configuracao.anos.update', $anoLectivo) }}">
                                        @csrf
                                        @method('PUT')
                                    </form>
                                    <input form="actualizar-ano-{{ $anoLectivo->id }}" name="designacao" class="form-control" aria-label="Designação do ano lectivo" value="{{ $anoLectivo->designacao }}" required maxlength="30">
                                </td>
                                <td><input form="actualizar-ano-{{ $anoLectivo->id }}" type="date" name="data_inicio" class="form-control" aria-label="Data de início" value="{{ $anoLectivo->data_inicio }}" required></td>
                                <td><input form="actualizar-ano-{{ $anoLectivo->id }}" type="date" name="data_fim" class="form-control" aria-label="Data de fim" value="{{ $anoLectivo->data_fim }}" required></td>
                                <td class="flex flex items-center gap-4">
                                    <button form="actualizar-ano-{{ $anoLectivo->id }}" type="submit" class="btn btn-soft" title="Actualizar dados"><i aria-hidden="true" class="fa-solid fa-pen-to-square"></i></button>
                                    <form method="POST" action="{{ route('configuracao.anos.destroy', $anoLectivo) }}" onsubmit="return confirm('Tem a certeza que pretende apagar este ano lectivo?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline" title="Apagar Dados"> <i aria-hidden="true" class="fa-solid fa-trash-can"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4">Ainda não existem anos lectivos registados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section id="classes" class="card-box w-full min-w-0" data-config-panel role="region" aria-labelledby="titulo-classes">
            <div class="card-header">
                <div>
                    <h3 id="titulo-classes" class="card-title">Classes</h3>
                    <p class="card-subtitle">Configure as classes e o respectivo nível de ensino.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('configuracao.classes.store') }}" class="filters-bar">
                @csrf
                <div class="filter-item">
                    <label for="nova-classe-nome">Nome da classe</label>
                    <input id="nova-classe-nome" name="nome" class="form-control" value="{{ old('nome') }}" placeholder=" ex: 7.ª/8.ª/9.ª" required maxlength="5">
                </div>
                <div class="filter-item">
                    <label for="nova-classe-nivel">Nível de ensino</label>
                    <select id="nova-classe-nivel" name="nivel" class="filter-select" required>
                        <option value="">Seleccione um nível</option>
                        @foreach ($niveisEnsino as $valor => $rotulo)
                            <option value="{{ $valor }}" @selected(old('nivel') === $valor)>{{ $rotulo }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-item">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary">Adicionar classe</button>
                </div>
            </form>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Classe</th>
                            <th>Nível</th>
                            <th>Acções</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($classes as $classe)
                            <tr>
                                <td>
                                    <form id="actualizar-classe-{{ $classe->id }}" method="POST" action="{{ route('configuracao.classes.update', $classe) }}">
                                        @csrf
                                        @method('PUT')
                                    </form>
                                    <input form="actualizar-classe-{{ $classe->id }}" name="nome" class="form-control" aria-label="Nome da classe" value="{{ $classe->nome }}" required maxlength="5">
                                </td>
                                <td>
                                    <select form="actualizar-classe-{{ $classe->id }}" name="nivel" class="filter-select" aria-label="Nível de ensino" required>
                                        @foreach ($niveisEnsino as $valor => $rotulo)
                                            <option value="{{ $valor }}" @selected($classe->nivel === $valor)>{{ $rotulo }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="flex flex items-center gap-4">
                                    <button form="actualizar-classe-{{ $classe->id }}" type="submit" class="btn btn-soft" title="Actualizar dados"><i aria-hidden="true" class="fa-solid fa-pen-to-square"></i></button>
                                    <form method="POST" action="{{ route('configuracao.classes.destroy', $classe) }}" onsubmit="return confirm('Tem a certeza que pretende apagar esta classe?')">
                                        @csrf
                                        @method('DELETE')
                                       <button type="submit" class="btn btn-outline" title="Apagar Dados"> <i aria-hidden="true" class="fa-solid fa-trash-can"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3">Ainda não existem classes registadas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section id="niveis-acesso" class="card-box w-full min-w-0" data-config-panel role="region" aria-labelledby="titulo-niveis-acesso">
            <div class="card-header">
                <div>
                    <h3 id="titulo-niveis-acesso" class="card-title">Níveis de acesso</h3>
                    <p class="card-subtitle">Seleccione os perfis que cada utilizador pode assumir.</p>
                </div>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Utilizador</th>
                            <th>Email</th>
                            <th>Perfis de acesso</th>
                            <th>Acção</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($utilizadores as $utilizador)
                            <tr>
                                <td>
                                    <form id="acessos-utilizador-{{ $utilizador->id }}" method="POST" action="{{ route('configuracao.acessos.update', $utilizador) }}">
                                        @csrf
                                        @method('PUT')
                                    </form>
                                    {{ $utilizador->name }}
                                </td>
                                <td>{{ $utilizador->email }}</td>
                                <td>
                                    <div class="grid grid-cols-2 gap-2">
                                        @foreach ($niveisAcesso as $campo => $rotulo)
                                            <label class="inline-flex items-center gap-2">
                                                <input form="acessos-utilizador-{{ $utilizador->id }}" type="checkbox" name="niveis[]" value="{{ $campo }}" @checked($utilizador->{$campo})>
                                                <span>{{ $rotulo }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="flex flex items-center gap-4">
                                    <button form="acessos-utilizador-{{ $utilizador->id }}" type="submit" class="btn btn-soft" title="Salvar modififacações"><i aria-hidden="true" class="fa-solid fa-pen-to-square"></i></button>
                                     <form method="POST" action="{{ route('configuracao.user.destroy', $utilizador->id) }}" onsubmit="return confirm('Tem a certeza que pretende apagar este ano lectivo?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline" title="Apagar Dados"> <i aria-hidden="true" class="fa-solid fa-trash-can"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $utilizadores->links() }}</div>
        </section>

        <script>
            (() => {
                const tabs = document.querySelectorAll('[data-config-tab]');
                const panels = document.querySelectorAll('[data-config-panel]');

                const activateTab = (tab) => {
                    tabs.forEach((item) => {
                        const active = item === tab;
                        item.setAttribute('aria-pressed', active);
                        item.classList.toggle('btn-primary', active);
                        item.classList.toggle('btn-outline', !active);
                    });

                    panels.forEach((panel) => {
                        panel.hidden = panel.id !== tab.dataset.configTab;
                    });
                };

                tabs.forEach((tab) => {
                    tab.addEventListener('click', () => activateTab(tab));
                });

                activateTab(tabs[0]);
            })();
        </script>
    @endsection
</x-app-layout>
