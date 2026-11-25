@extends('layouts.app')
@section('title',$producto->nombre)
@section('content')
<p class="muted"><a href="{{ route('productos.index') }}">Catálogo</a> / <a href="{{ route('productos.index',['categoria'=>$producto->categoria_id]) }}">{{ $producto->categoria_nombre }}</a></p>
<div class="panel detail-layout">
    <div class="product-picture">@if($producto->imagen)<img src="{{ asset('storage/'.$producto->imagen) }}" alt="{{ $producto->nombre }}" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'"><span class="fallback" style="display:none">🐾</span>@else<span class="fallback">🐾</span>@endif</div>
    <div><p class="kicker">{{ $producto->categoria_nombre }}</p><h1>{{ $producto->nombre }}</h1><p class="muted">SKU: {{ $producto->sku }}</p><p>{{ $producto->descripcion ?: 'Producto para el cuidado de tu michi.' }}</p>@if($producto->marca)<p><strong>Marca:</strong> {{ $producto->marca }}</p>@endif @if($producto->presentacion)<p><strong>Presentación:</strong> {{ $producto->presentacion }}</p>@endif
        @if($producto->precio < $producto->precio_normal)<p class="muted"><del>S/ {{ number_format($producto->precio_normal,2) }}</del> · Oferta vigente</p>@endif<p class="price">S/ {{ number_format($producto->precio,2) }}</p><p class="stock {{ $producto->stock_actual > 0 ? '' : 'no' }}">{{ $producto->stock_actual > 0 ? $producto->stock_actual.' disponibles' : 'Agotado' }}</p>
        @if($producto->stock_actual > 0)
            @auth
                @if(auth()->user()->hasRole('Cliente'))
                <form method="POST" action="{{ route('carrito.agregar') }}">@csrf<input type="hidden" name="producto_id" value="{{ $producto->id }}"><label for="cantidad">Cantidad</label><div class="actions"><input id="cantidad" name="cantidad" type="number" min="1" max="{{ min(100,$producto->stock_actual) }}" value="1" required><button class="btn" type="submit">🛒 Agregar al carrito</button></div></form>
                @else<p class="muted">Inicia sesión como cliente para comprar.</p>@endif
            @else<a class="btn" href="{{ route('login.form') }}">Ingresar para comprar</a>@endauth
        @else<button class="btn" disabled>Sin stock</button>@endif
        <p style="margin-top:20px"><a class="btn outline" href="{{ route('productos.index') }}">Volver al catálogo</a></p>
    </div>
</div>
@endsection
