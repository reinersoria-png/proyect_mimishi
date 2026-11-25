@extends('layouts.app')
@section('title','Notificaciones')
@section('content')
<p class="kicker">Mi cuenta</p><h1>Notificaciones</h1><p class="muted">Conoce las novedades de tus pedidos.</p><form method="POST" action="{{ route('notificaciones.leer') }}" style="margin-bottom:20px">@csrf<button class="btn outline">Marcar todas como leídas</button></form><section class="panel">@forelse($notificaciones as $n)<article class="order-row"><div><h3>{{ $n->titulo }} @if(!$n->leida)<span class="status">Nueva</span>@endif</h3><p>{{ $n->mensaje }}</p><small class="muted">{{ \Illuminate\Support\Carbon::parse($n->created_at)->setTimezone('America/Lima')->format('d/m/Y H:i') }}</small></div>@if($n->tipo_referencia==='pedido' && $n->referencia_id)<a class="btn outline" href="{{ route('pedidos.ver',$n->referencia_id) }}">Ver pedido</a>@endif</article>@empty<p>No tienes notificaciones.</p>@endforelse</section>@include('partials.tienda-pagination',['paginador'=>$notificaciones])
@endsection
