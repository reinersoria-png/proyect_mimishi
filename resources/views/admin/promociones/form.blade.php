@extends('layouts.admin')
@section('title', $promocion->exists ? 'Editar promoción' : 'Nueva promoción')
@section('content')
<div class="card">
    <div class="section-title">
        <div>
            <h2>{{ $promocion->exists ? 'Datos de la promoción' : 'Registrar una promoción' }}</h2>
            <p class="muted">Configura las fechas y asigna solo los productos que participarán. El importe promocional debe ser menor al precio normal.</p>
        </div>
        <a class="btn secondary" href="{{ route('admin.promociones.index') }}">Volver</a>
    </div>

    <form method="POST" action="{{ $promocion->exists ? route('admin.promociones.update', $promocion) : route('admin.promociones.store') }}">
        @csrf
        @if($promocion->exists)
            @method('PUT')
        @endif

        <div class="formgrid">
            <div>
                <label for="nombre">Nombre</label>
                <input id="nombre" name="nombre" value="{{ old('nombre', $promocion->nombre) }}" required maxlength="150" placeholder="Ej. Oferta navideña">
            </div>

            <div>
                <label for="estado">Estado</label>
                <select id="estado" name="estado">
                    <option value="1" @selected((string) old('estado', $promocion->estado ?? true) === '1')>Activa</option>
                    <option value="0" @selected((string) old('estado', $promocion->estado ?? true) === '0')>Inactiva</option>
                </select>
            </div>

            <div>
                <label for="fecha_inicio">Inicio (hora Perú)</label>
                <input id="fecha_inicio" name="fecha_inicio" type="datetime-local" value="{{ old('fecha_inicio', $promocion->fecha_inicio?->setTimezone('America/Lima')->format('Y-m-d\TH:i') ?? now('America/Lima')->format('Y-m-d\TH:i')) }}" required>
            </div>

            <div>
                <label for="fecha_fin">Fin (hora Perú)</label>
                <input id="fecha_fin" name="fecha_fin" type="datetime-local" value="{{ old('fecha_fin', $promocion->fecha_fin?->setTimezone('America/Lima')->format('Y-m-d\TH:i') ?? now('America/Lima')->addDays(7)->format('Y-m-d\TH:i')) }}" required>
            </div>
        </div>

        <div style="margin-top:16px;">
            <label for="descripcion">Descripción</label>
            <textarea id="descripcion" name="descripcion" maxlength="1000" placeholder="Describe el objetivo o alcance de la promoción">{{ old('descripcion', $promocion->descripcion) }}</textarea>
        </div>

        <div class="section-title" style="margin-top:22px;">
            <div>
                <h2>Precios promocionales</h2>
                <p class="muted">Deja vacío cualquier producto que no participe.</p>
            </div>
        </div>

        <div class="grid">
            @foreach($productos as $p)
                <div class="card" style="padding:14px 16px; margin-bottom:0;">
                    <div style="display:flex; justify-content:space-between; gap:10px; align-items:flex-start; margin-bottom:10px;">
                        <div>
                            <strong style="display:block; color:#0f172a;">{{ $p->nombre }}</strong>
                            <span class="muted">Precio normal S/ {{ number_format($p->precio, 2) }}</span>
                        </div>
                    </div>
                    <label for="p{{ $p->id }}">Precio promocional</label>
                    <input id="p{{ $p->id }}" name="precios[{{ $p->id }}]" type="number" step="0.01" min="0.01" max="{{ number_format($p->precio - 0.01, 2, '.', '') }}" value="{{ old('precios.'.$p->id, $precios[$p->id] ?? '') }}" placeholder="Ej. {{ number_format(max($p->precio - 5, 0.01), 2) }}">
                </div>
            @endforeach
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:18px;">
            <button type="submit" class="btn">Guardar promoción</button>
            <a class="btn secondary" href="{{ route('admin.promociones.index') }}">Volver</a>
        </div>
    </form>
</div>
@endsection
