<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Item;
use App\Services\Concerns\AggregatesMonthlyItems;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class StatisticsService
{
    use AggregatesMonthlyItems;

    public function obterTendenciaMensal(int $meses = 12): Collection
    {
        return $this->agregarPorMes($meses);
    }

    public function obterRelatoriosPeriodo(int $meses = 6): array
    {
        return $this->agregarPorMes($meses)
            ->map(fn (array $linha) => [
                'periodo' => $linha['periodo'],
                'encontrados' => $linha['count'],
                'entregues' => $linha['delivered'],
                'pendentes' => $linha['pending'],
                'eficiencia' => $linha['count'] > 0
                    ? round(($linha['delivered'] / $linha['count']) * 100, 1)
                    : 0.0,
            ])
            ->all();
    }

    public function obterKpis(): array
    {
        $totalEncontrados = Item::count();
        $totalEntregues = Item::delivered()->count();
        $pendentes = Item::available()->count();
        $eficiencia = $totalEncontrados > 0
            ? round(($totalEntregues / $totalEncontrados) * 100, 1)
            : 0.0;

        $tendencia12Meses = $this->obterTendenciaMensal(12);
        $encontrados12Meses = (int) $tendencia12Meses->sum('count');
        $primeiroFoundAt = Item::whereNotNull('found_at')->min('found_at');

        if ($primeiroFoundAt !== null) {
            $inicioPrimeiroMes = Carbon::parse($primeiroFoundAt)->startOfMonth();
            $mesesDesdeInicio = $inicioPrimeiroMes->isFuture()
                ? 1
                : (int) $inicioPrimeiroMes->diffInMonths(now()->startOfMonth()) + 1;
            $divisorMeses = max(1, min(12, $mesesDesdeInicio));
        } else {
            $divisorMeses = 1;
        }

        $mediaMensal = round($encontrados12Meses / $divisorMeses, 1);

        return [
            'total_encontrados' => $totalEncontrados,
            'total_entregues' => $totalEntregues,
            'pendentes' => $pendentes,
            'eficiencia' => $eficiencia,
            'media_mensal' => $mediaMensal,
        ];
    }

    public function obterDadosEstatisticas(): array
    {
        return [
            'kpis' => $this->obterKpis(),
            'tendencia_mensal' => $this->obterTendenciaMensal(),
            'relatorios_periodo' => $this->obterRelatoriosPeriodo(),
        ];
    }
}
