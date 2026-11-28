@extends('layouts.admin')
@section('title', 'Productos y stock')

@section('content')
<style>
    .admin-card-container {
        background: #ffffff;
        border-radius: 5px;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
        padding: 18px 22px;
        border: 1px solid #dce1e7;
    }
    .admin-header-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
        padding-bottom: 14px;
        border-bottom: 1px solid #e5e9f0;
    }
    .search-group {
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 8px;
    }
    .search-input-clean {
        padding: 8px 13px;
        border: 1px solid #cbd5e1;
        border-radius: 4px;
        font-size: 13.5px;
        width: 260px;
        color: #1e293b;
        background: #f8fafc;
    }
    .search-input-clean:focus {
        outline: none;
        border-color: #2b87d3;
        background: #ffffff;
    }
    .btn-modern {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 8px 15px;
        border-radius: 4px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        white-space: nowrap;
        transition: background 0.18s;
    }
    .btn-blue {
        background: #2b87d3 !important;
        color: #ffffff !important;
    }
    .btn-blue:hover {
        background: #226eab !important;
    }
    .btn-slate {
        background: #384350 !important;
        color: #ffffff !important;
    }
    .btn-slate:hover {
        background: #2b333d !important;
    }
    .btn-ghost {
        background: #f1f5f9 !important;
        color: #334155 !important;
        border: 1px solid #cbd5e1 !important;
    }
    .btn-ghost:hover {
        background: #e2e8f0 !important;
    }
    .modern-table-wrap {
        overflow-x: auto;
        border: 1px solid #dce1e7;
        border-radius: 4px;
    }
    .modern-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
        font-size: 13.5px;
    }
    .modern-table thead th {
        background: #2f3843 !important;
        color: #ffffff !important;
        padding: 11px 16px;
        font-weight: 600;
        letter-spacing: 0.4px;
        font-size: 12px;
        text-transform: uppercase;
        border-bottom: 2px solid #2b87d3;
    }
    .modern-table td {
        padding: 11px 16px;
        border-bottom: 1px solid #e5e9f0;
        color: #334155;
        vertical-align: middle;
        background: #ffffff;
    }
    .modern-table tbody tr:hover td {
        background: #f8fafc;
    }
    .sku-code {
        font-family: monospace;
        background: #eef2f6;
        padding: 3px 8px;
        border-radius: 4px;
        color: #334155;
        font-weight: 700;
        font-size: 12.5px;
        border: 1px solid #dce1e7;
    }
    .stock-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 700;
    }
    .stock-ok {
        background: #dbeafe;
        color: #1d4ed8;
    }
    .stock-bad {
        background: #fee2e2;
        color: #b91c1c;
    }
    .status-dot {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-weight: 600;
        font-size: 12.5px;
    }
    .status-dot::before {
        content: '';
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }
    .status-active { color: #2b87d3; }
    .status-active::before { background: #2b87d3; }
    .status-inactive { color: #64748b; }
    .status-inactive::before { background: #94a3b8; }
</style>

<div class="admin-card-container">
    <div class="admin-header-bar">
        <a class="btn-modern btn-blue" href="{{ route('admin.productos.create') }}">
            + Nuevo producto
        </a>
    </div>

    <form class="toolbar" method="GET" action="{{ route('admin.productos.index') }}" style="padding:12px;flex-wrap:wrap">
        <input class="search-input-clean" name="buscar" value="{{ $buscar }}" placeholder="Buscar por nombre o SKU">
        <select name="categoria" aria-label="Categoría"><option value="">Todas las categorías</option>@foreach($categorias as $c)<option value="{{ $c->id }}" @selected((string)$c->id===request('categoria'))>{{ $c->nombre }}</option>@endforeach</select><select name="marca" aria-label="Marca"><option value="">Todas las marcas</option>@foreach($marcas as $m)<option value="{{ $m }}" @selected(request('marca')===$m)>{{ $m }}</option>@endforeach</select><select name="estado" aria-label="Estado"><option value="">Todos los estados</option><option value="1" @selected(request('estado')==='1')>Activos</option><option value="0" @selected(request('estado')==='0')>Inactivos</option></select><select name="stock" aria-label="Todo el stock"><option value="">Todo el stock</option>@foreach(['disponible'=>'Disponible','bajo'=>'Stock bajo','agotado'=>'Agotado'] as $valor=>$texto)<option value="{{ $valor }}" @selected(request('stock')===$valor)>{{ $texto }}</option>@endforeach</select><button>Filtrar</button><a href="{{ route('admin.productos.index') }}">Limpiar</a>
    </form>
    <div class="modern-table-wrap">
        <table class="modern-table">
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Producto</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Estado</th>
                    <th style="text-align: right;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($productos as $p)
                    @php
                        $stockActual = $p->inventario?->stock_actual ?? 0;
                        $stockMinimo = $p->inventario?->stock_minimo ?? 5;
                    @endphp
                    <tr>
    <td><span class="sku-code">{{ $p->sku }}</span></td>
    <td style="font-weight: 600; color: #1e293b;">{{ $p->nombre }}</td>
    <td>
        <strong>{{ $p->categoria?->nombre ?? 'Sin categoría' }}</strong>
        @if($p->subcategoria)
            <div style="font-size: 12px; color: #64748b;">{{ $p->subcategoria }}</div>
        @endif
    </td>
    <td style="font-weight: 600;">S/ {{ number_format($p->precio, 2) }}</td>
    <td>
        <span class="stock-badge {{ $stockActual <= $stockMinimo ? 'stock-bad' : 'stock-ok' }}">
            {{ $stockActual }} unid.
        </span>
    </td>
    <td>
        <span class="status-dot {{ $p->estado ? 'status-active' : 'status-inactive' }}">
            {{ $p->estado ? 'Activo' : 'Inactivo' }}
        </span>
    </td>
    <td style="text-align: right;">
        <a class="btn-modern btn-ghost" href="{{ route('admin.productos.edit', $p) }}">
            Editar
        </a>
    </td>
</tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 32px; color: #64748b;">
                            No hay productos registrados con ese criterio.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 16px;">
        @include('partials.admin-pagination', ['items' => $productos])
    </div>
</div>
@endsection