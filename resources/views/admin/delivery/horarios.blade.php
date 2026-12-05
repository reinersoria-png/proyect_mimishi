@extends('layouts.admin')
@section('title', 'Horarios de entrega')

@section('content')
<div class="topbar">
    <div>
        <p class="muted" style="margin: 0;">Configura las franjas horarias disponibles por zona (hora de Perú). Los horarios no deben superponerse.</p>
    </div>
    <a href="{{ route('admin.delivery.index') }}" class="btn secondary">&larr; Volver a delivery</a>
</div>

<section class="card">
    <div class="card-header">
        <h2>Crear horarios</h2>
    </div>

    <form method="POST" action="{{ route('admin.delivery.horarios.store') }}">
        @csrf
        <div class="formgrid" style="grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));">
            <div>
                <label for="zona_entrega_id">Zona</label>
                <select id="zona_entrega_id" name="zona_entrega_id" required>
                    @foreach($zonas as $z)
                        <option value="{{ $z->id }}">{{ $z->nombre }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="fecha">Fecha inicial</label>
                <input id="fecha" type="date" name="fecha" min="{{ now('America/Lima')->toDateString() }}" value="{{ old('fecha') }}" required>
            </div>

            <div>
                <label for="fecha_fin">Hasta (opcional)</label>
                <input id="fecha_fin" type="date" name="fecha_fin" min="{{ now('America/Lima')->toDateString() }}" value="{{ old('fecha_fin') }}">
                <small class="muted" style="font-size: 11.5px;">Repite la franja hasta 31 días.</small>
            </div>

            <div>
                <label for="hora_inicio">Hora inicio</label>
                <input id="hora_inicio" type="time" name="hora_inicio" value="{{ old('hora_inicio') }}" required>
            </div>

            <div>
                <label for="hora_fin">Hora fin</label>
                <input id="hora_fin" type="time" name="hora_fin" value="{{ old('hora_fin') }}" required>
            </div>

            <div>
                <label for="capacidad_maxima">Cupos máximos</label>
                <input id="capacidad_maxima" type="number" min="1" max="1000" name="capacidad_maxima" value="10" required>
            </div>
        </div>

        <div style="margin-top: 16px;">
            <button type="submit" class="btn">Crear horarios</button>
        </div>
    </form>
</section>

<div class="tablewrap">
    <table>
        <thead>
            <tr>
                <th>Zona</th>
                <th>Fecha</th>
                <th>Franja horaria</th>
                <th>Ocupados</th>
                <th>Capacidad y disponibilidad</th>
            </tr>
        </thead>
        <tbody>
            @forelse($horarios as $h)
                <tr>
                    <td><strong>{{ $h->zona }}</strong></td>
                    <td>{{ \Illuminate\Support\Carbon::parse($h->fecha)->format('d/m/Y') }}</td>
                    <td>{{ substr($h->hora_inicio, 0, 5) }} – {{ substr($h->hora_fin, 0, 5) }}</td>
                    <td>
                        <span class="pill" style="margin-bottom: 0;">{{ $h->ocupados }} / {{ $h->capacidad_maxima }}</span>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.delivery.horarios.update', $h->id) }}" class="toolbar" style="margin: 0; gap: 8px;">
                            @csrf
                            @method('PATCH')
                            <input aria-label="Capacidad máxima" type="number" name="capacidad_maxima" min="{{ max(1, $h->ocupados) }}" max="1000" value="{{ $h->capacidad_maxima }}" style="width: 82px;" required>
                            <select name="activo" aria-label="Disponibilidad">
                                <option value="1" @selected($h->activo)>Activo</option>
                                <option value="0" @selected(!$h->activo)>Inactivo</option>
                            </select>
                            <button type="submit" class="btn secondary">Guardar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 24px;" class="muted">
                        Sin horarios futuros configurados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    @include('partials.admin-pagination', ['items' => $horarios])
</div>
@endsection