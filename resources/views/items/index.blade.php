<x-app-layout>

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
@endpush

    <div class="items-page">
        <div class="d-flex justify-content-between align-items-center">
            <h4 class="items-title">Itens Achados e Perdidos</h4>
            @can('create', App\Models\Item::class)
            <button onclick="resetItemModal(); openModal('itemModal')" class="btn-add-item">
                <i class="fas fa-plus"></i> Novo Item
            </button>
            @endcan
        </div>

        @if ($errors->any())
            <div class="alert alert-danger mt-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Search bar --}}
        <div class="items-search-wrap">
            <div class="search-input-wrap">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" value="{{ old('search', $searchTerm) }}" placeholder="Buscar item...">
            </div>
            <button class="btn-search" onclick="triggerSearch()">
                <i class="fas fa-search"></i> Buscar
            </button>
        </div>

        {{-- Filter pills --}}
        <div class="items-filters">
            <a href="{{ route('items.index', $searchTerm !== '' ? ['search' => $searchTerm] : []) }}"
               class="filter-pill {{ $statusFilter === 'todos' ? 'active' : '' }}">Todos</a>
            <a href="{{ route('items.index', ['status' => 'disponivel', 'search' => $searchTerm]) }}"
               class="filter-pill {{ $statusFilter === 'disponivel' ? 'active' : '' }}">Disponíveis</a>
            <a href="{{ route('items.index', ['status' => 'entregue', 'search' => $searchTerm]) }}"
               class="filter-pill {{ $statusFilter === 'entregue' ? 'active' : '' }}">Entregues</a>
        </div>

    <div class="row items-grid-app">
        @foreach($items as $item)
            <div class="col-lg-3 col-md-4 col-6 mb-3">
                <div class="card h-100 shadow-sm">
                    @if($item->image_path)
                        <img src="{{ asset('storage/' . $item->image_path) }}" class="card-img-top" style="height:180px; object-fit:contain; background:#f8f9fa;">
                    @else
                        <div class="card-img-top d-flex align-items-center justify-content-center text-muted" style="height:180px; background:#f8f9fa;">
                            <i class="fas fa-image fa-2x"></i>
                        </div>
                    @endif
                    <div class="card-body">
                        <span class="badge {{ $item->status->badgeClass() }} mb-2">
                            {{ $item->status->label() }}
                        </span>
                        <h6 class="card-title font-weight-bold">{{ $item->name }}</h6>
                        <p class="card-text text-muted small" style="height:3em; overflow:hidden;">{{ $item->description }}</p>
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                        <small class="text-muted">{{ $item->found_at?->format('d/m/Y') }}</small>
                        <div>
                            @if($item->status->isAvailable())
                                @can('deliver', $item)
                                    <button type="button" data-action="deliver" data-uuid="{{ $item->uuid }}" data-name="{{ $item->name }}" class="btn btn-primary btn-sm" title="Entregar">
                                        <i class="fas fa-check"></i>
                                    </button>
                                @endcan
                                @can('update', $item)
                                    <button type="button" data-action="edit" data-item='@json($item)' class="btn btn-outline-secondary btn-sm" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                @endcan
                            @else
                                <button type="button" data-action="print"
                                        data-id="{{ $item->id }}"
                                        data-name="{{ $item->name }}"
                                        data-found="{{ $item->found_at?->toDateString() }}"
                                        data-receiver="{{ $item->delivered_to }}"
                                        data-doc="{{ $item->receiver_doc }}"
                                        data-delivered-at="{{ $item->delivered_at?->toIso8601String() }}"
                                        class="btn btn-outline-secondary btn-sm" title="Imprimir Recibo">
                                    <i class="fas fa-print"></i>
                                </button>
                            @endif
                            @can('delete', $item)
                                <form action="{{ route('items.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Excluir item?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Excluir">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-3 items-pagination">
        {{ $items->links() }}
    </div>

    @include('items.modals')
    @include('items.receipt')

    @push('scripts')
    <script>
        document.addEventListener('click', function (event) {
            const button = event.target.closest('[data-action]');
            if (!button) return;

            const action = button.dataset.action;

            if (action === 'deliver') {
                openDeliveryModal(button.dataset.uuid, button.dataset.name);
            }

            if (action === 'edit') {
                prepEditModal(JSON.parse(button.dataset.item));
            }

            if (action === 'print') {
                printDeliveryReceipt(
                    button.dataset.id,
                    button.dataset.name,
                    button.dataset.found,
                    button.dataset.receiver,
                    button.dataset.doc,
                    button.dataset.deliveredAt
                );
            }
        });

        let searchTimeout;
        const searchInput = document.getElementById('searchInput');

        function triggerSearch() {
            const url = new URL(window.location.href);
            const val = searchInput.value;
            if (val) url.searchParams.set('search', val);
            else url.searchParams.delete('search');
            window.location.href = url.toString();
        }

        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') triggerSearch();
        });

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                const searchTerm = this.value;
                const url = new URL(window.location.href);
                if (searchTerm) url.searchParams.set('search', searchTerm);
                else url.searchParams.delete('search');
                window.history.pushState({}, '', url);
                fetch(url.pathname + url.search, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(response => response.text())
                    .then(html => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        const newGrid = doc.querySelector('.items-grid-app');
                        const newPagination = doc.querySelector('.items-pagination');
                        if (newGrid) document.querySelector('.items-grid-app').innerHTML = newGrid.innerHTML;
                        if (newPagination) document.querySelector('.items-pagination').innerHTML = newPagination.innerHTML;
                    });
            }, 300);
        });
    </script>
    @endpush
</x-app-layout>
