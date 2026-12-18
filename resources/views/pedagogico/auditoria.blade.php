<x-app-layout>
    @section('modulo-title')
        <h2 id="admin-section-title" class="header-page-title">Logs de Auditoria</h2>
        <p id="admin-section-sub" class="header-page-sub">Registo das operações académicas realizadas no sistema.</p>
    @endsection

    @section('content')
        <section class="card-box">
            <div class="card-header">
                <div>
                    <h3 class="card-title">Histórico de operações</h3>
                    <p class="card-subtitle">Lançamento de avaliações, homologação de pautas e registo de presenças.</p>
                </div>
            </div>

            <div class="table-responsive" style="margin-top:16px;">
                <table>
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Hora</th>
                            <th>Quem fez</th>
                            <th>Serviço</th>
                            <th>Entidade afectada</th>
                            <th class="text-center">Acesso</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td>{{ $log->occurred_at->format('d/m/Y') }}</td>
                                <td>{{ $log->occurred_at->format('H:i:s') }}</td>
                                <td><strong>{{ $log->user->name ?? 'Utilizador removido' }}</strong></td>
                                <td>{{ $log->service }}</td>
                                <td>
                                    {{ $log->entity_label }}
                                    @if($log->entity_id)
                                        <small>(#{{ $log->entity_id }})</small>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($log->url)
                                        <a class="btn btn-outline" href="{{ $log->url }}">Abrir entidade</a>
                                    @else
                                        <span>—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Ainda não existem logs de auditoria.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top:16px;">
                {{ $logs->links() }}
            </div>
        </section>
    @endsection
</x-app-layout>
