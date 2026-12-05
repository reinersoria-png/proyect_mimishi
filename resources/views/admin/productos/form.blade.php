@extends('layouts.admin')
@section('title', $producto->exists ? 'Editar producto' : 'Registrar producto')
@section('content')

<style>
    .producto-editor-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 320px;
        gap: 24px;
        align-items: start;
    }
    .admin-form-panel {
        background: #ffffff;
        border: 1px solid #dce1e7;
        border-radius: 6px;
        padding: 22px 26px;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.05);
    }
    .admin-form-panel h2 {
        margin: 0 0 18px;
        padding-bottom: 12px;
        border-bottom: 1px solid #e5e9f0;
        font-size: 20px;
        color: #1e293b;
    }
    .formgrid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 14px;
    }
    .field-group {
        margin-bottom: 14px;
    }
    .formgrid-2 .field-group {
        margin-bottom: 0;
    }
    .admin-form-panel label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 5px;
    }
    .admin-form-panel input[type="text"],
    .admin-form-panel input[type="number"],
    .admin-form-panel select,
    .admin-form-panel textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 8px 11px;
        border: 1px solid #cbd5e1;
        border-radius: 4px;
        font-size: 13.5px;
        color: #1e293b;
        background: #ffffff;
    }
    .admin-form-panel input:focus,
    .admin-form-panel select:focus,
    .admin-form-panel textarea:focus {
        outline: none;
        border-color: #2b87d3;
        box-shadow: 0 0 0 2px rgba(43, 135, 211, 0.14);
    }
    .admin-form-panel textarea {
        min-height: 76px;
        resize: vertical;
    }
    .error {
        color: #dc2626;
        font-size: 12px;
        margin-top: 4px;
    }

    /* CONTROL DE SKU COMPUESTO (PREFIJO + NÚMERO EDITABLE) */
    .sku-builder-wrap {
        display: flex;
        align-items: stretch;
        border: 1px solid #cbd5e1;
        border-radius: 4px;
        overflow: hidden;
        background: #ffffff;
    }
    .sku-builder-wrap:focus-within {
        border-color: #2b87d3;
        box-shadow: 0 0 0 2px rgba(43, 135, 211, 0.14);
    }
    .sku-prefix-badge {
        display: inline-flex;
        align-items: center;
        padding: 0 11px;
        background: #eef2f6;
        color: #1e293b;
        font-family: monospace;
        font-weight: 700;
        font-size: 13.5px;
        border-right: 1px solid #cbd5e1;
        user-select: none;
        white-space: nowrap;
    }
    .sku-builder-wrap input#sku_numero {
        border: none !important;
        box-shadow: none !important;
        border-radius: 0 !important;
        font-family: monospace;
        font-weight: 700;
        font-size: 14px;
        padding: 8px 10px;
        flex: 1;
        min-width: 70px;
    }
    .btn-sku-reset {
        background: #f8fafc;
        border: none;
        border-left: 1px solid #cbd5e1;
        padding: 0 10px;
        font-size: 11.5px;
        font-weight: 600;
        color: #2b87d3;
        cursor: pointer;
        white-space: nowrap;
    }
    .btn-sku-reset:hover {
        background: #e0f2fe;
    }
    .sku-helper-text {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 4px;
    }

    /* FILTROS DINÁMICOS */
    .filtros-dinamicos-box {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        padding: 14px 16px;
        margin: 14px 0 16px;
    }
    .filtros-dinamicos-title {
        font-size: 13.5px;
        font-weight: 700;
        color: #1e293b;
        margin: 0 0 10px;
    }
    .filtro-grupo-card {
        margin-bottom: 12px;
        padding-bottom: 10px;
        border-bottom: 1px dashed #cbd5e1;
    }
    .filtro-grupo-card:last-child {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: none;
    }
    .filtro-grupo-label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        color: #475569;
        margin-bottom: 7px;
    }
    .filtro-pills-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }
    .filtro-pill-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 20px;
        padding: 4px 11px;
        font-size: 12.5px;
        color: #334155;
        cursor: pointer;
        user-select: none;
    }
    .filtro-pill-item:has(input[type="checkbox"]:checked) {
        background: #e0f2fe;
        border-color: #2b87d3;
        color: #0369a1;
        font-weight: 600;
    }

    /* SUGERENCIA DE IMAGEN */
    .image-guide-box {
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        border-radius: 5px;
        padding: 10px 13px;
        margin-bottom: 8px;
        font-size: 12.5px;
        color: #0c4a6e;
        line-height: 1.45;
    }
    .image-warning-msg {
        display: none;
        margin-top: 6px;
        padding: 7px 10px;
        border-radius: 4px;
        background: #fef3c7;
        border: 1px solid #fcd34d;
        color: #92400e;
        font-size: 12px;
        font-weight: 600;
    }

    /* PANEL DERECHO: VISTA PREVIA EN TIEMPO REAL */
    .preview-sticky-panel {
        position: sticky;
        top: 20px;
        background: #fafafa;
        border: 1px solid #dce1e7;
        border-radius: 6px;
        padding: 18px;
    }
    .preview-header-tag {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 12.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #475569;
        margin-bottom: 14px;
    }
    .preview-live-dot {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        color: #16a34a;
        background: #dcfce7;
        padding: 2px 8px;
        border-radius: 12px;
    }
    .preview-store-card {
        background: #ffffff;
        border-radius: 4px;
        padding: 16px 14px 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        position: relative;
    }
    .preview-inactive-banner {
        display: none;
        position: absolute;
        top: 10px;
        left: 10px;
        background: #64748b;
        color: #ffffff;
        font-size: 10.5px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 4px;
        z-index: 3;
    }
    .preview-img-box {
        position: relative;
        width: 100%;
        height: 215px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        overflow: hidden;
        margin-bottom: 12px;
    }
    .preview-img-box img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 6px;
    }
    .preview-sold-out {
        display: none;
        position: absolute;
        bottom: 4px;
        left: 0;
        right: 0;
        background: rgba(255, 255, 255, 0.94);
        color: #666666;
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        padding: 6px 0;
        border-top: 1px solid #f2f2f2;
        border-bottom: 1px solid #f2f2f2;
    }
    .preview-meta-tags {
        font-size: 11px;
        color: #278089;
        font-weight: 600;
        margin-bottom: 4px;
    }
    .preview-prod-title {
        font-size: 14.5px;
        font-weight: 600;
        color: #4a4542;
        margin: 0 0 6px;
        line-height: 1.38;
        min-height: 40px;
        word-break: break-word;
    }
    .preview-prod-pres {
        font-size: 12.5px;
        color: #8c8580;
        margin-bottom: 8px;
    }
    .preview-prod-price {
        font-size: 15.5px;
        font-weight: 800;
        color: #c62828;
        margin-bottom: 12px;
    }
    .preview-btn-tienda {
        display: inline-block;
        min-width: 148px;
        background: #278089;
        color: #ffffff;
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 13px;
    }
    .preview-sku-footer {
        margin-top: 12px;
        font-size: 12px;
        color: #64748b;
        text-align: center;
    }

    .actions-bar {
        display: flex;
        gap: 10px;
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid #e5e9f0;
    }
    .btn-submit-primary {
        background: #2b87d3;
        color: #ffffff;
        border: none;
        padding: 10px 18px;
        border-radius: 4px;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
    }
    .btn-submit-primary:hover {
        background: #226eab;
    }
    .btn-cancel-secondary {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        padding: 10px 18px;
        border-radius: 4px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
    }

    @media (max-width: 960px) {
        .producto-editor-layout {
            grid-template-columns: 1fr;
        }
        .preview-sticky-panel {
            position: static;
        }
    }
    @media (max-width: 600px) {
        .formgrid-2 {
            grid-template-columns: 1fr;
        }
    }
