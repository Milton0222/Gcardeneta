<x-app-layout>
     @section('modulo-title')
        <h2 id="admin-section-title" class="header-page-title">Revisão de Pautas Homologadas</h2>
         <p id="admin-section-sub" class="header-page-sub">Aprovação colectiva das pautas pelos membros e pelo coordenador da comissão.</p>
    @endsection

    @section('content')
         @if($errors->any())
             <div class="card-box" style="margin-bottom:16px;border-color:#dc2626;">
                 <strong>Não foi possível registar a revisão.</strong>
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
                     <h3 class="card-title">Pautas para revisão</h3>
                     <p class="card-subtitle">São apresentadas apenas pautas homologadas pelas comissões a que pertence.</p>
                 </div>
             </div>

             @if($pautas->isEmpty())
                 <p class="card-subtitle" style="margin-top:16px;">Não existem pautas homologadas disponíveis para revisão.</p>
             @else
                 <form method="GET" action="{{ route('pauta.revisao') }}" class="filters-bar">
                     <div class="filter-item" style="min-width:360px;">
                         <label for="revisao-pauta">Pauta homologada</label>
                         <select id="revisao-pauta" name="pauta_id" class="filter-select" onchange="this.form.submit()">
                             @foreach($pautas as $pauta)
                                 <option value="{{ $pauta->id }}" @selected($pautaSelecionada && $pautaSelecionada->id === $pauta->id)>
                                     {{ $pauta->turma->classe->nome ?? '' }}ª Classe ·
                                     Turma {{ $pauta->turma->designacao }} ·
                                     {{ $pauta->trimestre }} ·
                                     {{ $pauta->tipo === 'Mini Pauta' ? ($pauta->disciplina->nome ?? 'Disciplina') : 'Pauta final' }}
                                 </option>
                             @endforeach
                         </select>
                     </div>
                 </form>

                 @if($pautaSelecionada)
                     @php
                         $classeEstado = match($estadoRevisao) {
                             'Aprovado' => 'badge-success',
                             'Invalidado' => 'badge-danger',
                             'Em análise' => 'badge-warning',
                             default => 'badge-orange',
                         };
                     @endphp

                     <div class="boletim-summary" style="margin-top:16px;">
                         <div><strong>Estado da revisão</strong><span class="badge {{ $classeEstado }}">{{ $estadoRevisao }}</span></div>
                         <div><strong>Tipo</strong>{{ $pautaSelecionada->tipo === 'Mini Pauta' ? 'Mini-pauta' : 'Pauta final' }}</div>
                         <div><strong>Trimestre</strong>{{ $pautaSelecionada->trimestre }}</div>
                         <div><strong>Turma</strong>{{ $pautaSelecionada->turma->classe->nome ?? '' }}ª · {{ $pautaSelecionada->turma->designacao }}</div>
                         <div><strong>Ano lectivo</strong>{{ $pautaSelecionada->turma->lectivo->designacao ?? '' }}</div>
                         <div><strong>Comissão</strong>{{ $pautaSelecionada->comissao->designacao }}</div>
                         <div><strong>Coordenador</strong>{{ $pautaSelecionada->comissao->cordenador->funcionario->name ?? 'Não informado' }}</div>
                         <div><strong>Homologada em</strong>{{ $pautaSelecionada->data_homologado?->format('d/m/Y') ?? 'Não informada' }}</div>
                         <div><strong>Aprovações dos membros</strong>{{ $aprovacoesMembros }} / {{ $totalMembros }}</div>
                         <div><strong>Aprovação do coordenador</strong>{{ $aprovacaoCoordenador ? 'Aprovada' : 'Pendente' }}</div>
                     </div>

                     <div class="table-responsive" style="margin-top:16px;">
                         <table>
                             <thead>
                                 <tr>
                                     <th>N.º</th>
                                     <th>Aluno</th>
                                     @if($pautaSelecionada->tipo === 'Mini Pauta')
                                         <th class="text-center">MC</th>
                                         <th class="text-center">NPT</th>
                                         <th class="text-center">MT</th>
                                     @else
                                         <th class="text-center">MF</th>
                                     @endif
                                     <th class="text-center">Situação</th>
                                 </tr>
                             </thead>
                             <tbody>
                                 @forelse($pautaSelecionada->itens as $item)
                                     <tr>
                                         <td>{{ $loop->iteration }}</td>
                                         <td><strong>{{ $item->matricula->aluno->perfilAluno->name ?? 'Aluno sem nome' }}</strong></td>
                                         @if($pautaSelecionada->tipo === 'Mini Pauta')
                                             <td class="text-center">{{ number_format((float) $item->mc, 2, ',', '.') }}</td>
                                             <td class="text-center">{{ number_format((float) $item->npt, 2, ',', '.') }}</td>
                                             <td class="text-center">{{ number_format((float) $item->mt, 2, ',', '.') }}</td>
                                         @else
                                             <td class="text-center">{{ number_format((float) $item->mf, 2, ',', '.') }}</td>
                                         @endif
                                         <td class="text-center">
                                             <span class="badge {{ $item->situcao === 'Apto' ? 'badge-success' : ($item->situcao === 'Recurso' ? 'badge-warning' : 'badge-danger') }}">
                                                 {{ $item->situcao }}
                                             </span>
                                         </td>
                                     </tr>
                                 @empty
                                     <tr>
                                         <td colspan="{{ $pautaSelecionada->tipo === 'Mini Pauta' ? 7 : 6 }}" class="text-center">Esta pauta não contém itens.</td>
                                     </tr>
                                 @endforelse
                             </tbody>
                         </table>
                     </div>

                     <form method="POST" action="{{ route('Pauta.revisar', $pautaSelecionada->id) }}" class="card-box" style="margin-top:16px;">
                         @csrf
                         <div class="card-header">
                             <div>
                                 <h3 class="card-title">Registar decisão</h3>
                                 <p class="card-subtitle">
                                     A pauta só fica aprovada após aprovação de todos os membros e do coordenador.
                                 </p>
                             </div>
                         </div>
                         @if($decisaoAtual)
                             <p class="card-subtitle">A sua decisão actual: <strong>{{ $decisaoAtual }}</strong>.</p>
                         @endif
                         <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:12px;">
                             <button type="submit" name="decisao" value="Aprovado" class="btn btn-primary">Aprovar pauta</button>
                             <button type="submit" name="decisao" value="Invalidado" class="btn btn-outline" style="border-color:#dc2626;color:#dc2626;">Invalidar pauta</button>
                         </div>
                     </form>
                 @endif
             @endif
         </section>
    @endsection
</x-app-layout>