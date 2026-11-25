@extends('layouts.admin')
@section('title','Delivery')
@section('content')
@php($estados=['pendiente'=>'Pendiente','en_preparacion'=>'En preparación','listo_despacho'=>'Listo para despacho','en_camino'=>'En camino','cliente_ausente'=>'Cliente ausente','reprogramado'=>'Reprogramado','entregado'=>'Entregado','cancelado'=>'Cancelado'])
<div class="actions"><a class="btn" href="{{ route('admin.delivery.horarios') }}">Gestionar horarios</a><a class="btn secondary" href="{{ route('admin.pedidos.index') }}">Todos los pedidos</a></div>
<form method="GET" class="toolbar"><select name="estado" aria-label="Estado"><option value="">Todos los estados</option>@foreach($estados as $clave=>$label)<option value="{{ $clave }}" @selected($estado===$clave)>{{ $label }}</option>@endforeach</select><button>Filtrar</button></form>
<div class="tablewrap"><table><thead><tr><th>Pedido</th><th>Destinatario</th><th>Zona / modalidad</th><th>Transporte</th><th>Estado</th><th>Fecha programada</th><th></th></tr></thead><tbody>
@forelse($envios as $e)<tr><td>{{ $e->numero_pedido }}<br><small>{{ $e->codigo_seguimiento }}</small></td><td>{{ $e->destinatario }}</td><td>{{ $e->zona }}<br>{{ $e->tipo_envio==='propio' ? 'Propio' : 'Externo' }}</td><td>{{ $e->transportista ?? 'Sin asignar' }}</td><td><span class="pill">{{ $estados[$e->estado] ?? $e->estado }}</span></td><td>{{ $e->fecha_programada ? \Illuminate\Support\Carbon::parse($e->fecha_programada)->setTimezone('America/Lima')->format('d/m/Y H:i') : 'Sin horario' }}</td><td><a class="btn secondary" href="{{ route('admin.pedidos.show',$e->pedido_id) }}">Gestionar</a></td></tr>@empty<tr><td colspan="7">No hay envíos en esta vista.</td></tr>@endforelse
</tbody></table></div>@include('partials.admin-pagination',['items'=>$envios])
@endsection
