<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\StatisticsService;
use Illuminate\View\View;

class StatisticsController extends Controller
{
    public function __construct(
        private readonly StatisticsService $statisticsService,
    ) {}

    public function index(): View
    {
        $dados = $this->statisticsService->obterDadosEstatisticas();

        return view('statistics', [
            'kpis' => $dados['kpis'],
            'monthlyTrend' => $dados['tendencia_mensal'],
            'periodReports' => $dados['relatorios_periodo'],
        ]);
    }
}
