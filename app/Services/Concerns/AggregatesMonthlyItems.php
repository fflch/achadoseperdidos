<?php

declare(strict_types=1);

namespace App\Services\Concerns;

use App\Enums\ItemStatus;
use App\Models\Item;
use Illuminate\Support\Collection;

trait AggregatesMonthlyItems
{
    private const MESES_PT = [
        1 => 'Jan',
        2 => 'Fev',
        3 => 'Mar',
        4 => 'Abr',
        5 => 'Mai',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Ago',
        9 => 'Set',
        10 => 'Out',
        11 => 'Nov',
        12 => 'Dez',
    ];

    /**
     * Agrega itens encontrados e entregues por mês nos últimos N meses,
     * preenchendo com zero os meses sem registros.
     *
     * @return Collection<int, array{year: int, month: int, label: string, periodo: string, count: int, delivered: int, pending: int}>
     */
    protected function agregarPorMes(int $meses): Collection
    {
        $meses = max(1, $meses);
        $inicioMesAtual = now()->startOfMonth();
        $inicioJanela = $inicioMesAtual->copy()->subMonths($meses - 1);
        $fimJanela = now()->endOfMonth();

        $grupos = Item::query()
            ->whereNotNull('found_at')
            ->whereDate('found_at', '>=', $inicioJanela->toDateString())
            ->whereDate('found_at', '<=', $fimJanela->toDateString())
            ->get(['found_at', 'status'])
            ->groupBy(fn (Item $item) => $item->found_at->format('Y-m'));

        $resultado = collect();

        for ($i = $meses - 1; $i >= 0; $i--) {
            $mes = $inicioMesAtual->copy()->subMonths($i);
            $chave = $mes->format('Y-m');
            $grupo = $grupos->get($chave, collect());

            $encontrados = $grupo->count();
            $entregues = $grupo->where('status', ItemStatus::Delivered)->count();
            $abrevMes = self::MESES_PT[(int) $mes->month];

            $resultado->push([
                'year' => (int) $mes->year,
                'month' => (int) $mes->month,
                'label' => $abrevMes.'/'.$mes->format('y'),
                'periodo' => $abrevMes.'/'.$mes->format('Y'),
                'count' => $encontrados,
                'delivered' => $entregues,
                'pending' => $encontrados - $entregues,
            ]);
        }

        return $resultado;
    }
}
