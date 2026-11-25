@extends('layouts.app')
@section('title','Mis pedidos')
@section('content')
<p class="kicker">Mi cuenta</p><h1>Mis pedidos</h1><p class="muted">Consulta las compras registradas con tu cuenta.</p>
<div class="panel">@forelse($pedidos as $pedido)<article class="order-row"><div><h3>{{ $pedido->numero_pedido }}</h3><p class="muted">{{ $pedido->created_at }}</p><span class="status">{{ ucfirst(str_replace('_',' ',$pedido->estado)) }}</span></div><div><p><strong>S/ {{ number_format($pedido->total,2) }}</strong></p><a href="{{ route('pedidos.ver',$pedido->id) }}" class="btn outline">Ver pedido</a> @if($pedido->fecha_pago && !$pedido->fecha_cancelacion)<a href="{{ route('pedidos.seguimiento',$pedido->id) }}" class="btn">Seguir pedido</a>@endif</div></article>@empty<h2>Todavía no tienes pedidos</h2><p>Cuando registres una compra, la encontrarás aquí.</p><a href="{{ route('productos.index') }}" class="btn">Ir al catálogo</a>@endforelse</div>
@include('partials.tienda-pagination',['paginador'=>$pedidos])
@endsection
