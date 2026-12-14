<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService,
    ) {}

    public function index(): View
    {
        $dados = $this->dashboardService->obterDadosDashboard();
        $total = $dados['total_items'];

        return view('dashboard', [
            'totalItems' => $total,
            'availableItems' => $dados['items_disponiveis'],
            'deliveredItems' => $dados['items_entregues'],
            'foundToday' => $dados['encontrados_hoje'],
            'deliveredToday' => $dados['entregues_hoje'],
            'oldAvailableItems' => $dados['itens_antigos'],
            'recentActivity' => $dados['atividade_recente'],
            'recentItems' => $dados['itens_recentes'],
            'monthlyStats' => $dados['estatisticas_mensais'],
            'availablePct' => $total > 0 ? round(($dados['items_disponiveis'] / $total) * 100, 1) : 0.0,
            'deliveredPct' => $total > 0 ? round(($dados['items_entregues'] / $total) * 100, 1) : 0.0,
            'foundTodayPct' => $total > 0 ? round(($dados['encontrados_hoje'] / $total) * 100, 1) : 0.0,
            'deliveryRate' => $total > 0 ? round(($dados['items_entregues'] / $total) * 100, 1) : 0.0,
        ]);
    }
}
