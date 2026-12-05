<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Inventario;
use App\Models\Filtro;
use Illuminate\Validation\Rule;

class ProductoController extends Controller
{
    private function obtenerConfiguracionCatalogo(): array
    {
        $config = \App\Support\CatalogoConfig::opciones();
        foreach (Categoria::all() as $categoria) {
            $nombre = mb_strtolower(trim($categoria->nombre));
            $config['subcategoriasPorCategoria'][$nombre] = \App\Support\CatalogoConfig::subcategorias($nombre);
        }
        return $config;
    }

    private function filtrosInactivosAsignados(Producto $producto): array
    {
        if (!$producto->exists || !$producto->subcategoria) return [];
        $resultado = [];
        $asignados = $producto->filtros ?? [];
        foreach (Filtro::where('subcategoria', mb_strtolower(trim($producto->subcategoria)))->where('activo', false)->get() as $filtro) {
            if (in_array($filtro->valor, $asignados[$filtro->grupo] ?? [], true)) {
                $resultado[$filtro->grupo][] = $filtro->valor;
            }
        }
        return $resultado;
    }

    private function obtenerSiguientesSkusPorPrefijo(): array
    {
        $prefijos = ['MIM-ALI', 'MIM-JUG', 'MIM-ACC', 'MIM-CAM', 'MIM-HIG', 'MIM-ARE', 'MIM-'];
        $skusExistentes = Producto::pluck('sku')->all();
        $siguientes = [];

        foreach ($prefijos as $prefijo) {
            $maxNumero = 0;
            foreach ($skusExistentes as $sku) {
                if (preg_match('/^' . preg_quote($prefijo, '/') . '(\d+)$/i', trim($sku), $coincidencia)) {
                    $num = (int) $coincidencia[1];
                    if ($num > $maxNumero) {
                        $maxNumero = $num;
                    }
                }
            }
            $siguientes[$prefijo] = $prefijo . str_pad((string) ($maxNumero + 1), 2, '0', STR_PAD_LEFT);
        }

        return $siguientes;
    }

    public function index(Request $request)
    {
        $f = $request->validate(['buscar'=>'nullable|string|max:100','categoria'=>'nullable|integer|exists:categorias,id','marca'=>'nullable|string|max:100','estado'=>'nullable|in:0,1','stock'=>'nullable|in:disponible,bajo,agotado']);
        $buscar = $f['buscar'] ?? '';
        $categorias = Categoria::orderBy('nombre')->get();
        $marcas = Producto::whereNotNull('marca')->where('marca','<>','')->distinct()->orderBy('marca')->pluck('marca');
        $productos = Producto::with('categoria', 'inventario')
            ->when($buscar, fn($q) => $q->where(fn($q) => $q->where('nombre', 'like', '%' . $buscar . '%')->orWhere('sku', 'like', '%' . $buscar . '%')))
            ->when(isset($f['categoria']), fn($q) => $q->where('categoria_id',$f['categoria']))
            ->when(isset($f['marca']), fn($q) => $q->where('marca',$f['marca']))
            ->when(isset($f['estado']), fn($q) => $q->where('estado',$f['estado']))
            ->when(($f['stock'] ?? '') === 'disponible', fn($q) => $q->whereHas('inventario',fn($i)=>$i->where('stock_actual','>',0)))
            ->when(($f['stock'] ?? '') === 'bajo', fn($q) => $q->whereHas('inventario',fn($i)=>$i->whereColumn('stock_actual','<=','stock_minimo')->where('stock_actual','>',0)))
            ->when(($f['stock'] ?? '') === 'agotado', fn($q) => $q->where(fn($i)=>$i->whereDoesntHave('inventario')->orWhereHas('inventario',fn($x)=>$x->where('stock_actual',0))))
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('admin.productos.index', compact('productos', 'buscar', 'categorias', 'marcas'));
    }

    public function create()
    {
        return view('admin.productos.form', [
            'producto' => new Producto(),
            'categorias' => Categoria::where('estado', true)->orderBy('nombre')->get(),
            'imagen' => null,
            'configCatalogo' => $this->obtenerConfiguracionCatalogo(),
            'siguientesSkus' => $this->obtenerSiguientesSkusPorPrefijo(),
        ]);
    }