</style>

@php
    $descripcionLimpia = preg_replace('/\n?\[Filtros:.*?\]$/s', '', old('descripcion', $producto->descripcion ?? ''));
    $subcategoriaActual = old('subcategoria', $producto->subcategoria);
    $marcaActual = old('marca', $producto->marca);
    $filtrosActuales = old('filtros', $producto->filtros ?? []);
    $skuActual = old('sku', $producto->sku ?? '');
    $esEdicion = $producto->exists;
@endphp

<div class="producto-editor-layout">
    <!-- COLUMNA IZQUIERDA: FORMULARIO -->
    <div class="admin-form-panel">
        <h2>{{ $esEdicion ? 'Editar producto' : 'Registrar producto' }}</h2>

        <form
            method="POST"
            enctype="multipart/form-data"
            action="{{ $esEdicion ? route('admin.productos.update', $producto) : route('admin.productos.store') }}"
        >
            @csrf
            @if($esEdicion)
                @method('PUT')
            @endif

            <div class="formgrid-2">
                <div class="field-group">
                    <label for="categoria_id">Categoría *</label>
                    <select name="categoria_id" id="categoria_id" required>
                        <option value="">Selecciona una categoría</option>
                        @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}"
                                    data-nombre="{{ mb_strtolower(trim($categoria->nombre)) }}"
                                    @selected(old('categoria_id', $producto->categoria_id) == $categoria->id)>
                                {{ $categoria->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('categoria_id') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field-group">
                    <label for="subcategoria">Subcategoría *</label>
                    <select name="subcategoria" id="subcategoria" required>
                        <option value="">Selecciona primero una categoría</option>
                    </select>
                    @error('subcategoria') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <!-- FILTROS DINÁMICOS -->
            <div id="contenedorFiltrosDinamicos" class="filtros-dinamicos-box" style="display: none;">
                <p class="filtros-dinamicos-title">
                    Filtros de búsqueda del producto <span style="font-weight: 400; color: #64748b;">(selecciona a cuáles pertenece)</span>
                </p>
                <div id="listaGruposFiltros"></div>
            </div>

            <div class="formgrid-2">
                <div class="field-group">
                    <label for="sku_numero">SKU (código único del producto) *</label>
                    <div class="sku-builder-wrap">
                        <span class="sku-prefix-badge" id="skuPrefixBadge">MIM-</span>
                        <input type="text"
                               id="sku_numero" @readonly($esEdicion)
                               maxlength="15"
                               placeholder="01"
                               autocomplete="off">
                        <button type="button" class="btn-sku-reset" id="btnSugerirSku" @disabled($esEdicion) title="Usar siguiente número disponible">
                            Sugerir sig.
                        </button>
                    </div>
                    <input type="hidden" name="sku" id="sku" value="{{ $skuActual }}">
                    <div class="sku-helper-text" id="skuHelperText">
                        Selecciona una categoría para generar el código automático.
                    </div>
                    @error('sku') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field-group">
                    <label for="nombre">Nombre del producto *</label>
                    <input type="text" id="nombre" name="nombre" required maxlength="200"
                           placeholder="Ej: Comedero elevado doble PETKIT"
                           value="{{ old('nombre', $producto->nombre) }}">
                    @error('nombre') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="field-group">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" placeholder="Detalles, materiales o beneficios del producto...">{{ $descripcionLimpia }}</textarea>
                @error('descripcion') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="formgrid-2">
                <div class="field-group">
                    <label for="marca">Marca</label>
                    <input id="marca" name="marca" list="marcasSugeridas" value="{{ $marcaActual }}" maxlength="100" placeholder="Sin marca / Genérico">
                    <datalist id="marcasSugeridas"></datalist>
                    @error('marca') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field-group">
                    <label for="presentacion">Presentación</label>
                    <input type="text" id="presentacion" name="presentacion" maxlength="100"
                           placeholder="Ej: 1.5 kg, 85 g, Talla M"
                           value="{{ old('presentacion', $producto->presentacion) }}">
                    @error('presentacion') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="formgrid-2">
                <div class="field-group">
                    <label for="precio">Precio (S/) *</label>
                    <input type="number" step="0.01" min="0.01" max="99999999.99" id="precio"
                           name="precio" required placeholder="0.00"
                           value="{{ old('precio', $producto->precio) }}">
                    @error('precio') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field-group">
                    <label for="estado">Estado *</label>
                    <select name="estado" id="estado" required>
                        <option value="1" @selected(old('estado', $producto->exists ? (string)(int)$producto->estado : '1') == '1')>Activo</option>
                        <option value="0" @selected(old('estado', $producto->exists ? (string)(int)$producto->estado : '1') == '0')>Inactivo</option>
                    </select>
                    @error('estado') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="formgrid-2">
                <div class="field-group">
                    @if($producto->exists)<input type="hidden" name="stock_original" value="{{ old('stock_original', $producto->inventario?->stock_actual ?? 0) }}">@endif
                    <label for="stock_actual">Stock actual *</label>
                    <input type="number" id="stock_actual" name="stock_actual" min="0" max="1000000"
                           value="{{ old('stock_actual', $producto->inventario?->stock_actual ?? ($producto->exists ? 0 : 10)) }}" required>
                    @error('stock_actual') <div class="error">{{ $message }}</div> @enderror
                    @if($producto->exists)<small class="muted">Si el stock cambia durante la edición, deberás volver a abrir el formulario.</small>@endif
                </div>

                <div class="field-group">
                    <label for="stock_minimo">Stock mínimo *</label>
                    <input type="number" id="stock_minimo" name="stock_minimo" min="0" max="1000000"
                           value="{{ old('stock_minimo', $producto->inventario?->stock_minimo ?? 5) }}" required>
                </div>
            </div>

            <div class="field-group">
                <label for="imagen">Imagen del producto (opcional)</label>
                <div class="image-guide-box">
                    <strong>Recomendación de tamaño para que no se deforme ni corte:</strong><br>
                    • Resolución ideal: <strong>800 × 800 px</strong> (formato cuadrado <strong>1:1</strong>).<br>
                    • Fondo blanco o transparente, formato <strong>JPG, PNG o WEBP</strong> (máx. 2 MB).
                </div>
                <input id="imagen" type="file" name="imagen" accept="image/jpeg,image/png,image/webp">
                <div id="imageWarningMsg" class="image-warning-msg"></div>
                @error('imagen') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="actions-bar">
                <button type="submit" class="btn-submit-primary">
                    {{ $esEdicion ? 'Guardar cambios' : 'Registrar producto' }}
                </button>
                <a class="btn-cancel-secondary" href="{{ route('admin.productos.index') }}">
                    Cancelar
                </a>
            </div>
        </form>
    </div>

    <!-- COLUMNA DERECHA: VISTA PREVIA EN TIEMPO REAL -->
    <aside class="preview-sticky-panel">
        <div class="preview-header-tag">
            <span>Vista previa en tienda</span>
            <span class="preview-live-dot">● En vivo</span>
        </div>

        <article class="preview-store-card">
            <span class="preview-inactive-banner" id="previewInactiveTag">Oculto (Inactivo)</span>

            <div class="preview-img-box">
                @if($imagen)
                    <img id="previewImgTag" src="{{ asset('storage/' . $imagen) }}" alt="Vista previa">
                    <span id="previewFallbackEmoji" style="display:none; font-size: 62px;">🐾</span>
                @else
                    <img id="previewImgTag" src="" alt="Vista previa" style="display:none;">
                    <span id="previewFallbackEmoji" style="font-size: 62px;">🐾</span>
                @endif

                <span class="preview-sold-out" id="previewSoldOut">Agotado</span>
            </div>

            <div class="preview-meta-tags" id="previewMetaTag">Categoría • Marca</div>
            <h3 class="preview-prod-title" id="previewNombre">Nombre del producto</h3>
            <span class="preview-prod-pres" id="previewPresentacion" style="display:none;"></span>

            <div class="preview-prod-price" id="previewPrecio">S/0.00</div>

            <span class="preview-btn-tienda" id="previewBtnTexto">Ver producto</span>
        </article>

        <div class="preview-sku-footer">
            Código SKU: <strong id="previewSkuCode">{{ $skuActual ?: 'Sin asignar' }}</strong>
        </div>
    </aside>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const configCatalogo = @json($configCatalogo);
        const siguientesSkus = @json($siguientesSkus);
        const esEdicion = @json($esEdicion);
        const skuInicial = @json($skuActual);
        const subcategoriaInicial = @json($subcategoriaActual);
        const marcaInicial = @json($marcaActual);
        const filtrosIniciales = @json($filtrosActuales);
        const filtrosInactivos = {{ \Illuminate\Support\Js::from($filtrosInactivos ?? []) }};
        const subcategoriaGuardada = {{ \Illuminate\Support\Js::from(mb_strtolower(trim($producto->subcategoria ?? ''))) }};

        const selectCategoria = document.getElementById('categoria_id');
        const selectSubcategoria = document.getElementById('subcategoria');
        const selectMarca = document.getElementById('marca');
        const boxFiltros = document.getElementById('contenedorFiltrosDinamicos');
        const listaGruposFiltros = document.getElementById('listaGruposFiltros');

        // Elementos de SKU
        const skuPrefixBadge = document.getElementById('skuPrefixBadge');
        const inputSkuNumero = document.getElementById('sku_numero');
        const inputSkuHidden = document.getElementById('sku');
        const skuHelperText = document.getElementById('skuHelperText');
        const btnSugerirSku = document.getElementById('btnSugerirSku');

        // Elementos de Vista Previa
        const inputNombre = document.getElementById('nombre');
        const inputPresentacion = document.getElementById('presentacion');
        const inputPrecio = document.getElementById('precio');
        const selectEstado = document.getElementById('estado');
        const inputStockActual = document.getElementById('stock_actual');
        const inputImagen = document.getElementById('imagen');
        const imageWarningMsg = document.getElementById('imageWarningMsg');

        const previewImgTag = document.getElementById('previewImgTag');
        const previewFallbackEmoji = document.getElementById('previewFallbackEmoji');
        const previewSoldOut = document.getElementById('previewSoldOut');
        const previewInactiveTag = document.getElementById('previewInactiveTag');
        const previewMetaTag = document.getElementById('previewMetaTag');
        const previewNombre = document.getElementById('previewNombre');
        const previewPresentacion = document.getElementById('previewPresentacion');
        const previewPrecio = document.getElementById('previewPrecio');
        const previewBtnTexto = document.getElementById('previewBtnTexto');
        const previewSkuCode = document.getElementById('previewSkuCode');

        let prefijoActual = 'MIM-';

        function actualizarSkuCompleto() {
            const numLimpio = inputSkuNumero.value.trim().toUpperCase();
            const completo = prefijoActual + numLimpio;
            inputSkuHidden.value = completo;
            previewSkuCode.textContent = completo || 'Sin asignar';
        }

        function aplicarPrefijoCategoria(forzarSugerido = false) {
            if (esEdicion) {
                prefijoActual = '';
                skuPrefixBadge.textContent = 'SKU';
                inputSkuNumero.value = skuInicial;
                skuHelperText.textContent = 'El SKU se conserva al editar el producto.';
                actualizarSkuCompleto();
                return;
            }
            const opcionCat = selectCategoria.options[selectCategoria.selectedIndex];
            const nombreCat = opcionCat ? (opcionCat.dataset.nombre || '').trim() : '';
            const prefijo = configCatalogo.prefijosSku[nombreCat] || 'MIM-';
            prefijoActual = prefijo;
            skuPrefixBadge.textContent = prefijo;

            const siguienteCompleto = siguientesSkus[prefijo] || (prefijo + '01');
            const numeroSugerido = siguienteCompleto.replace(prefijo, '');

            if (!forzarSugerido && skuInicial) {
                if (skuInicial.toUpperCase().startsWith(prefijo)) {
                    inputSkuNumero.value = skuInicial.slice(prefijo.length);
                } else {
                    inputSkuNumero.value = numeroSugerido;
                }
            } else {
                inputSkuNumero.value = numeroSugerido;
            }

            if (nombreCat) {
                skuHelperText.innerHTML = `Siguiente disponible: <strong>${siguienteCompleto}</strong> (puedes editar el número).`;
            } else {
                skuHelperText.textContent = 'Selecciona una categoría para generar el código automático.';
            }

            actualizarSkuCompleto();
        }

        btnSugerirSku.addEventListener('click', () => {
            aplicarPrefijoCategoria(true);
            inputSkuNumero.focus();
        });

        inputSkuNumero.addEventListener('input', actualizarSkuCompleto);

        function actualizarVistaPrevia() {
            const opcionCat = selectCategoria.options[selectCategoria.selectedIndex];
            const catTexto = (opcionCat && opcionCat.value) ? opcionCat.text.trim() : 'Categoría';
            const marcaTexto = selectMarca.value ? selectMarca.value.trim() : '';
            previewMetaTag.textContent = marcaTexto ? `${catTexto} • ${marcaTexto}` : catTexto;

            const nombreVal = inputNombre.value.trim();
            previewNombre.textContent = nombreVal || 'Nombre del producto';

            const presVal = inputPresentacion.value.trim();
            if (presVal) {
                previewPresentacion.textContent = presVal;
                previewPresentacion.style.display = 'inline-block';
            } else {
                previewPresentacion.style.display = 'none';
            }

            const precioNum = parseFloat(inputPrecio.value);
            previewPrecio.textContent = !isNaN(precioNum) && precioNum >= 0
                ? `S/${precioNum.toFixed(2)}`
                : 'S/0.00';

            const stockNum = parseInt(inputStockActual.value, 10);
            if (!isNaN(stockNum) && stockNum <= 0) {
                previewSoldOut.style.display = 'block';
                previewBtnTexto.textContent = 'Leer más';
            } else {
                previewSoldOut.style.display = 'none';
                previewBtnTexto.textContent = 'Ver producto';
            }

            previewInactiveTag.style.display = (selectEstado.value === '0') ? 'inline-block' : 'none';
        }

        inputImagen.addEventListener('change', (e) => {
            const file = e.target.files && e.target.files[0];
            imageWarningMsg.style.display = 'none';

            if (!file) return;

            const reader = new FileReader();
            reader.onload = (ev) => {
                const dataUrl = ev.target.result;
                previewImgTag.src = dataUrl;
                previewImgTag.style.display = 'block';
                previewFallbackEmoji.style.display = 'none';

                // Verificar proporción para avisar si es muy ancha o alta
                const tempImg = new Image();
                tempImg.onload = () => {
                    const ratio = tempImg.width / tempImg.height;
                    if (ratio < 0.75 || ratio > 1.35) {
                        imageWarningMsg.style.display = 'block';
                        imageWarningMsg.textContent = `⚠️ Esta imagen mide ${tempImg.width}×${tempImg.height} px (rectangular). Se ajustará centrada, pero una imagen cuadrada (ej. 800×800 px) aprovechará mejor el espacio.`;
                    }
                };
                tempImg.src = dataUrl;
            };
            reader.readAsDataURL(file);
        });

        function renderizarSubcategorias(usarValorInicial = false) {
            const opcionCat = selectCategoria.options[selectCategoria.selectedIndex];
            const nombreCat = opcionCat ? (opcionCat.dataset.nombre || '').trim() : '';
            const subcats = configCatalogo.subcategoriasPorCategoria[nombreCat] || ['General'];

            selectSubcategoria.innerHTML = '';

            if (!nombreCat) {
                selectSubcategoria.innerHTML = '<option value="">Selecciona primero una categoría</option>';
                renderizarFiltrosYMarcas(false);
                actualizarVistaPrevia();
                return;
            }

            const defaultOpt = document.createElement('option');
            defaultOpt.value = '';
            defaultOpt.textContent = 'Selecciona una subcategoría';
            selectSubcategoria.appendChild(defaultOpt);

            subcats.forEach(sub => {
                const opt = document.createElement('option');
                opt.value = sub;
                opt.textContent = sub;
                if (usarValorInicial && subcategoriaInicial && sub.toLowerCase() === subcategoriaInicial.toLowerCase()) {
                    opt.selected = true;
                }
                selectSubcategoria.appendChild(opt);
            });

            renderizarFiltrosYMarcas(usarValorInicial);
            actualizarVistaPrevia();
        }

        function renderizarFiltrosYMarcas(usarValorInicial = false) {
            const subcatVal = selectSubcategoria.value.trim();
            const subLower = subcatVal.toLowerCase();

            const cat = (selectCategoria.options[selectCategoria.selectedIndex]?.dataset.nombre || '').trim();
            const exclusiva = ['arena','arenas','arenas sanitarias'].includes(cat) && subLower !== 'areneros y palas';
            const marcas = configCatalogo.marcasPorSubcategoria[subLower] || [];
            const lista = document.getElementById('marcasSugeridas');
            lista.replaceChildren();
            for (const marca of marcas) {
                const opt = document.createElement('option'); opt.value = marca; lista.appendChild(opt);
            }
            selectMarca.readOnly = exclusiva;
            if (exclusiva) selectMarca.value = 'MIMISHI';
            else if (usarValorInicial) selectMarca.value = marcaInicial || '';
            else if (selectMarca.value === 'MIMISHI') selectMarca.value = '';

            const gruposFiltros = {...(configCatalogo.filtrosPorSubcategoria[subLower] || {})};
            const inactivos = subLower === subcategoriaGuardada ? filtrosInactivos : {};
            Object.entries(inactivos).forEach(([grupo, valores]) => {
                gruposFiltros[grupo] = [...new Set([...(gruposFiltros[grupo] || []), ...valores])];
            });
            listaGruposFiltros.innerHTML = '';

            if (!gruposFiltros || Object.keys(gruposFiltros).length === 0) {
                boxFiltros.style.display = 'none';
                actualizarVistaPrevia();
                return;
            }

            boxFiltros.style.display = 'block';

            Object.entries(gruposFiltros).forEach(([nombreGrupo, opciones]) => {
                const grupoDiv = document.createElement('div');
                grupoDiv.className = 'filtro-grupo-card';

                const tituloGrupo = document.createElement('span');
                tituloGrupo.className = 'filtro-grupo-label';
                tituloGrupo.textContent = nombreGrupo;
                grupoDiv.appendChild(tituloGrupo);

                const pillsDiv = document.createElement('div');
                pillsDiv.className = 'filtro-pills-grid';

                const seleccionadosEnGrupo = (usarValorInicial && filtrosIniciales && Array.isArray(filtrosIniciales[nombreGrupo]))
                    ? filtrosIniciales[nombreGrupo].map(v => v.toLowerCase())
                    : [];

                opciones.forEach(opcionTexto => {
                    const label = document.createElement('label');
                    label.className = 'filtro-pill-item';

                    const checkbox = document.createElement('input');
                    checkbox.type = 'checkbox';
                    checkbox.name = `filtros[${nombreGrupo}][]`;
                    checkbox.value = opcionTexto;

                    if (seleccionadosEnGrupo.includes(opcionTexto.toLowerCase())) {
                        checkbox.checked = true;
                    }

                    const span = document.createElement('span');
                    span.textContent = (inactivos[nombreGrupo] || []).includes(opcionTexto) ? `${opcionTexto} (inactivo)` : opcionTexto;

                    label.appendChild(checkbox);
                    label.appendChild(span);
                    pillsDiv.appendChild(label);
                });

                grupoDiv.appendChild(pillsDiv);
                listaGruposFiltros.appendChild(grupoDiv);
            });

            actualizarVistaPrevia();
        }

        selectCategoria.addEventListener('change', () => {
            renderizarSubcategorias(false);
            if (!esEdicion) {
                aplicarPrefijoCategoria(true);
            } else {
                aplicarPrefijoCategoria(false);
            }
        });

        selectSubcategoria.addEventListener('change', () => renderizarFiltrosYMarcas(false));
        selectMarca.addEventListener('input', actualizarVistaPrevia);
        inputNombre.addEventListener('input', actualizarVistaPrevia);
        inputPresentacion.addEventListener('input', actualizarVistaPrevia);
        inputPrecio.addEventListener('input', actualizarVistaPrevia);
        selectEstado.addEventListener('change', actualizarVistaPrevia);
        inputStockActual.addEventListener('input', actualizarVistaPrevia);

        // Inicialización
        renderizarSubcategorias(true);
        aplicarPrefijoCategoria(!esEdicion && !skuInicial);
        actualizarVistaPrevia();
    });
</script>

@endsection                                                                                                         