<?php

namespace App\Support;

class CatalogoConfig
{
    public static function predeterminadas(): array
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
                'arenas' => 'MIM-ARE',
            ],
            'subcategoriasPorCategoria' => [
                'accesorios' => [
                    'Collares', 'Catnip', 'Comederos', 'Bebederos', 'Rascadores',
                    'Transportadores', 'Placas de identificación',
                    'Ropa para gatos', 'Treats para gatos',
                ],
                'alimentos' => [
                    'Alimento seco', 'Alimento húmedo', 'Snacks', 'Leches y fórmulas',
                ],
                'arenas sanitarias' => [
                    'Arena aglomerante', 'Arena de sílice', 'Arena biodegradable', 'Areneros y palas',
                ],
                'arena' => ['Arena aglomerante', 'Arena de sílice', 'Arena biodegradable', 'Areneros y palas'],
                'arenas' => ['Arena aglomerante', 'Arena de sílice', 'Arena biodegradable', 'Areneros y palas'],
                'camas' => [
                    'Camas cueva', 'Camas acolchadas', 'Hamacas de ventana', 'Mantas',
                ],
                'higiene' => [
                    'Cepillos y peines', 'Shampoo y limpieza', 'Cortaúñas', 'Cuidado dental', 'Areneros y palas',
                ],
                'juguetes' => [
                    'Cañas y plumas', 'Pelotas interactivas', 'Ratones y peluches', 'Túneles', 'Rascadores',
                ],
            ],
            'marcasPorSubcategoria' => [
                'alimento seco' => ['Royal Canin', 'Pro Plan', "Hill's Science Diet", 'Brit Care', 'Equilibrio', 'Ricocat'],
                'alimento húmedo' => ['Royal Canin', 'Fancy Feast', 'Felix', 'Brit Care', 'Monge', 'Ricocat'],
                'snacks' => ['Churu', 'Temptations', 'Brit Care', 'Barker', 'Monge', 'Beaphar'],
                'leches y fórmulas' => ['PetAg', 'Royal Canin', 'Beaphar', 'Brit Care', 'Catit'],
                'arena aglomerante' => ['MIMISHI'],
                'arena de sílice' => ['MIMISHI'],
                'arena biodegradable' => ['MIMISHI'],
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

    public static function opciones(): array
    {
        $config = self::predeterminadas();
        $config['filtrosPorSubcategoria'] = [];
        foreach (\App\Models\Filtro::where('activo', true)->orderBy('id')->get() as $filtro) {
            $config['filtrosPorSubcategoria'][$filtro->subcategoria][$filtro->grupo][] = $filtro->valor;
        }
        return $config;
    }

    public static function subcategorias(string $categoria): array
    {
        $nombre = mb_strtolower(trim($categoria));
        return array_values(array_unique([... (self::predeterminadas()['subcategoriasPorCategoria'][$nombre] ?? []), 'General']));
    }

    public static function arenaExclusiva(string $categoria, string $subcategoria): bool
    {
        $cat = mb_strtolower(trim($categoria));
        $sub = mb_strtolower(trim($subcategoria));
        return in_array($cat, ['arena', 'arenas', 'arenas sanitarias'], true) && $sub !== 'areneros y palas';
    }
}
