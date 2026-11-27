<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Inventario;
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
        $buscar = $request->validate(['buscar' => 'nullable|string|max:100'])['buscar'] ?? '';
        $productos = Producto::with('categoria', 'inventario')
            ->when($buscar, fn($q) => $q->where(fn($q) => $q->where('nombre', 'like', '%' . $buscar . '%')->orWhere('sku', 'like', '%' . $buscar . '%')))
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('admin.productos.index', compact('productos', 'buscar'));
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
            'categoria_id' => ['required', Rule::exists('categorias', 'id')->where(fn($q) => $q->where(fn($q) => $q->where('estado', true)->orWhere('id', $producto->categoria_id)))],
            'subcategoria' => 'required|string|max:100',
            'sku' => $producto->exists ? ['nullable', 'string', 'max:50'] : ['required', 'string', 'max:50', Rule::unique('productos', 'sku')],
            'nombre' => 'required|string|max:200',
            'descripcion' => 'nullable|string',
            'marca' => 'nullable|string|max:100',
            'presentacion' => 'nullable|string|max:100',
            'filtros' => 'nullable|array',
            'filtros.*' => 'nullable|array',
            'filtros.*.*' => 'string|max:100',
            'precio' => 'required|numeric|min:0|max:99999999.99',
            'estado' => 'required|boolean',
            'stock_actual' => 'required|integer|min:0|max:1000000',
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
        $filtrosLimpios = [];
        foreach ($datos['filtros'] ?? [] as $grupo => $valores) {
            if (!isset($permitidos[$grupo]) || array_diff($valores ?? [], $permitidos[$grupo])) {
                throw \Illuminate\Validation\ValidationException::withMessages(['filtros' => 'Selecciona características válidas para la subcategoría.']);
            }
            $filtrosLimpios[$grupo] = array_values(array_unique($valores ?? []));
        }
        $datos['filtros'] = $filtrosLimpios;
        $datos['descripcion'] = trim(preg_replace('/\n?\[Filtros:.*?\]\s*$/s', '', $datos['descripcion'] ?? ''));

        $ruta = $request->hasFile('imagen') ? $request->file('imagen')->store('productos', 'public') : null;

        try {
            DB::transaction(function () use ($request, $producto, $datos, $ruta) {
                $producto->fill(collect($datos)->except(['stock_actual', 'stock_minimo', 'imagen'])->all())->save();

                $inventario = Inventario::where('producto_id', $producto->id)->lockForUpdate()->first();
                if (!$inventario) {
                    $inventario = Inventario::create(['producto_id' => $producto->id, 'stock_actual' => 0, 'stock_minimo' => $datos['stock_minimo']]);
                }

                $anterior = $inventario->stock_actual;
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
                        'tipo_movimiento' => 'ajuste',
                        'cantidad' => abs($nuevo - $anterior),
                        'stock_anterior' => $anterior,
                        'stock_posterior' => $nuevo,
                        'motivo' => 'Actualización administrativa',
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
            });
        } catch (\Throwable $e) {
            if ($ruta) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($ruta);
            }
            throw $e;
        }

        return redirect()->route('admin.productos.index')->with('success', 'Producto y stock guardados correctamente.');
    }
}