    public function edit(Producto $producto)
    {
        $producto->load('inventario');
        $categorias = Categoria::where('estado', true)->orWhere('id', $producto->categoria_id)->orderBy('nombre')->get();
        $imagen = DB::table('producto_imagenes')->where('producto_id', $producto->id)->where('es_principal', true)->value('ruta_imagen');

        return view('admin.productos.form', [
            'producto' => $producto,
            'filtrosInactivos' => $this->filtrosInactivosAsignados($producto),
            'categorias' => $categorias,
            'imagen' => $imagen,
            'configCatalogo' => $this->obtenerConfiguracionCatalogo(),
            'siguientesSkus' => $this->obtenerSiguientesSkusPorPrefijo(),
        ]);
    }

    public function store(Request $request)
    {
        return $this->guardar($request, new Producto());
    }

    public function update(Request $request, Producto $producto)
    {
        return $this->guardar($request, $producto);
    }

    private function guardar(Request $request, Producto $producto)
    {
        if (!$producto->exists && is_string($request->input('sku'))) {
            $request->merge(['sku' => mb_strtoupper(trim($request->input('sku')))]);
        }
        $datos = $request->validate([
            'categoria_id' => ['required', 'integer', Rule::exists('categorias', 'id')->where(fn($q) => $q->where(fn($q) => $q->where('estado', true)->orWhere('id', $producto->categoria_id)))],
            'subcategoria' => 'required|string|max:100',
            'sku' => $producto->exists ? ['nullable', 'string', 'max:50'] : ['required', 'string', 'max:50', Rule::unique('productos', 'sku')],
            'nombre' => 'required|string|max:200',
            'descripcion' => 'nullable|string|max:10000',
            'marca' => 'nullable|string|max:100',
            'presentacion' => 'nullable|string|max:100',
            'filtros' => 'nullable|array|max:30',
            'filtros.*' => 'nullable|array|max:30',
            'filtros.*.*' => 'string|max:100',
            'precio' => 'required|numeric|min:0.01|max:99999999.99|decimal:0,2',
            'estado' => 'required|boolean',
            'stock_actual' => 'required|integer|min:0|max:1000000',
            'stock_original' => $producto->exists ? 'required|integer|min:0' : 'nullable|integer|min:0',
            'stock_minimo' => 'required|integer|min:0|max:1000000',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($producto->exists) {
            $datos['sku'] = $producto->sku;
        }
        $categoria = Categoria::findOrFail($datos['categoria_id']);
        $opciones = \App\Support\CatalogoConfig::subcategorias($categoria->nombre);
        if (!in_array($datos['subcategoria'], $opciones, true)) {
            throw \Illuminate\Validation\ValidationException::withMessages(['subcategoria' => 'Selecciona una subcategoría válida para esta categoría.']);
        }
        if (\App\Support\CatalogoConfig::arenaExclusiva($categoria->nombre, $datos['subcategoria'])) {
            if (mb_strtoupper(trim($datos['marca'] ?? '')) !== 'MIMISHI') {
                throw \Illuminate\Validation\ValidationException::withMessages(['marca' => 'Las arenas sanitarias son exclusivamente de marca MIMISHI.']);
            }
            $datos['marca'] = 'MIMISHI';
        }
        $permitidos = \App\Support\CatalogoConfig::opciones()['filtrosPorSubcategoria'][mb_strtolower($datos['subcategoria'])] ?? [];
        // Una opción desactivada no puede asignarse a otro producto, pero el
        // producto que ya la tenía puede conservarla o retirarla al editar.
        if ($producto->exists && mb_strtolower(trim($producto->subcategoria ?? '')) === mb_strtolower(trim($datos['subcategoria']))) {
            foreach ($this->filtrosInactivosAsignados($producto) as $grupo => $valores) {
                $permitidos[$grupo] = array_values(array_unique(array_merge($permitidos[$grupo] ?? [], $valores)));
            }
        }
        $filtrosLimpios = [];
        foreach ($datos['filtros'] ?? [] as $grupo => $valores) {
            if (!isset($permitidos[$grupo]) || array_diff($valores ?? [], $permitidos[$grupo])) {
                throw \Illuminate\Validation\ValidationException::withMessages(['filtros' => 'Selecciona características válidas para la subcategoría.']);
            }
            $filtrosLimpios[$grupo] = array_values(array_unique($valores ?? []));
        }
        $datos['filtros'] = $filtrosLimpios;
        $datos['descripcion'] = trim(preg_replace('/\n?\[Filtros:.*?\]\s*$/s', '', $datos['descripcion'] ?? ''));

        $idProducto = $producto->exists ? $producto->id : null;
        $ruta = $request->hasFile('imagen') ? $request->file('imagen')->store('productos', 'public') : null;

        try {
            DB::transaction(function () use ($request, $idProducto, $datos, $ruta) {
                $producto = $idProducto ? Producto::whereKey($idProducto)->lockForUpdate()->firstOrFail() : new Producto();
                $categoriaActual = Categoria::whereKey($datos['categoria_id'])->lockForUpdate()->firstOrFail();
                if (!$categoriaActual->estado && (int)$producto->categoria_id !== (int)$categoriaActual->id) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['categoria_id'=>'La categoría ya no está activa.']);
                }
                if (!in_array($datos['subcategoria'], \App\Support\CatalogoConfig::subcategorias($categoriaActual->nombre), true)) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['subcategoria'=>'La categoría cambió. Recarga el formulario.']);
                }
                if (\App\Support\CatalogoConfig::arenaExclusiva($categoriaActual->nombre,$datos['subcategoria']) && ($datos['marca'] ?? '') !== 'MIMISHI') {
                    throw \Illuminate\Validation\ValidationException::withMessages(['marca'=>'La arena debe ser MIMISHI.']);
                }
                $producto->fill(collect($datos)->except(['stock_actual', 'stock_original', 'stock_minimo', 'imagen'])->all())->save();

                $inventario = Inventario::where('producto_id', $producto->id)->lockForUpdate()->first();
                if (!$inventario) {
                    $inventario = Inventario::create(['producto_id' => $producto->id, 'stock_actual' => 0, 'stock_minimo' => $datos['stock_minimo']]);
                }

                $anterior = (int) $inventario->stock_actual;
                if (isset($datos['stock_original']) && $anterior !== (int)$datos['stock_original']) {
                    throw \Illuminate\Validation\ValidationException::withMessages(['stock_actual'=>'El stock cambió mientras editabas. Abre de nuevo el producto desde el listado para ver la cantidad actual antes de guardar.']);
                }
                $nuevo = (int) $datos['stock_actual'];
                $inventario->update([
                    'stock_actual' => $nuevo,
                    'stock_minimo' => $datos['stock_minimo'],
                    'ultima_actualizacion' => now(),
                ]);

                if ($anterior !== $nuevo) {
                    DB::table('movimientos_inventario')->insert([
                        'inventario_id' => $inventario->id,
                        'user_id' => $request->user()->id,
                        'tipo_movimiento' => $idProducto ? 'ajuste' : 'entrada',
                        'cantidad' => abs($nuevo - $anterior),
                        'stock_anterior' => $anterior,
                        'stock_posterior' => $nuevo,
                        'motivo' => $idProducto ? 'Actualización administrativa' : 'Stock inicial del producto',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                if ($ruta) {
                    DB::table('producto_imagenes')->where('producto_id', $producto->id)->update(['es_principal' => false, 'updated_at' => now()]);
                    DB::table('producto_imagenes')->insert([
                        'producto_id' => $producto->id,
                        'ruta_imagen' => $ruta,
                        'texto_alternativo' => $producto->nombre,
                        'es_principal' => true,
                        'orden' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }, 3);
        } catch (\Throwable $e) {
            if ($ruta) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($ruta);
            }
            if ($e instanceof \Illuminate\Database\UniqueConstraintViolationException && str_contains(strtolower($e->getMessage()), 'sku')) {
                throw \Illuminate\Validation\ValidationException::withMessages(['sku'=>'Ese SKU acaba de registrarse. Abre un formulario nuevo para obtener el siguiente código.']);
            }
            throw $e;
        }

        return redirect()->route('admin.productos.index')->with('success', 'Producto y stock guardados correctamente.');
    }
}