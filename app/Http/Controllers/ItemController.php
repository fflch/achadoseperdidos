<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Item\DeliverItemRequest;
use App\Http\Requests\Item\StoreItemRequest;
use App\Http\Requests\Item\UpdateItemRequest;
use App\Http\Resources\ApiResponse;
use App\Models\Item;
use App\Services\ImageService;
use App\Services\ItemService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function __construct(
        private readonly ItemService $itemService,
        private readonly ImageService $imageService,
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        $termoBusca = $request->input('search');
        $status = $request->input('status');

        $items = $this->itemService->listarItens(
            termoBusca: is_string($termoBusca) ? $termoBusca : null,
            status: is_string($status) ? $status : null,
        );

        if ($request->wantsJson()) {
            return ApiResponse::success($items);
        }

        return view('items.index', [
            'items' => $items,
            'statusFilter' => is_string($status) ? $status : 'todos',
            'searchTerm' => is_string($termoBusca) ? $termoBusca : '',
        ]);
    }

    public function store(StoreItemRequest $request): RedirectResponse|JsonResponse
    {
        $dadosValidados = $request->validated();
        $dadosValidados['image_path'] = $this->imageService->processarBase64($request->input('image'));

        $item = $this->itemService->criar($dadosValidados);

        if ($request->wantsJson()) {
            return ApiResponse::created($item, 'Item registrado com sucesso!');
        }

        return redirect()->route('items.index')->with('success', 'Item registrado com sucesso!');
    }

    public function update(UpdateItemRequest $request, Item $item): RedirectResponse|JsonResponse
    {
        $this->authorize('update', $item);

        $dadosValidados = $request->validated();

        if ($request->filled('image')) {
            $novoImagePath = $this->imageService->processarBase64($request->input('image'));

            if ($novoImagePath !== null) {
                $this->imageService->removerImagem($item->image_path);
                $dadosValidados['image_path'] = $novoImagePath;
            }
        }

        $item = $this->itemService->atualizar($item, $dadosValidados);

        if ($request->wantsJson()) {
            return ApiResponse::success($item, 'Item atualizado!');
        }

        return redirect()->route('items.index')->with('success', 'Item atualizado!');
    }

    public function deliver(DeliverItemRequest $request, Item $item): RedirectResponse|JsonResponse
    {
        $this->authorize('deliver', $item);

        $dadosValidados = $request->validated();
        $item = $this->itemService->entregar(
            $item,
            $dadosValidados['delivered_to'],
            $dadosValidados['receiver_doc']
        );

        if ($request->wantsJson()) {
            return ApiResponse::success($item, 'Entrega registrada!');
        }

        session()->flash('printReceipt', [
            'id' => $item->uuid,
            'name' => $item->name,
            'found_at' => $item->found_at,
            'receiver_name' => $dadosValidados['delivered_to'],
            'receiver_doc' => $dadosValidados['receiver_doc'],
            'delivered_at' => $item->delivered_at?->toIso8601String(),
        ]);

        return redirect()->back()->with('success', 'Entrega registrada!');
    }

    public function destroy(Request $request, Item $item): RedirectResponse|JsonResponse
    {
        $this->authorize('delete', $item);

        $this->itemService->remover($item);

        if ($request->wantsJson()) {
            return ApiResponse::success(null, 'Item removido!');
        }

        return redirect()->route('items.index')->with('success', 'Item removido!');
    }
}
