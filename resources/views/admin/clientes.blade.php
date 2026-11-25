@extends('layouts.admin')
@section('title', 'Clientes')
@section('content')
<form class="toolbar" method="GET"><input name="buscar" placeholder="Nombre o correo" value="{{ $buscar }}"><button>Buscar</button></form><div class="tablewrap"><table><thead><tr><th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Pedidos</th><th>Estado</th></tr></thead><tbody>@forelse($clientes as $c)<tr><td>{{ $c->name }}</td><td>{{ $c->email }}</td><td>{{ $c->telefono }}</td><td>{{ $c->pedidos_count }}</td><td>{{ $c->estado ? 'Activo' : 'Inactivo' }}</td></tr>@empty<tr><td colspan="5">No hay clientes.</td></tr>@endforelse</tbody></table></div>@include('partials.admin-pagination',['items'=>$clientes])
@endsection
