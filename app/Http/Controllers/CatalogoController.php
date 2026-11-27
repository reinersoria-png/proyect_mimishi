<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CatalogoController extends Controller
{
    private function productos()
    {
        $oferta = \App\Support\PrecioPromocional::consulta();
        return DB::table('productos as p')
            ->join('categorias as c', 'c.id', '=', 'p.categoria_id')
            ->leftJoin('inventarios as i', 'i.producto_id', '=', 'p.id')
            ->where('p.estado', true)->where('c.estado', true)
            ->select(
                'p.id',
                'p.categoria_id',
                'p.subcategoria',
                'p.sku',
                'p.nombre',
                'p.descripcion',
                'p.marca',
                'p.presentacion',
                'p.filtros',
                'p.estado',
                'p.precio as precio_normal',
                'c.nombre as categoria_nombre'
            )
            ->selectRaw(\App\Support\PrecioPromocional::expresion($oferta) . ' as precio', $oferta->getBindings())
            ->selectRaw('COALESCE(i.stock_actual, 0) as stock_actual')
            ->addSelect(['imagen' => DB::table('producto_imagenes as pi')
                ->select('pi.ruta_imagen')->whereColumn('pi.producto_id', 'p.id')
                ->orderByDesc('pi.es_principal')->orderBy('pi.orden')->orderBy('pi.id')->limit(1)]);
    }

    public function home()
    {
        $categorias = Categoria::where('estado', true)->orderBy('nombre')->get();
        $productos = $this->productos()->orderByDesc('p.id')->limit(8)->get();
        return view('home', compact('categorias', 'productos'));
    }

    public function index(Request $request)
    {
        $reglasAdicionales = ['marcas' => 'nullable|array|max:30', 'marcas.*' => 'string|max:100'];
        foreach (['alimento_edad','tipo_comedero','rascador_material','ropa_sexo','ropa_talla','treats_sabor'] as $campo) {
            $reglasAdicionales[$campo] = 'nullable|string|max:100';
        }
        foreach ([
            'snacks_sabores', 'snacks_texturas',
            'leches_tipos', 'leches_etapas', 'leches_presentaciones',
            'arena_aglom_aromas', 'arena_aglom_pesos', 'arena_aglom_granos',
            'arena_silice_aromas', 'arena_silice_presentaciones',
            'arena_bio_materiales', 'arena_bio_aromas',
            'areneros_tipos', 'areneros_tamanos',
            'camas_cueva_materiales', 'camas_cueva_formas', 'camas_cueva_colores',
            'camas_acolchadas_estilos', 'camas_acolchadas_tamanos', 'camas_acolchadas_colores',
            'hamacas_sujecion', 'hamacas_diseno', 'hamacas_peso',
            'mantas_tipos', 'mantas_tamanos', 'mantas_colores',
            'cepillos_tipos', 'cepillos_pelo',
            'shampoo_tipos', 'shampoo_beneficios',
            'cortaunas_tipos',
            'dental_formatos', 'dental_sabores',
            'canas_tipos', 'canas_caracteristicas',
            'pelotas_tipos', 'pelotas_caracteristicas',
            'ratones_tipos', 'ratones_caracteristicas',
            'tuneles_diseno', 'tuneles_material',
            'rascador_colores', 'rascador_tipos',
            'ropa_tipos',
        ] as $campo) {
            $reglasAdicionales[$campo] = 'nullable|array|max:30';
            $reglasAdicionales[$campo.'.*'] = 'string|max:100';
        }
        $request->validate($reglasAdicionales);

        $filtros = $request->validate([
            'buscar' => 'nullable|string|max:200',
            'categoria' => 'nullable|integer|min:1',
            'subcategoria' => 'nullable|string|max:100',
            'minimo' => 'nullable|numeric|min:0|max:99999999.99',
            'maximo' => 'nullable|numeric|min:0|max:99999999.99',
            'orden' => 'nullable|in:nombre,menor,mayor,nuevos',
            'disponibles' => 'nullable|boolean',
        ]);

        if (isset($filtros['minimo'], $filtros['maximo']) && $filtros['minimo'] > $filtros['maximo']) {
            return redirect()->route('productos.index')->withErrors(['maximo' => 'El precio máximo debe ser mayor o igual al mínimo.']);
        }

        $consulta = $this->productos();

        if (!empty($filtros['categoria'])) {
            $consulta->where('p.categoria_id', $filtros['categoria']);
        }

        // 1. Filtro exacto por subcategoría si viene en la URL
        if (!empty($filtros['subcategoria'])) {
            $sub = '%' . $filtros['subcategoria'] . '%';
            $consulta->where(function ($q) use ($sub) {
                $q->where('p.subcategoria', 'like', $sub)
                  ->orWhere('p.nombre', 'like', $sub)
                  ->orWhere('p.descripcion', 'like', $sub);
            });
        }

        // 2. Filtro por marcas seleccionadas (checkboxes)
        if ($request->filled('marcas')) {
            $marcas = array_filter((array) $request->input('marcas'));
            if (!empty($marcas)) {
                $consulta->where(function ($q) use ($marcas) {
                    foreach ($marcas as $marca) {
                        $q->orWhere('p.marca', 'like', '%' . $marca . '%');
                    }
                });
            }
        }

        // 3. Filtro por todos los atributos específicos seleccionados en el panel lateral
        $atributosUnicos = [
            $request->input('alimento_edad'),
            $request->input('tipo_comedero'),
            $request->input('rascador_material'),
            $request->input('ropa_sexo'),
            $request->input('ropa_talla'),
            $request->input('treats_sabor'),
        ];

        $atributosMultiples = [
            'snacks_sabores', 'snacks_texturas',
            'leches_tipos', 'leches_etapas', 'leches_presentaciones',
            'arena_aglom_aromas', 'arena_aglom_pesos', 'arena_aglom_granos',
            'arena_silice_aromas', 'arena_silice_presentaciones',
            'arena_bio_materiales', 'arena_bio_aromas',
            'areneros_tipos', 'areneros_tamanos',
            'camas_cueva_materiales', 'camas_cueva_formas', 'camas_cueva_colores',
            'camas_acolchadas_estilos', 'camas_acolchadas_tamanos', 'camas_acolchadas_colores',
            'hamacas_sujecion', 'hamacas_diseno', 'hamacas_peso',
            'mantas_tipos', 'mantas_tamanos', 'mantas_colores',
            'cepillos_tipos', 'cepillos_pelo',
            'shampoo_tipos', 'shampoo_beneficios',
            'cortaunas_tipos',
            'dental_formatos', 'dental_sabores',
            'canas_tipos', 'canas_caracteristicas',
            'pelotas_tipos', 'pelotas_caracteristicas',
            'ratones_tipos', 'ratones_caracteristicas',
            'tuneles_diseno', 'tuneles_material',
            'rascador_colores', 'rascador_tipos',
            'ropa_tipos',
        ];

        $valoresFiltroActivos = array_filter($atributosUnicos);
        foreach ($atributosMultiples as $campo) {
            if ($request->filled($campo)) {
                foreach ((array) $request->input($campo) as $val) {
                    if (!empty($val)) {
                        $valoresFiltroActivos[] = $val;
                    }
                }
            }
        }

        // Cada filtro marcado debe coincidir dentro de p.filtros o p.descripcion/nombre
        foreach ($valoresFiltroActivos as $valorFiltro) {
            $likeVal = '%' . $valorFiltro . '%';
            $consulta->where(function ($q) use ($likeVal) {
                $q->where('p.filtros', 'like', $likeVal)
                  ->orWhere('p.descripcion', 'like', $likeVal)
                  ->orWhere('p.nombre', 'like', $likeVal);
            });
        }

        // 4. Búsqueda manual por texto libre (cuando el usuario escribe en el buscador superior, sin subcategoría)
        if (!empty($filtros['buscar']) && empty($filtros['subcategoria']) && empty($valoresFiltroActivos) && !$request->filled('marcas')) {
            $palabras = array_filter(explode(' ', trim($filtros['buscar'])));
            foreach ($palabras as $palabra) {
                $texto = '%' . $palabra . '%';
                $consulta->where(function ($q) use ($texto) {
                    $q->where('p.nombre', 'like', $texto)
                      ->orWhere('p.marca', 'like', $texto)
                      ->orWhere('p.subcategoria', 'like', $texto)
                      ->orWhere('p.descripcion', 'like', $texto)
                      ->orWhere('p.sku', 'like', $texto);
                });
            }
        }

        $oferta = \App\Support\PrecioPromocional::consulta();
        $expr = \App\Support\PrecioPromocional::expresion($oferta);
        if (isset($filtros['minimo'])) {
            $consulta->whereRaw($expr . ' >= ?', [...$oferta->getBindings(), $filtros['minimo']]);
        }
        if (isset($filtros['maximo'])) {
            $consulta->whereRaw($expr . ' <= ?', [...$oferta->getBindings(), $filtros['maximo']]);
        }
        if (!empty($filtros['disponibles'])) {
            $consulta->where('i.stock_actual', '>', 0);
        }

        match ($filtros['orden'] ?? 'nombre') {
            'menor' => $consulta->orderBy('precio'),
            'mayor' => $consulta->orderByDesc('precio'),
            'nuevos' => $consulta->orderByDesc('p.id'),
            default => $consulta->orderBy('p.nombre'),
        };

        $productos = $consulta->orderBy('p.id')->paginate(12)->withQueryString();
        $categorias = Categoria::where('estado', true)->orderBy('nombre')->get();

        $precioMaximo = (float) (DB::table('productos as p')->join('categorias as c','c.id','=','p.categoria_id')->where('p.estado',true)->where('c.estado',true)->max('p.precio') ?? 0);
        $limitePrecio = max(1, ceil($precioMaximo), ceil((float)($filtros['minimo'] ?? 0)), ceil((float)($filtros['maximo'] ?? 0)));
        return view('productos.index', compact('productos', 'categorias', 'filtros', 'limitePrecio'));
    }

    public function show(int $producto)
    {
        $producto = $this->productos()->where('p.id', $producto)->firstOrFail();
        return view('productos.show', compact('producto'));
    }
}