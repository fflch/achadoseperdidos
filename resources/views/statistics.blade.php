<x-app-layout>

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
@endpush

<div class="py-3" style="font-family: 'Inter', sans-serif;">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="font-weight-bold mb-1 text-dark">Estatísticas</h4>
            <p class="text-muted small mb-0">Indicadores de desempenho e tendência dos últimos 12 meses</p>
        </div>
        <div class="mt-2 mt-sm-0">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm mr-2">
                <i class="fas fa-chart-pie mr-1"></i> Dashboard
            </a>
            <a href="{{ route('items.export') }}" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-file-csv mr-1"></i> Exportar CSV
            </a>
        </div>
    </div>

    {{-- KPI Cards (5 equal columns on xl, responsive wrap on smaller viewports) --}}
    <div class="row mb-4">
        @foreach ([
            ['label' => 'Total achados', 'value' => $kpis['total_encontrados'], 'icon' => 'fas fa-search', 'color' => 'primary'],
            ['label' => 'Entregues', 'value' => $kpis['total_entregues'], 'icon' => 'fas fa-check-circle', 'color' => 'success'],
            ['label' => 'Pendentes', 'value' => $kpis['pendentes'], 'icon' => 'fas fa-hourglass-half', 'color' => 'warning'],
            ['label' => 'Eficiência', 'value' => $kpis['eficiencia'].'%', 'icon' => 'fas fa-chart-line', 'color' => 'info'],
            ['label' => 'Média mensal', 'value' => $kpis['media_mensal'], 'icon' => 'fas fa-calendar-alt', 'color' => 'secondary'],
        ] as $kpi)
            <div class="col-xl col-md-4 col-sm-6 mb-3">
                <div class="panel-card h-100">
                    <div class="panel-card-body d-flex align-items-center">
                        <div class="stat-icon-box stat-icon-{{ $kpi['color'] }} mr-3">
                            <i class="{{ $kpi['icon'] }}"></i>
                        </div>
                        <div>
                            <div class="text-muted small">{{ $kpi['label'] }}</div>
                            <div class="h4 mb-0 font-weight-bold text-dark">{{ $kpi['value'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Monthly Trend Chart --}}
    <div class="panel-card mb-4">
        <div class="panel-card-header">
            <h5 class="panel-card-title">
                <i class="fas fa-chart-area text-primary mr-2"></i>Tendência Mensal (Últimos 12 Meses)
            </h5>
        </div>
        <div class="panel-card-body">
            <div class="chart-box" style="height: 360px;">
                <canvas id="trendChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Period Report Table --}}
    <div class="panel-card">
        <div class="panel-card-header">
            <h5 class="panel-card-title">
                <i class="fas fa-table text-secondary mr-2"></i>Relatório por Período (Últimos 6 Meses)
            </h5>
        </div>
        <div class="panel-card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Período</th>
                            <th>Achados</th>
                            <th>Entregues</th>
                            <th>Pendentes</th>
                            <th>Eficiência</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($periodReports as $report)
                            <tr>
                                <td class="font-weight-bold">{{ $report['periodo'] }}</td>
                                <td>{{ $report['encontrados'] }}</td>
                                <td class="text-primary font-weight-bold">{{ $report['entregues'] }}</td>
                                <td class="text-muted">{{ $report['pendentes'] }}</td>
                                <td>
                                    @if($report['encontrados'] === 0)
                                        <span class="badge badge-secondary">Sem registros</span>
                                    @else
                                        <span class="badge {{ $report['eficiencia'] >= 70 ? 'badge-success' : ($report['eficiencia'] >= 40 ? 'badge-warning' : 'badge-danger') }}">
                                            {{ $report['eficiencia'] }}%
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('trendChart');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');
    const trendData = @json($monthlyTrend);

    const labels = trendData.map(d => d.label);
    const foundData = trendData.map(d => d.count);
    const deliveredData = trendData.map(d => d.delivered);

    const gradientFound = ctx.createLinearGradient(0, 0, 0, 360);
    gradientFound.addColorStop(0, 'rgba(79, 70, 229, 0.35)');
    gradientFound.addColorStop(1, 'rgba(79, 70, 229, 0.02)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Itens Encontrados',
                    data: foundData,
                    borderColor: '#4f46e5',
                    backgroundColor: gradientFound,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#4f46e5'
                },
                {
                    label: 'Itens Entregues',
                    data: deliveredData,
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.08)',
                    fill: false,
                    tension: 0.35,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#10b981'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false
            },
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
});
</script>
@endpush
</x-app-layout>