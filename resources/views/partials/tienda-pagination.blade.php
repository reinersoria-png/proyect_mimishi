@if($paginador->hasPages())
<nav class="pagination" aria-label="Páginas de resultados">
    @if(!$paginador->onFirstPage())<a class="btn outline" href="{{ $paginador->previousPageUrl() }}">Anterior</a>@endif
    <span>Página {{ $paginador->currentPage() }} de {{ $paginador->lastPage() }}</span>
    @if($paginador->hasMorePages())<a class="btn outline" href="{{ $paginador->nextPageUrl() }}">Siguiente</a>@endif
</nav>
@endif
