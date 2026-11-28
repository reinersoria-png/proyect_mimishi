@extends('layouts.admin')
@section('title','Movimientos de inventario')
@section('content')
<p class="muted">Historial de entradas, salidas y ajustes. Fechas en hora peruana.</p>
<form method="GET" class="toolbar" style="flex-wrap:wrap"><input name="buscar" placeholder="Producto o SKU" value="{{ request('buscar') }}"><select name="tipo" aria-label="Todos los movimientos"><option value="">Todos los movimientos</option>@foreach(['entrada'=>'Entrada','salida'=>'Salida','ajuste'=>'Ajuste'] as $valor=>$texto)<option value="{{ $valor }}" @selected(request('tipo')===$valor)>{{ $texto }}</option>@endforeach</select><label>Desde <input type="date" name="desde" value="{{ request('desde') }}"></label><label>Hasta <input type="date" name="hasta" value="{{ request('hasta') }}"></label><button>Filtrar</button><a href="{{ route('admin.inventario.index') }}">Limpiar</a></form>
<div class="tablewrap"><table><thead><tr><th>Fecha</th><th>Producto</th><th>Movimiento</th><th>Cantidad</th><th>Antes</th><th>Después</th><th>Usuario / motivo</th></tr></thead><tbody>
@forelse($movimientos as $m)<tr><td>{{ \Illuminate\Support\Carbon::parse($m->created_at,'UTC')->setTimezone('America/Lima')->format('d/m/Y H:i') }}</td><td>{{ $m->producto }}<br><small>{{ $m->sku }}</small></td><td>{{ ucfirst($m->tipo_movimiento) }}</td><td>{{ $m->cantidad }}</td><td>{{ $m->stock_anterior }}</td><td>{{ $m->stock_posterior }}</td><td>{{ $m->usuario ?? 'Sistema' }}<br><small>{{ $m->motivo }} @if($m->referencia_id) · {{ $m->tipo_referencia }} #{{ $m->referencia_id }} @endif</small></td></tr>@empty<tr><td colspan="7">No hay movimientos con estos filtros.</td></tr>@endforelse
</tbody></table></div>@include('partials.admin-pagination',['items'=>$movimientos])
@endsection
