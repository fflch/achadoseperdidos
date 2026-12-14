<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Item;
use League\Csv\Writer;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ItemExportService
{
    private const COLUNAS = [
        'ID',
        'Nome',
        'Descricao',
        'Status',
        'Achado em',
        'Entregue a',
        'Doc Receptor',
        'Entregue em',
    ];

    public function gerarCsv(): StreamedResponse
    {
        $items = Item::query()->orderBy('id')->lazy();
        $nomeArquivo = 'achados_e_perdidos_'.now()->format('Y-m-d').'.csv';

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$nomeArquivo}",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($items): void {
            $stream = fopen('php://output', 'w');
            $writer = Writer::createFromStream($stream)
                ->setDelimiter(',')
                ->setEnclosure('"')
                ->setEscape('');

            $writer->insertOne(self::COLUNAS);

            foreach ($items as $item) {
                $writer->insertOne([
                    $item->uuid,
                    $this->protegerCelulaCsv($item->name),
                    $this->protegerCelulaCsv($item->description),
                    $item->status->value,
                    $item->found_at,
                    $this->protegerCelulaCsv($item->delivered_to),
                    '***',
                    $item->delivered_at,
                ]);
            }
        };

        return response()->stream($callback, 200, $headers);
    }

    private function protegerCelulaCsv(?string $valor): string
    {
        $valor = (string) $valor;

        return preg_match('/^[=+\-@\t\r]/', $valor) === 1 ? "'".$valor : $valor;
    }
}
