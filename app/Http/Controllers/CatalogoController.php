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

        // Los valores permitidos provienen del CRUD de filtros.
        $sub = mb_strtolower(trim($filtros['subcategoria'] ?? ''));
        $campos = [
            'alimento_edad'=>['Por edad',['alimento seco','snacks']],
            'tipo_comedero'=>['Tipo de comedero',['comederos']],
            'rascador_material'=>['Material',['rascadores']],
            'ropa_sexo'=>['Por sexo',['ropa para gatos']], 'ropa_talla'=>['Por talla',['ropa para gatos']],
            'treats_sabor'=>['Por sabor',['treats para gatos']],
            'snacks_sabores'=>['Sabor',['snacks']], 'snacks_texturas'=>['Textura',['snacks']],
            'leches_tipos'=>['Tipo de producto',['leches y fórmulas']], 'leches_etapas'=>['Etapas de uso',['leches y fórmulas']], 'leches_presentaciones'=>['Presentación',['leches y fórmulas']],
            'arena_aglom_aromas'=>['Aroma',['arena aglomerante']], 'arena_aglom_pesos'=>['Peso',['arena aglomerante']], 'arena_aglom_granos'=>['Tipo de grano',['arena aglomerante']],
            'arena_silice_aromas'=>['Aroma',['arena de sílice']], 'arena_silice_presentaciones'=>['Presentación',['arena de sílice']],
            'arena_bio_materiales'=>['Material base',['arena biodegradable']], 'arena_bio_aromas'=>['Aroma',['arena biodegradable']],
            'areneros_tipos'=>['Tipo de producto',['areneros y palas']], 'areneros_tamanos'=>['Tamaño',['areneros y palas']],
            'camas_cueva_materiales'=>['Material',['camas cueva']], 'camas_cueva_formas'=>['Forma',['camas cueva']], 'camas_cueva_colores'=>['Color',['camas cueva']],
            'camas_acolchadas_estilos'=>['Estilo',['camas acolchadas']], 'camas_acolchadas_tamanos'=>['Tamaño',['camas acolchadas']], 'camas_acolchadas_colores'=>['Color',['camas acolchadas']],
            'hamacas_sujecion'=>['Tipo de sujeción',['hamacas de ventana']], 'hamacas_diseno'=>['Diseño',['hamacas de ventana']], 'hamacas_peso'=>['Soporte de peso',['hamacas de ventana']],
            'mantas_tipos'=>['Tipo',['mantas']], 'mantas_tamanos'=>['Tamaño',['mantas']], 'mantas_colores'=>['Color',['mantas']],
            'cepillos_tipos'=>['Tipo',['cepillos y peines']], 'cepillos_pelo'=>['Tipo de pelo',['cepillos y peines']],
            'shampoo_tipos'=>['Tipo de producto',['shampoo y limpieza']], 'shampoo_beneficios'=>['Beneficio',['shampoo y limpieza']],
            'cortaunas_tipos'=>['Tipo',['cortaúñas']], 'dental_formatos'=>['Formato',['cuidado dental']], 'dental_sabores'=>['Sabor',['cuidado dental']],
            'canas_tipos'=>['Tipo',['cañas y plumas']], 'canas_caracteristicas'=>['Características',['cañas y plumas']],
            'pelotas_tipos'=>['Tipo',['pelotas interactivas']], 'pelotas_caracteristicas'=>['Características',['pelotas interactivas']],
            'ratones_tipos'=>['Tipo',['ratones y peluches']], 'ratones_caracteristicas'=>['Características',['ratones y peluches']],
            'tuneles_diseno'=>['Diseño',['túneles']], 'tuneles_material'=>['Material',['túneles']],
            'rascador_colores'=>['Color',['rascadores']], 'rascador_tipos'=>['Por tipo',['rascadores']], 'ropa_tipos'=>['Por tipo',['ropa para gatos']],
        ];
        $valoresFiltroActivos = [];
        $opciones = \App\Support\CatalogoConfig::opciones()['filtrosPorSubcategoria'];
        foreach ($campos as $campo => [$grupo,$subcategorias]) {
            if (!$request->filled($campo)) continue;
            $permitidos = $opciones[$sub][$grupo] ?? [];
            $seleccion = array_map('mb_strtolower', (array)$request->input($campo));
            $valores = array_values(array_filter($permitidos, fn($valor) => in_array(mb_strtolower($valor),$seleccion,true)));
            if (!in_array($sub,$subcategorias,true) || count($valores) !== count(array_unique($seleccion))) {
                return redirect()->route('productos.index', $request->only('categoria','subcategoria'))->withErrors(['filtros'=>'Un filtro ya no está disponible. Selecciona nuevamente.']);
            }
            if (!$valores) continue;
            $valoresFiltroActivos = array_merge($valoresFiltroActivos,$valores);
            // OR entre opciones del mismo grupo, AND entre grupos distintos.
            $consulta->whereRaw('LOWER(p.subcategoria) = ?', [$sub]);
            $consulta->where(function($q) use ($grupo,$valores) {
                foreach ($valores as $valor) $q->orWhereJsonContains('p.filtros->'.$grupo,$valor);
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
        return view('productos.index', compact('productos', 'categorias', 'filtros', 'limitePrecio', 'opciones'));
    }

    public function show(int $producto)
    {
        $producto = $this->productos()->where('p.id', $producto)->firstOrFail();
        return view('productos.show', compact('producto'));
    }
}