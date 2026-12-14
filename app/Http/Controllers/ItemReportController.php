<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Item;
use App\Services\ItemExportService;
use App\Services\ItemService;
use App\Services\LabelService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ItemReportController extends Controller
{
    public function __construct(
        private readonly ItemExportService $itemExportService,
        private readonly ItemService $itemService,
        private readonly LabelService $labelService,
    ) {}

    public function export(): StreamedResponse
    {
        return $this->itemExportService->gerarCsv();
    }

    public function printLabel(Item $item): Response
    {
        $pdf = $this->labelService->gerarEtiquetasA5(collect([$item]));

        return $pdf->stream("etiqueta_item_{$item->uuid}.pdf");
    }

    public function printAllLabels(): RedirectResponse|Response
    {
        $items = $this->itemService->obterItensDisponiveis();

        if ($items->isEmpty()) {
            return redirect()->back()->with('error', 'Nenhum item disponível para etiquetas.');
        }

        $pdf = $this->labelService->gerarEtiquetasA5($items);

        return $pdf->stream('todas_etiquetas_achados.pdf');
    }
}
