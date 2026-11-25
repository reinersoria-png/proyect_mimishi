@extends('layouts.admin')
@section('title', 'Pedidos')
@section('content')
<form class="toolbar" method="GET"><input name="buscar" placeholder="Número de pedido" value="{{ $buscar }}"><button>Buscar</button></form><div class="tablewrap"><table><thead><tr><th>Pedido</th><th>Cliente</th><th>Fecha</th><th>Total</th><th>Estado</th><th></th></tr></thead><tbody>@forelse($pedidos as $p)<tr><td>{{ $p->numero_pedido }}</td><td>{{ $p->user?->name }}</td><td>{{ $p->created_at->format('d/m/Y H:i') }}</td><td>S/ {{ number_format($p->total,2) }}</td><td><span class="pill">{{ ucfirst(str_replace('_',' ',$p->estado)) }}</span></td><td><a class="btn secondary" href="{{ route('admin.pedidos.show',$p) }}">Ver detalle</a></td></tr>@empty<tr><td colspan="6">Todavía no hay pedidos.</td></tr>@endforelse</tbody></table></div>@include('partials.admin-pagination',['items'=>$pedidos])
@endsection
