@extends('layouts.app')
@section('title','Mi carrito')
@section('content')
<p class="kicker">Paso 1 de 3 · Carrito</p><h1>Mi carrito de compras</h1><p class="muted">Revisa los productos de tu pedido antes de continuar.</p>
@php
$noDisponible = $articulos->contains(fn ($a) => !$a->estado || !$a->categoria_activa || ($a->stock_actual ?? 0) < $a->cantidad);
@endphp
@if($noDisponible)<div class="notice error">Algunos productos no tienen stock suficiente o ya no están disponibles. Ajusta las cantidades o retíralos.</div>@endif
<div class="cart-layout">
    <div class="panel">
        @forelse($articulos as $articulo)
            <article class="cart-item">
                <div class="product-picture">@if($articulo->imagen)<img src="{{ asset('storage/'.$articulo->imagen) }}" alt="{{ $articulo->nombre }}" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'"><span class="fallback" style="display:none"><img class="mimishi-fallback-img" src="{{ asset('images/ilustraciones/producto.webp') }}" alt="Imagen de referencia no disponible" loading="lazy"></span>@else<span class="fallback"><img class="mimishi-fallback-img" src="{{ asset('images/ilustraciones/producto.webp') }}" alt="Imagen de referencia no disponible" loading="lazy"></span>@endif</div>
                <div><h3>{{ $articulo->nombre }}</h3><p class="muted">S/ {{ number_format($articulo->precio,2) }} por unidad</p>
                    @if($articulo->estado && $articulo->categoria_activa && $articulo->stock_actual > 0)
                        <form class="actions" method="POST" action="{{ route('carrito.actualizar',$articulo->detalle_id) }}">@csrf @method('PATCH')<input type="number" name="cantidad" aria-label="Cantidad de {{ $articulo->nombre }}" min="1" max="{{ min(100,$articulo->stock_actual) }}" value="{{ $articulo->cantidad }}" required><button class="btn outline" type="submit">Actualizar</button></form>
                    @else<p class="stock no">No disponible · {{ $articulo->cantidad }} en carrito</p>@endif
                </div>
                <div><p><strong>S/ {{ number_format($articulo->precio*$articulo->cantidad,2) }}</strong></p><form method="POST" action="{{ route('carrito.quitar',$articulo->detalle_id) }}">@csrf<button class="btn outline" type="submit">Quitar</button></form></div>
            </article>
        @empty
            <img class="mimishi-empty-art" src="{{ asset('images/ilustraciones/carrito-vacio.webp') }}" alt="Ilustración de gato en caja" ><h2>Tu carrito está vacío</h2><p>Explora nuestro catálogo y elige lo que necesita tu gato.</p>
        @endforelse
        <a href="{{ route('productos.index') }}" class="btn outline" style="margin-top:20px">← Seguir comprando</a>
    </div>
    <aside class="panel summary"><h2>Resumen</h2><p>{{ $articulos->sum('cantidad') }} unidades</p><hr><p class="muted">Subtotal de productos</p><p class="price">S/ {{ number_format($subtotal,2) }}</p><p class="muted">El costo de entrega se confirmará en el siguiente paso.</p>@if($articulos->isNotEmpty() && !$noDisponible)<a class="btn" href="{{ route('compra.checkout') }}">Continuar compra →</a>@else<button class="btn" disabled>Continuar compra</button>@endif</aside>
</div>
@endsection
