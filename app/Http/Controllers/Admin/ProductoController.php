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
        return [
            'prefijosSku' => [
                'alimentos' => 'MIM-ALI',
                'juguetes' => 'MIM-JUG',
                'accesorios' => 'MIM-ACC',
                'camas' => 'MIM-CAM',
                'higiene' => 'MIM-HIG',
                'arenas sanitarias' => 'MIM-ARE',
                'arena' => 'MIM-ARE',
            ],
            'subcategoriasPorCategoria' => [
                'accesorios' => [
                    'Collares', 'Catnip', 'Comederos', 'Rascadores',
                    'Transportadores', 'Placas de identificación',
                    'Ropa para gatos', 'Treats para gatos',
                ],
                'alimentos' => [
                    'Alimento seco', 'Alimento húmedo', 'Snacks', 'Leches y fórmulas',
                ],
                'arenas sanitarias' => [
                    'Arena aglomerante', 'Arena de sílice', 'Arena biodegradable', 'Areneros y palas',
                ],
                'camas' => [
                    'Camas cueva', 'Camas acolchadas', 'Hamacas de ventana', 'Mantas',
                ],
                'higiene' => [
                    'Cepillos y peines', 'Shampoo y limpieza', 'Cortaúñas', 'Cuidado dental',
                ],
                'juguetes' => [
                    'Cañas y plumas', 'Pelotas interactivas', 'Ratones y peluches', 'Túneles',
                ],
            ],
            'marcasPorSubcategoria' => [
                'alimento seco' => ['Royal Canin', 'Pro Plan', "Hill's Science Diet", 'Brit Care', 'Equilibrio', 'Ricocat'],
                'alimento húmedo' => ['Royal Canin', 'Fancy Feast', 'Felix', 'Brit Care', 'Monge', 'Ricocat'],
                'snacks' => ['Churu', 'Temptations', 'Brit Care', 'Barker', 'Monge', 'Beaphar'],
                'leches y fórmulas' => ['PetAg', 'Royal Canin', 'Beaphar', 'Brit Care', 'Catit'],
                'arena aglomerante' => ['Clean Paws', 'Klin Kat', 'Sanicat', 'M-Pets', 'TK-Pet', 'Sepicat'],
                'arena de sílice' => ['M-Pets', 'Sanicat', 'Trixie', 'Klin Kat', 'Sepicat'],
                'arena biodegradable' => ['Catit', 'M-Pets', 'Cats Best', 'Tofu Cat', 'Sanicat'],
                'areneros y palas' => ['Catit', 'M-Pets', 'Trixie', 'PETKIT', 'Ferplast', 'Modkat'],
                'camas cueva' => ['Trixie', 'M-Pets', 'Ferplast', 'Leeby', 'Catit', 'Zolux', 'Hoopet', 'Accecan', 'K&H'],
                'camas acolchadas' => ['M-Pets', 'Trixie', 'Ferplast', 'Zeecat', 'PetSafe', 'K&H', 'Zolux', 'Leeby'],
                'hamacas de ventana' => ['K&H', 'Trixie', 'M-Pets', 'Catit', 'Hoopet', 'Accecan', 'Zolux'],
                'mantas' => ['Trixie', 'M-Pets', 'Ferplast', 'K&H', 'Leeby', 'Zolux'],
                'cepillos y peines' => ['FURminator', 'Trixie', 'M-Pets', 'Ferplast', 'Catit', 'Hartz', 'Bioline', 'Zolux'],
                'shampoo y limpieza' => ['TropiClean', 'Beaphar', 'Bioline', 'Trixie', 'M-Pets', 'Petys', 'Hartz', 'Earthbath'],
                'cortaúñas' => ['Trixie', 'M-Pets', 'Ferplast', 'Catit', 'Zolux', 'Hartz', 'Bioline'],
                'cuidado dental' => ['Virbac', 'TropiClean', 'Beaphar', 'Trixie', 'M-Pets', 'Bioline', 'Arm & Hammer'],
                'cañas y plumas' => ['KONG', 'Trixie', 'M-Pets', 'Catit', 'GiGwi', 'Hartz', 'Zolux', 'Petstages'],
                'pelotas interactivas' => ['GiGwi', 'Cheerble', 'Catit', 'KONG', 'Trixie', 'M-Pets', 'PetSafe', 'Ferplast'],
                'ratones y peluches' => ['KONG', 'Yeowww!', 'GiGwi', 'Trixie', 'M-Pets', 'Petstages', 'Hartz', 'Zolux'],
                'túneles' => ['Trixie', 'M-Pets', 'Catit', 'KONG', 'Ferplast', 'Hoopet', 'Zolux'],
                'collares' => ['Zeecat', 'Coastal', 'Gotoo', 'Mpets'],
                'catnip' => ['Yeowww!', 'X-treme', 'KONG', 'Beaphar', 'Trixie', 'Bioline', 'Qhali'],
                'comederos' => ['PETKIT', 'PetSafe', 'Trixie', 'Catit', 'M-Pets', 'Ferplast', 'Zolux'],
                'rascadores' => ['M-Pets', 'Trixie', 'Rascat', 'Catit', 'Hoopet', 'Accecan', 'Leeby'],
                'treats para gatos' => ['Churu', 'Brit Care', 'Monge', 'Barker', 'Tiki Cat', 'Beaphar'],
            ],
            'filtrosPorSubcategoria' => [
                'alimento seco' => [
                    'Por edad' => ['Adultos', 'Esterilizado', 'Gatitos', 'Senior'],
                ],
                'snacks' => [
                    'Por edad' => ['Adultos', 'Esterilizado', 'Gatitos', 'Senior'],
                    'Sabor' => ['Pollo', 'Atún', 'Salmón', 'Pescados y mariscos', 'Carne'],
                    'Textura' => ['Cremosos', 'Crocantes', 'Blandos', 'Naturales deshidratados'],
                ],
                'leches y fórmulas' => [
                    'Tipo de producto' => ['Sustituto lácteo', 'Leche deslactosada', 'Suplemento', 'Kits de lactancia'],
                    'Etapas de uso' => ['Recién nacidos', 'Madres gestantes y lactantes', 'Gatitos', 'Adultos'],
                    'Presentación' => ['En polvo', 'Líquida', 'Accesorios'],
                ],
                'arena aglomerante' => [
                    'Aroma' => ['Sin aroma', 'Lavanda', 'Talco / Bebé', 'Limón / Cítrico', 'Café'],
                    'Peso' => ['4 kg - 5 kg', '8 kg - 10 kg', '15 kg - 20 kg'],
                    'Tipo de grano' => ['Grano fino', 'Grano medio', 'Grano grueso / Bajo rastreo'],
                ],
                'arena de sílice' => [
                    'Aroma' => ['Sin aroma', 'Lavanda', 'Manzana', 'Bebé / Talco'],
                    'Presentación' => ['1.6 kg - 1.8 kg', '3.6 kg - 4 kg', '7.2 kg - 8 kg'],
                ],
                'arena biodegradable' => [
                    'Material base' => ['Tofu', 'Madera', 'Maíz', 'Guisante'],
                    'Aroma' => ['Natural / Sin aroma', 'Té verde', 'Melocotón', 'Lavanda', 'Carbón activado'],
                ],
                'areneros y palas' => [
                    'Tipo de producto' => ['Abierto', 'Cerrado', 'Automático', 'Palas', 'Tapetes', 'Filtros'],
                    'Tamaño' => ['Pequeño / Gatitos', 'Mediano / Estándar', 'Grande / XL'],
                ],
                'camas cueva' => [
                    'Material' => ['Felpa suave', 'Fieltro', 'Algodón / Tela', 'Ratán / Mimbre', 'Espuma viscoelástica'],
                    'Forma' => ['Iglú', 'Casita', 'Saco', 'Convertible'],
                    'Color' => ['Beige', 'Plomo', 'Marrón', 'Rosa', 'Azul', 'Turquesa', 'Negro', 'Blanco / Crema', 'Verde'],
                ],
                'camas acolchadas' => [
                    'Estilo' => ['Dona antiestrés', 'Rectangular', 'Con bordes', 'Elevada'],
                    'Tamaño' => ['Pequeño / S', 'Mediano / M', 'Grande / L'],
                    'Color' => ['Beige', 'Plomo', 'Marrón', 'Rosa', 'Azul', 'Turquesa', 'Negro', 'Blanco / Crema', 'Verde'],
                ],
                'hamacas de ventana' => [
                    'Tipo de sujeción' => ['Ventosas', 'Colgante', 'Pared'],
                    'Diseño' => ['Nivel simple', 'Doble nivel'],
                    'Soporte de peso' => ['Hasta 10 kg', 'Hasta 15 kg', 'Hasta 20 kg o más'],
                ],
                'mantas' => [
                    'Tipo' => ['Polar', 'Térmica', 'Impermeable'],
                    'Tamaño' => ['Pequeño', 'Mediano', 'Grande'],
                    'Color' => ['Beige', 'Plomo', 'Marrón', 'Rosa', 'Azul', 'Turquesa', 'Negro', 'Blanco / Crema', 'Verde'],
                ],
                'cepillos y peines' => [
                    'Tipo' => ['Carda', 'Deslanador', 'Peine antipulgas', 'Guante'],
                    'Tipo de pelo' => ['Pelo corto', 'Pelo largo'],
                ],
                'shampoo y limpieza' => [
                    'Tipo de producto' => ['Shampoo líquido', 'Baño en seco / espuma', 'Toallitas', 'Limpiador de oídos / ojos', 'Colonias'],
                    'Beneficio' => ['Piel sensible', 'Antipulgas', 'Gatitos'],
                ],
                'cortaúñas' => [
                    'Tipo' => ['Tijera', 'Alicate / guillotina', 'Lima eléctrica', 'Con tope de seguridad'],
                ],
                'cuidado dental' => [
                    'Formato' => ['Pasta dental', 'Cepillo / dedal', 'Aditivo para agua', 'Gel', 'Spray'],
                    'Sabor' => ['Pollo', 'Menta / Fresco', 'Salmón / Pescado', 'Carne', 'Sin sabor'],
                ],
                'cañas y plumas' => [
                    'Tipo' => ['Vara con plumas', 'Con peluche', 'Retráctil', 'Con ventosa'],
                    'Características' => ['Con catnip', 'Con cascabel', 'Repuestos'],
                ],
                'pelotas interactivas' => [
                    'Tipo' => ['Automática / eléctrica', 'Circuito de pistas', 'Dispensadora de premios', 'Simple'],
                    'Características' => ['Con luz LED', 'Con sonido', 'Recargable USB', 'Con catnip'],
                ],
                'ratones y peluches' => [
                    'Tipo' => ['Ratón', 'Peluche abrazable', 'Con cuerda / movimiento', 'Dental'],
                    'Características' => ['Con catnip', 'Con sonido', 'Matatabi'],
                ],
                'túneles' => [
                    'Diseño' => ['Recto', 'En T o Y', 'Múltiples salidas', 'Con cama'],
                    'Material' => ['Poliéster crujiente', 'Felpa', 'Fieltro'],
                ],
                'comederos' => [
                    'Tipo de comedero' => ['Alto y regulares', 'Automáticos', 'Comederos dobles', 'De ABS', 'De acero'],
                ],
                'rascadores' => [
                    'Material' => ['De cartón', 'De madera y sisal'],
                    'Color' => ['Amarillo', 'Azul', 'Beige', 'Plomo', 'Marrón', 'Turquesa', 'Negro', 'Rojo', 'Verde'],
                    'Por tipo' => ['Cama rascador', 'Circulares', 'Con casa', 'Con hamaca', 'Con juguete', 'Con poste de sisal', 'Horizontales', 'Para pared', 'SkyWalk', 'Verticales'],
                ],
                'ropa para gatos' => [
                    'Por sexo' => ['Hembra', 'Macho'],
                    'Por tipo' => ['Accesorios', 'Bandanas', 'Camisas', 'Chalecos', 'Chompa', 'Deportivo', 'Faja post quirúrgica', 'Navidad', 'Polera', 'Polos', 'Tejidos', 'Vestidos'],
                    'Por talla' => ['Large', 'Medium', 'Small', 'XLarge', 'xs', 'XXLarge'],
                ],
                'treats para gatos' => [
                    'Por sabor' => ['Conejo', 'Cordero', 'Jabalí', 'Langostinos', 'Pato', 'Pavo', 'Pescado', 'Pollo', 'Res', 'Venado'],
                ],
            ],
        ];
    }

    private function obtenerSiguientesSkusPorPrefijo(): array
    {
        $prefijos = ['MIM-ALI', 'MIM-JUG', 'MIM-ACC', 'MIM-CAM', 'MIM-HIG', 'MIM-ARE'];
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
        $datos = $request->validate([
            'categoria_id' => ['required', Rule::exists('categorias', 'id')->where(fn($q) => $q->where(fn($q) => $q->where('estado', true)->orWhere('id', $producto->categoria_id)))],
            'subcategoria' => 'required|string|max:100',
            'sku' => ['required', 'string', 'max:50', Rule::unique('productos', 'sku')->ignore($producto->id)],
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

        $datos['sku'] = mb_strtoupper(trim($datos['sku']));

        $filtrosLimpios = [];
        if (!empty($datos['filtros'])) {
            foreach ($datos['filtros'] as $grupo => $valores) {
                $vals = array_values(array_filter($valores));
                if (!empty($vals)) {
                    $filtrosLimpios[$grupo] = $vals;
                }
            }
        }
        $datos['filtros'] = $filtrosLimpios;

        $etiquetasBusqueda = array_unique(array_filter([
            $datos['subcategoria'],
            $datos['marca'] ?? null,
            ...collect($filtrosLimpios)->flatten()->all(),
        ]));

        $descBase = preg_replace('/\n?\[Filtros:.*?\]$/s', '', $datos['descripcion'] ?? '');
        if (!empty($etiquetasBusqueda)) {
            $datos['descripcion'] = trim($descBase . "\n[Filtros: " . implode(', ', $etiquetasBusqueda) . ']');
        }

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