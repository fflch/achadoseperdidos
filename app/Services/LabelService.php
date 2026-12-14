<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Item;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Collection;

class LabelService
{
    public function gerarEtiquetasA5(Collection $items)
    {
        $etiquetasFormatadas = $items->map(function (Item $item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'found_at' => $item->found_at,
                'status' => $item->status->value,
                'linhas' => [
                    strtoupper($item->name),
                    'REGISTRO: #'.$item->id,
                    'DATA: '.($item->found_at?->format('d/m/Y') ?? '-'),
                    'STATUS: '.mb_strtoupper($item->status->label()),
                    '',
                ],
            ];
        });

        $chunks = $etiquetasFormatadas->chunk(25);

        return Pdf::loadView('pdf.item_label_a5', compact('chunks'))
            ->setPaper('a5', 'landscape');
    }
}
