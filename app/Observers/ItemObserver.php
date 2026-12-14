<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Item;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ItemObserver
{
    private const CAMPOS_SENSITIVEIS = ['password', 'remember_token', 'receiver_doc', 'delivered_to'];

    /** @var \WeakMap<Item, array<string, mixed>> */
    private \WeakMap $valoresAnteriores;

    public function __construct()
    {
        $this->valoresAnteriores = new \WeakMap;
    }

    public function created(Item $item): void
    {
        Log::channel('auditoria')->info('Item criado', [
            'trace_id' => request()->header('X-Trace-ID', Str::uuid()->toString()),
            'user_id' => auth()->id(),
            'ip' => request()->ip(),
            'entidade' => 'Item',
            'entidade_id' => $item->id,
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    public function updating(Item $item): void
    {
        $this->valoresAnteriores[$item] = collect($item->getDirty())
            ->mapWithKeys(fn ($valor, $campo) => [$campo => $item->getOriginal($campo)])
            ->except(self::CAMPOS_SENSITIVEIS)
            ->toArray();
    }

    public function updated(Item $item): void
    {
        $anteriores = $this->valoresAnteriores[$item] ?? [];
        unset($this->valoresAnteriores[$item]);

        $mudancas = collect($item->getChanges())
            ->except(self::CAMPOS_SENSITIVEIS)
            ->filter(fn ($valor, $campo) => array_key_exists($campo, $anteriores))
            ->mapWithKeys(fn ($novoValor, $campo) => [
                $campo => [
                    'de' => $anteriores[$campo],
                    'para' => $novoValor,
                ],
            ])
            ->toArray();

        if ($mudancas === []) {
            return;
        }

        Log::channel('auditoria')->info('Item atualizado', [
            'trace_id' => request()->header('X-Trace-ID', Str::uuid()->toString()),
            'user_id' => auth()->id(),
            'ip' => request()->ip(),
            'entidade' => 'Item',
            'entidade_id' => $item->id,
            'mudancas' => $mudancas,
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    public function deleted(Item $item): void
    {
        Log::channel('auditoria')->info('Item excluído', [
            'trace_id' => request()->header('X-Trace-ID', Str::uuid()->toString()),
            'user_id' => auth()->id(),
            'ip' => request()->ip(),
            'entidade' => 'Item',
            'entidade_id' => $item->id,
            'snapshot' => collect($item->getAttributes())
                ->except(self::CAMPOS_SENSITIVEIS)
                ->toArray(),
            'timestamp' => now()->toIso8601String(),
        ]);
    }
}
