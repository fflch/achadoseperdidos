<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Item;
use App\Services\Concerns\AggregatesMonthlyItems;
use Illuminate\Support\Collection;

class DashboardService
{
    use AggregatesMonthlyItems;

    public function obterEstatisticas(): array
    {
        $hoje = now()->toDateString();
        $limiteAntigos = now()->subDays(30)->toDateString();

        return [
            'total_items' => Item::count(),
            'items_disponiveis' => Item::available()->count(),
            'items_entregues' => Item::delivered()->count(),
            'encontrados_hoje' => Item::whereDate('found_at', $hoje)->count(),
            'entregues_hoje' => Item::delivered()->whereDate('delivered_at', $hoje)->count(),
            'itens_antigos' => Item::available()->whereDate('found_at', '<=', $limiteAntigos)->count(),
        ];
    }

    public function obterAtividadeRecente(int $limite = 10): Collection
    {
        return Item::latest()->take($limite)->get();
    }

    public function obterItensRecentesComImagem(int $limite = 8): Collection
    {
        return Item::whereNotNull('image_path')->latest()->take($limite)->get();
    }

    public function obterEstatisticasMensais(int $meses = 6): Collection
    {
        return $this->agregarPorMes($meses);
    }

    public function obterDadosDashboard(): array
    {
        return array_merge(
            $this->obterEstatisticas(),
            [
                'atividade_recente' => $this->obterAtividadeRecente(),
                'itens_recentes' => $this->obterItensRecentesComImagem(),
                'estatisticas_mensais' => $this->obterEstatisticasMensais(),
            ]
        );
    }
}
