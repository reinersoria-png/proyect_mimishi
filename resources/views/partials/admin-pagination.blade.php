@if($items->hasPages())
    <nav class="pagination" aria-label="Paginación">
        @if($items->previousPageUrl())
            <a class="btn secondary" href="{{ $items->previousPageUrl() }}">Anterior</a>
        @endif
        <span>Página {{ $items->currentPage() }} de {{ $items->lastPage() }}</span>
        @if($items->nextPageUrl())
            <a class="btn secondary" href="{{ $items->nextPageUrl() }}">Siguiente</a>
        @endif
    </nav>
@endif
