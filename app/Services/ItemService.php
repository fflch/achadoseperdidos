<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ItemStatus;
use App\Models\Item;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class ItemService
{
    public function listarItens(?string $termoBusca = null, ?string $status = null, int $porPagina = 12): LengthAwarePaginator
    {
        $query = Item::query()->with('user');

        if ($termoBusca !== null && $termoBusca !== '') {
            $query->where(function ($q) use ($termoBusca) {
                $q->where('name', 'like', "%{$termoBusca}%")
                    ->orWhere('description', 'like', "%{$termoBusca}%");
            });
        }

        if ($status !== null && $status !== 'todos') {
            $statusFiltrado = ItemStatus::tryFrom($status);

            if ($statusFiltrado !== null) {
                $query->where('status', $statusFiltrado);
            }
        }

        return $query->latest()->paginate($porPagina)->withQueryString();
    }

    public function criar(array $dados): Item
    {
        return Item::create([
            'name' => $dados['name'],
            'description' => $dados['description'],
            'image_path' => $dados['image_path'] ?? null,
            'found_at' => $dados['found_at'] ?? now(),
            'user_id' => auth()->id(),
        ]);
    }

    public function atualizar(Item $item, array $dados): Item
    {
        $item->update([
            'name' => $dados['name'],
            'description' => $dados['description'],
            'image_path' => $dados['image_path'] ?? $item->image_path,
            'found_at' => $dados['found_at'] ?? $item->found_at,
            'atualizado_por' => auth()->id(),
        ]);

        return $item->fresh();
    }

    public function entregar(Item $item, string $destinatario, string $documento): Item
    {
        $item->update([
            'status' => ItemStatus::Delivered,
            'delivered_to' => $destinatario,
            'receiver_doc' => $documento,
            'delivered_at' => now(),
            'atualizado_por' => auth()->id(),
        ]);

        return $item->fresh();
    }

    public function remover(Item $item): void
    {
        if ($item->image_path) {
            Storage::disk('public')->delete($item->image_path);
        }

        $item->delete();
    }

    public function obterItensDisponiveis(): Collection
    {
        return Item::available()->latest()->get();
    }
}
