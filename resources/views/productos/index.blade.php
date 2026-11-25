@extends('layouts.app')
@section('title','Catálogo de productos')
@section('content')
<p class="kicker">MIMISHI · Pet shop</p><h1>Todo para tu michi</h1><p class="muted">Encuentra alimento, arena, juguetes y más.</p>
<div class="catalog-layout">
    <aside class="panel filters">
        <h2>Filtrar productos</h2>
        <form method="GET" action="{{ route('productos.index') }}">
            <label for="buscar">Buscar</label><input id="buscar" name="buscar" placeholder="Ej. arena" value="{{ $filtros['buscar'] ?? '' }}" maxlength="100">
            <label for="categoria">Categoría</label><select id="categoria" name="categoria"><option value="">Todas</option>@foreach($categorias as $categoria)<option value="{{ $categoria->id }}" @selected(($filtros['categoria'] ?? '') == $categoria->id)>{{ $categoria->nombre }}</option>@endforeach</select>
            <label>Precio (S/)</label><div class="price-range"><input aria-label="Precio mínimo" name="minimo" type="number" min="0" step="0.01" placeholder="Mín." value="{{ $filtros['minimo'] ?? '' }}"><input aria-label="Precio máximo" name="maximo" type="number" min="0" step="0.01" placeholder="Máx." value="{{ $filtros['maximo'] ?? '' }}"></div>
            <label for="orden">Ordenar por</label><select name="orden" id="orden">@foreach(['nombre'=>'Nombre','menor'=>'Menor precio','mayor'=>'Mayor precio','nuevos'=>'Más recientes'] as $valor=>$texto)<option value="{{ $valor }}" @selected(($filtros['orden'] ?? 'nombre') === $valor)>{{ $texto }}</option>@endforeach</select>
            <label class="filter-check"><input type="checkbox" name="disponibles" value="1" @checked(!empty($filtros['disponibles']))> Solo con stock</label>
            <button class="btn" type="submit">Aplicar filtros</button><a class="btn outline" href="{{ route('productos.index') }}">Limpiar filtros</a>
        </form>
    </aside>
    <section><p class="muted">{{ $productos->total() }} productos encontrados</p>
        <div class="product-grid">
            @forelse($productos as $producto)
                <article class="product-card">
                    <a class="product-picture" href="{{ route('productos.show',$producto->id) }}">
                        @if($producto->imagen)<img src="{{ asset('storage/'.$producto->imagen) }}" alt="{{ $producto->nombre }}" loading="lazy" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'"><span class="fallback" style="display:none">🐾</span>@else<span class="fallback">🐾</span>@endif
                    </a>
                    <div class="product-body"><span class="kicker">{{ $producto->categoria_nombre }}</span><h3>{{ $producto->nombre }}</h3><span class="muted">{{ $producto->presentacion }}</span>@if($producto->precio < $producto->precio_normal)<small class="muted"><del>S/ {{ number_format($producto->precio_normal,2) }}</del> · Oferta</small>@endif<span class="price">S/ {{ number_format($producto->precio,2) }}</span><span class="stock {{ $producto->stock_actual > 0 ? '' : 'no' }}">{{ $producto->stock_actual > 0 ? 'Disponible' : 'Agotado' }}</span><a class="btn" href="{{ route('productos.show',$producto->id) }}">Ver producto</a></div>
                </article>
            @empty
                <div class="panel"><h2>No encontramos productos</h2><p>Prueba con otra búsqueda o limpia los filtros.</p><a class="btn" href="{{ route('productos.index') }}">Ver todo</a></div>
            @endforelse
        </div>
        @include('partials.tienda-pagination',['paginador'=>$productos])
    </section>
</div>
@endsection
