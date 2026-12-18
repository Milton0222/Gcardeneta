<x-app-layout>
    @section('modulo-title')
    <h2 id="admin-section-title" class="header-page-title">Gestão de Disciplinas (RF-2)</h2>
    <p id="admin-section-sub" class="header-page-sub">Matriz curricular e alocação de docentes e Classes: <strong>{{ $disciplina->nome}}</strong></p>
    @endsection

    @section('content')

    <div class="card-box w-full min-w-0 p-2 grid grid-cols-3 sm:grid-cols-3 gap-2" role="group" aria-label="Navegar pelas secções de configuração" style="display: flex; gap: 5px; margin: auto;">
        <button type="button" class="btn btn-primary w-full  justify-center whitespace-normal text-center" data-config-tab="anos-lectivos" aria-controls="anos-lectivos" aria-pressed="false">Professores</button>
        <button type="button" class="btn btn-outline w-full  justify-center whitespace-normal text-center" data-config-tab="classes" aria-controls="classes" aria-pressed="false">Classes</button>
        <button type="button" class="btn btn-outline w-full  justify-center whitespace-normal text-center" data-config-tab="niveis-acesso" aria-controls="niveis-acesso" aria-pressed="true">Todas Atribuições</button>
    </div>
    <section id="anos-lectivos" class="card-box w-full min-w-0" data-config-panel role="region" aria-labelledby="titulo-anos-lectivos">
        <div class="card-header">
            <div>
                <h3 id="titulo-anos-lectivos" class="card-title">Distribuição de Professores</h3>
                <p class="card-subtitle">Aloca a <strong>{{$disciplina->nome}}</strong> aos seus respectivos professores.</p>
            </div>
        </div>

        <form method="POST" action="{{route('atribuicao.store')}}" class="filters-bar">
            @csrf
            <input type="hidden" name="tipo" value="1">
            <div class="filter-item">
                <label for="novo-ano-designacao">Disciplina</label>
                <select id="disciplina_id" name="disciplina_id" class="form-control" required>
                    <option selected value="{{$disciplina->id}}">{{$disciplina->nome}}-#{{$disciplina->carga_horaria}}</option>
                    @foreach($disciplinas as $disc)
                    <option value="{{$disc->id}}">{{$disc->nome}}-#{{$disc->carga_horaria}}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-item">
                <label for="novo-ano-fim">Professor</label>
                <select name="professor_id" id="" class="form-control">
                    <option value="">--Clica para Selecionar--</option>
                    @foreach($professores as $professor)
                    <option value="{{$professor->id}}">{{$professor->funcionario->name}}-#{{$professor->especialidade}}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-item">
                <label for="nova-classe-nivel">Ano Curricular</label>
                <select id="lectivo_id" name="lectivo_id" class="filter-select" required>
                    <option value="">--Clica para Selecionar--</option>
                    @foreach($lectivos as $lectivo)
                    <option value="{{$lectivo->id}}">{{$lectivo->designacao}}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-item">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary">Salvar</button>
            </div>
        </form>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Disciplina</th>
                        <th>Carga Horaria Total</th>
                        <th>Professor</th>
                        <th>Ano Curricular</th>
                        <th>Acções</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($atribuicoesp as $atribuicao)
                    <tr>
                        <td>{{$atribuicao->disciplina->nome}}</td>
                        <td>{{$atribuicao->disciplina->carga_horaria}}</td>
                        <td>
                            {{$atribuicao->professor->funcionario->name ?: 'n/d'}}
                        </td>
                        <td>{{$atribuicao->lectivo->designacao}}</td>
                        <td class="flex flex items-center gap-4">
                           <!-- <button form="" type="submit" onclick="update(@js($atribuicao))" class="btn btn-soft" title="Actualizar dados"><i aria-hidden="true" class="fa-solid fa-pen-to-square"></i></button>-->
                            @if(Auth::user()->isPedagogico)
                            <form method="POST" action="{{route('atribuicao.destroy',$atribuicao->id)}}" onsubmit="return confirm(`Tem a certeza que pretende apagar\nNº:{{$atribuicao->id}}:?`)">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline" title="Apagar Dados"> <i aria-hidden="true" class="fa-solid fa-trash-can"></i></button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">Nenhuma atribuição de professore foi feita.</td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </section>

    <section id="classes" class="card-box w-full min-w-0" data-config-panel role="region" aria-labelledby="titulo-classes">
        <div class="card-header">
            <div>
                <h3 id="titulo-classes" class="card-title">Distribuir <strong>{{$disciplina->nome}}</strong> nas respectivas Classes</h3>
                <p class="card-subtitle">Configure a disciplina e as respectivas classe.</p>
            </div>
        </div>

        <form method="POST" action="{{route('atribuicao.store')}}" class="filters-bar">
            @csrf
            <input type="hidden" name="tipo" value="2">
            <div class="filter-item">
                <label for="nova-classe-nome">Disciplina</label>
                <select id="disciplina_id" name="disciplina_id" class="form-control" required>
                    <option selected value="{{$disciplina->id}}">{{$disciplina->nome}}-#{{$disciplina->carga_horaria}}</option>
                    @foreach($disciplinas as $disc)
                    <option value="{{$disc->id}}">{{$disc->nome}}-#{{$disc->carga_horaria}}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-item">
                <label for="nova-classe-nivel">Classe</label>
                <select id="classe_id" name="classe_id" class="filter-select" required>
                    <option value="">--Clica para Selecionar--</option>
                    @foreach($classes as $classe)
                    <option value="{{$classe->id}}">{{$classe->nome}}Classe</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-item">
                <label for="nova-classe-nivel">Ano Curricular</label>
                <select id="lectivo_id" name="lectivo_id" class="filter-select" required>
                    <option value="">--Clica para Selecionar--</option>
                    @foreach($lectivos as $lectivo)
                    <option value="{{$lectivo->id}}">{{$lectivo->designacao}}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-item">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary">Salvar</button>
            </div>
        </form>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Disciplina</th>
                        <th>Carga Horaria Total</th>
                        <th>Classe</th>
                        <th>Ano Curricular</th>
                        <th>Acções</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($atribuicoesc as $atribuicao)
                    <tr>
                        <td>{{$atribuicao->disciplina->nome}}</td>
                        <td>{{$atribuicao->disciplina->carga_horaria}}</td>
                        <td>
                            {{$atribuicao->classe->nome ?: 'n/d'}} Classe
                        </td>
                        <td>{{$atribuicao->lectivo->designacao}}</td>
                       <td class="flex flex items-center gap-4">
                           <!-- <button form="" type="submit" onclick="update(@js($atribuicao))" class="btn btn-soft" title="Actualizar dados"><i aria-hidden="true" class="fa-solid fa-pen-to-square"></i></button>-->
                            @if(Auth::user()->isPedagogico)
                            <form method="POST" action="{{route('atribuicao.destroy',$atribuicao->id)}}" onsubmit="return confirm(`Tem a certeza que pretende apagar\nNº:{{$atribuicao->id}}:?`)">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline" title="Apagar Dados"> <i aria-hidden="true" class="fa-solid fa-trash-can"></i></button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">Nenhuma atribuição de classe foi feita.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!--Painel todas as atribuicoes-->
    <section id="niveis-acesso" class="card-box w-full min-w-0" data-config-panel role="region" aria-labelledby="titulo-niveis-acesso">
        <div class="card-header">
            <div>
                <h3 id="titulo-niveis-acesso" class="card-title">Atribuições curricular</h3>
                <p class="card-subtitle">Visualize as atribuições docentes e de classe.</p>
            </div>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Disciplina</th>
                        <th>Carga Horaria Total</th>
                        <th>Professor</th>
                        <th>Ano Curricular</th>
                        <th>Acções</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($atribuicoespall as $atribuicao)
                    <tr>
                        <td>{{$atribuicao->disciplina->nome}}</td>
                        <td>{{$atribuicao->disciplina->carga_horaria}}</td>
                        <td>
                            {{$atribuicao->professor->funcionario->name ?: 'n/d'}}
                        </td>
                        <td>{{$atribuicao->lectivo->designacao}}</td>
                        <td class="flex flex items-center gap-4">
                            <!-- <button form="" type="submit" onclick="update(@js($atribuicao))" class="btn btn-soft" title="Actualizar dados"><i aria-hidden="true" class="fa-solid fa-pen-to-square"></i></button>-->
                            @if(Auth::user()->isPedagogico)
                            <form method="POST" action="{{route('atribuicao.destroy',$atribuicao->id)}}" onsubmit="return confirm(`Tem a certeza que pretende apagar\nNº:{{$atribuicao->id}}:?`)">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline" title="Apagar Dados"> <i aria-hidden="true" class="fa-solid fa-trash-can"></i></button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">Nenhuma atribuição de professore foi feita.</td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="table-responsive" style="margin-top: 20px;">
            <table>
                <thead>
                    <tr>
                        <th>Disciplina</th>
                        <th>Carga Horaria Total</th>
                        <th>Classe</th>
                        <th>Ano Curricular</th>
                        <th>Acções</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($atribuicoescall as $atribuicao)
                    <tr>
                        <td>{{$atribuicao->disciplina->nome}}</td>
                        <td>{{$atribuicao->disciplina->carga_horaria}}</td>
                        <td>
                            {{$atribuicao->classe->nome ?: 'n/d'}} Classe
                        </td>
                        <td>{{$atribuicao->lectivo->designacao}}</td>
                        <td class="flex flex items-center gap-4">
                            <!-- <button form="" type="submit" onclick="update(@js($atribuicao))" class="btn btn-soft" title="Actualizar dados"><i aria-hidden="true" class="fa-solid fa-pen-to-square"></i></button>-->
                            @if(Auth::user()->isPedagogico)
                            <form method="POST" action="{{route('atribuicao.destroy',$atribuicao->id)}}" onsubmit="return confirm(`Tem a certeza que pretende apagar\nNº:{{$atribuicao->id}}:?`)">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline" title="Apagar Dados"> <i aria-hidden="true" class="fa-solid fa-trash-can"></i></button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">Nenhuma atribuição de classe foi feita.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>



    </section>
    @endsection
</x-app-layout>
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

    function update(dado) {

    }
</script>