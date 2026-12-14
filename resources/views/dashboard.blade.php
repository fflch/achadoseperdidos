<x-app-layout>

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
@endpush

<div class="py-3" style="font-family: 'Inter', sans-serif;">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="font-weight-bold mb-1 text-dark">Dashboard</h4>
            <p class="text-muted small mb-0">Visão geral dos itens achados e entregues</p>
        </div>
        <div class="mt-2 mt-sm-0">
            <a href="{{ route('items.index') }}" class="btn btn-primary btn-sm mr-2">
                <i class="fas fa-box-open mr-1"></i> Gerenciar Itens
            </a>
            <a href="{{ route('statistics') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-chart-bar mr-1"></i> Estatísticas
            </a>
        </div>
    </div>

    {{-- Top KPI Cards --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-sm-6 mb-3">
            <a href="{{ route('items.index') }}" class="light-metric-card lmc-total">
                <span class="lmc-bg-digit">{{ $totalItems }}</span>
                <div class="lmc-top-bar">
                    <div class="lmc-icon-box"><i class="fas fa-boxes"></i></div>
                    <span class="lmc-badge">Geral</span>
                </div>
                <div class="lmc-content">
                    <div class="lmc-value">{{ $totalItems }}</div>
                    <div class="lmc-label">Total de Itens</div>
                </div>
                <div class="lmc-progress-track">
                    <div class="lmc-progress-fill" style="width: {{ $totalItems > 0 ? 100 : 0 }}%;"></div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-sm-6 mb-3">
            <a href="{{ route('items.index', ['status' => 'disponivel']) }}" class="light-metric-card lmc-available">
                <span class="lmc-bg-digit">{{ $availableItems }}</span>
                <div class="lmc-top-bar">
                    <div class="lmc-icon-box"><i class="fas fa-clock"></i></div>
                    <span class="lmc-badge">{{ $availablePct }}%</span>
                </div>
                <div class="lmc-content">
                    <div class="lmc-value">{{ $availableItems }}</div>
                    <div class="lmc-label">Disponíveis</div>
                </div>
                <div class="lmc-progress-track">
                    <div class="lmc-progress-fill" style="width: {{ $availablePct }}%;"></div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-sm-6 mb-3">
            <a href="{{ route('items.index', ['status' => 'entregue']) }}" class="light-metric-card lmc-delivered">
                <span class="lmc-bg-digit">{{ $deliveredItems }}</span>
                <div class="lmc-top-bar">
                    <div class="lmc-icon-box"><i class="fas fa-check-circle"></i></div>
                    <span class="lmc-badge">{{ $deliveredPct }}%</span>
                </div>
                <div class="lmc-content">
                    <div class="lmc-value">{{ $deliveredItems }}</div>
                    <div class="lmc-label">Entregues</div>
                </div>
                <div class="lmc-progress-track">
                    <div class="lmc-progress-fill" style="width: {{ $deliveredPct }}%;"></div>
                </div>
            </a>
        </div>

        <div class="col-xl-3 col-sm-6 mb-3">
            <a href="{{ route('items.index') }}" class="light-metric-card lmc-today">
                <span class="lmc-bg-digit">{{ $foundToday }}</span>
                <div class="lmc-top-bar">
                    <div class="lmc-icon-box"><i class="fas fa-calendar-day"></i></div>
                    <span class="lmc-badge">Hoje</span>
                </div>
                <div class="lmc-content">
                    <div class="lmc-value">{{ $foundToday }}</div>
                    <div class="lmc-label">Encontrados Hoje</div>
                </div>
                <div class="lmc-progress-track">
                    <div class="lmc-progress-fill" style="width: {{ $foundTodayPct }}%;"></div>
                </div>
            </a>
        </div>
    </div>

    {{-- Main Charts & Quick Actions --}}
    <div class="row mb-4">
        <div class="col-lg-8 mb-4 mb-lg-0">
            <div class="panel-card h-100">
                <div class="panel-card-header">
                    <h5 class="panel-card-title">
                        <i class="fas fa-chart-bar text-primary mr-2"></i>Itens por Mês (Últimos 6 Meses)
                    </h5>
                    <a href="{{ route('statistics') }}" class="small text-primary font-weight-bold">Ver tendência anual</a>
                </div>
                <div class="panel-card-body">
                    <div class="chart-box" style="height: 320px;">
                        <canvas id="barChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 d-flex flex-column">
            <div class="panel-card mb-4">
                <div class="panel-card-header">
                    <h5 class="panel-card-title">
                        <i class="fas fa-bolt text-warning mr-2"></i>Busca & Acesso Rápido
                    </h5>
                </div>
                <div class="panel-card-body">
                    <form action="{{ route('items.index') }}" method="GET" class="mb-3">
                        <div class="input-group input-group-sm">
                            <input type="text" name="search" class="form-control" placeholder="Buscar item por nome ou descrição...">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-primary" title="Buscar">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>

                    <a href="{{ route('items.index', ['status' => 'disponivel']) }}" class="quick-filter-link">
                        <span><i class="fas fa-box text-success mr-2"></i>Itens disponíveis</span>
                        <span class="badge badge-success">{{ $availableItems }}</span>
                    </a>
                    <a href="{{ route('items.index', ['status' => 'entregue']) }}" class="quick-filter-link">
                        <span><i class="fas fa-handshake text-primary mr-2"></i>Itens entregues</span>
                        <span class="badge badge-primary">{{ $deliveredItems }}</span>
                    </a>
                    <a href="{{ route('items.export') }}" class="quick-filter-link mb-0">
                        <span><i class="fas fa-file-csv text-secondary mr-2"></i>Exportar relatório CSV</span>
                        <i class="fas fa-download text-muted small"></i>
                    </a>
                </div>
            </div>

            <div class="panel-card flex-fill">
                <div class="panel-card-header">
                    <h5 class="panel-card-title">
                        <i class="fas fa-chart-pie text-info mr-2"></i>Distribuição por Status
                    </h5>
                </div>
                <div class="panel-card-body d-flex flex-column justify-content-center">
                    @if($totalItems > 0)
                        <div class="chart-box" style="height: 200px;">
                            <canvas id="donutChart"></canvas>
                        </div>
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                            <span class="small">Nenhum item cadastrado ainda.</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom Operational Row --}}
    <div class="row">
        <div class="col-lg-4 mb-4 mb-lg-0">
            <div class="panel-card h-100">
                <div class="panel-card-header">
                    <h5 class="panel-card-title">
                        <i class="fas fa-tachometer-alt text-success mr-2"></i>Taxa de Devolução
                    </h5>
                    <span class="badge {{ $deliveryRate >= 70 ? 'badge-success' : ($deliveryRate >= 40 ? 'badge-warning' : 'badge-secondary') }}">
                        {{ $deliveryRate }}%
                    </span>
                </div>
                <div class="panel-card-body">
                    <div class="chart-box mb-3" style="height: 150px;">
                        <canvas id="gaugeChart"></canvas>
                    </div>
                    <div class="text-center mb-3">
                        <div class="h4 font-weight-bold mb-0">{{ $deliveryRate }}%</div>
                        <small class="text-muted">{{ $deliveredItems }} de {{ $totalItems }} itens devolvidos</small>
                    </div>
                    <div class="border-top pt-3 small">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Entregues hoje</span>
                            <span class="font-weight-bold text-primary">{{ $deliveredToday }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Aguardando há +30 dias</span>
                            <span class="font-weight-bold {{ $oldAvailableItems > 0 ? 'text-warning' : 'text-muted' }}">{{ $oldAvailableItems }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="panel-card h-100">
                <div class="panel-card-header">
                    <h5 class="panel-card-title">
                        <i class="fas fa-history text-secondary mr-2"></i>Atividade Recente
                    </h5>
                    <a href="{{ route('items.index') }}" class="small text-primary font-weight-bold">Ver todos</a>
                </div>
                <div class="panel-card-body p-0">
                    @if($recentActivity->isEmpty())
                        <div class="text-center text-muted py-5">
                            <i class="fas fa-folder-open fa-2x mb-2 d-block"></i>
                            <span class="small">Nenhuma movimentação registrada até o momento.</span>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Item</th>
                                        <th>Status</th>
                                        <th>Achado em</th>
                                        <th class="text-right">Ação</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentActivity as $item)
                                        <tr>
                                            <td>
                                                <div class="font-weight-bold text-dark">{{ $item->name }}</div>
                                                <small class="text-muted">{{ \Illuminate\Support\Str::limit($item->description, 55) }}</small>
                                            </td>
                                            <td class="align-middle">
                                                <span class="badge {{ $item->status->badgeClass() }}">
                                                    {{ $item->status->label() }}
                                                </span>
                                            </td>
                                            <td class="align-middle text-muted small">
                                                {{ $item->found_at?->format('d/m/Y') ?? '—' }}
                                            </td>
                                            <td class="align-middle text-right">
                                                <a href="{{ route('items.index', ['search' => $item->name]) }}" class="btn btn-outline-primary btn-sm">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const monthlyStats = @json($monthlyStats);
    const labels = monthlyStats.map(d => d.label);
    const foundValues = monthlyStats.map(d => d.count);
    const deliveredValues = monthlyStats.map(d => d.delivered);

    const barEl = document.getElementById('barChart');
    if (barEl) {
        new Chart(barEl, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Encontrados',
                        data: foundValues,
                        backgroundColor: '#4f46e5',
                        borderRadius: 4,
                        maxBarThickness: 32
                    },
                    {
                        label: 'Entregues',
                        data: deliveredValues,
                        backgroundColor: '#10b981',
                        borderRadius: 4,
                        maxBarThickness: 32
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, stepSize: 1 },
                        grid: { color: 'rgba(0, 0, 0, 0.05)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

    const donutEl = document.getElementById('donutChart');
    if (donutEl) {
        new Chart(donutEl, {
            type: 'doughnut',
            data: {
                labels: ['Disponíveis', 'Entregues'],
                datasets: [{
                    data: [{{ $availableItems }}, {{ $deliveredItems }}],
                    backgroundColor: ['#10b981', '#3b82f6'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }

    const gaugeEl = document.getElementById('gaugeChart');
    if (gaugeEl) {
        const hasItems = {{ $totalItems }} > 0;
        new Chart(gaugeEl, {
            type: 'doughnut',
            data: {
                labels: hasItems ? ['Entregues', 'Disponíveis'] : ['Sem registros'],
                datasets: [{
                    data: hasItems ? [{{ $deliveredItems }}, {{ $availableItems }}] : [1],
                    backgroundColor: hasItems ? ['#10b981', '#e5e7eb'] : ['#e5e7eb'],
                    borderWidth: 0,
                    circumference: 180,
                    rotation: 270
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: { display: false },
                    tooltip: { enabled: hasItems }
                }
            }
        });
    }
});
</script>
@endpush
</x-app-layout>
