@extends('layouts.app')
@section('title', 'Catálogo de productos | MIMISHI')

@section('content')
@php
    $categoriaActual = null;
    if (!empty($filtros['categoria']) && isset($categorias)) {
        $categoriaActual = $categorias->firstWhere('id', (int) $filtros['categoria']);
    }

    $catNombreLower = $categoriaActual ? mb_strtolower(trim($categoriaActual->nombre)) : '';

    $minDefault = 5;
    $maxDefault = 100;
    $minActual = (isset($filtros['minimo']) && $filtros['minimo'] !== '') ? (float) $filtros['minimo'] : $minDefault;
    $maxActual = (isset($filtros['maximo']) && $filtros['maximo'] !== '') ? (float) $filtros['maximo'] : $maxDefault;

    // Subcategorías separadas por cada categoría principal
    $subcategoriasPorCategoria = [
        'accesorios' => [
            'Collares',
            'Catnip',
            'Comederos',
            'Rascadores',
            'Transportadores',
            'Placas de identificación',
            'Ropa para gatos',
            'Treats para gatos',
        ],
        'alimentos' => [
            'Alimento seco',
            'Alimento húmedo',
            'Snacks',
            'Leches y fórmulas',
        ],
        'arenas sanitarias' => [
            'Arena aglomerante',
            'Arena de sílice',
            'Arena biodegradable',
            'Areneros y palas',
        ],
        'camas' => [
            'Camas cueva',
            'Camas acolchadas',
            'Hamacas de ventana',
            'Mantas',
        ],
        'higiene' => [
            'Cepillos y peines',
            'Shampoo y limpieza',
            'Cortaúñas',
            'Cuidado dental',
        ],
        'juguetes' => [
            'Cañas y plumas',
            'Pelotas interactivas',
            'Ratones y peluches',
            'Túneles',
        ],
    ];

    // Solo carga las subcategorías correspondientes a la categoría seleccionada
    $subcategoriasOpciones = $subcategoriasPorCategoria[$catNombreLower]
        ?? ($catNombreLower === '' ? $subcategoriasPorCategoria['accesorios'] : []);

    // Opciones de "Por edad" para Alimento seco y Snacks
    $alimentosEdadesOpciones = [
        'Adultos',
        'Esterilizado',
        'Gatitos',
        'Senior',
    ];

    // Opciones exclusivas para Snacks (Sabor y Textura desplegables con flechita)
    $snacksSaboresOpciones = [
        'Pollo',
        'Atún',
        'Salmón',
        'Pescados y mariscos',
        'Carne',
    ];

    $snacksTexturasOpciones = [
        'Cremosos',
        'Crocantes',
        'Blandos',
        'Naturales deshidratados',
    ];

    // Opciones exclusivas para Leches y fórmulas
    $lechesTiposProductoOpciones = [
        'Sustituto lácteo',
        'Leche deslactosada',
        'Suplemento',
        'Kits de lactancia',
    ];

    $lechesEtapasUsoOpciones = [
        'Recién nacidos',
        'Madres gestantes y lactantes',
        'Gatitos',
        'Adultos',
    ];

    $lechesPresentacionesOpciones = [
        'En polvo',
        'Líquida',
        'Accesorios',
    ];

    // Opciones exclusivas para Arenas Sanitarias
    $arenaAglomeranteAromasOpciones = [
        'Sin aroma',
        'Lavanda',
        'Talco / Bebé',
        'Limón / Cítrico',
        'Café',
    ];

    $arenaAglomerantePesosOpciones = [
        '4 kg - 5 kg',
        '8 kg - 10 kg',
        '15 kg - 20 kg',
    ];

    $arenaAglomeranteGranosOpciones = [
        'Grano fino',
        'Grano medio',
        'Grano grueso / Bajo rastreo',
    ];

    $arenaSiliceAromasOpciones = [
        'Sin aroma',
        'Lavanda',
        'Manzana',
        'Bebé / Talco',
    ];

    $arenaSilicePresentacionesOpciones = [
        '1.6 kg - 1.8 kg',
        '3.6 kg - 4 kg',
        '7.2 kg - 8 kg',
    ];

    $arenaBiodegradableMaterialesOpciones = [
        'Tofu',
        'Madera',
        'Maíz',
        'Guisante',
    ];

    $arenaBiodegradableAromasOpciones = [
        'Natural / Sin aroma',
        'Té verde',
        'Melocotón',
        'Lavanda',
        'Carbón activado',
    ];

    $arenerosTiposProductoOpciones = [
        'Abierto',
        'Cerrado',
        'Automático',
        'Palas',
        'Tapetes',
        'Filtros',
    ];

    $arenerosTamanosOpciones = [
        'Pequeño / Gatitos',
        'Mediano / Estándar',
        'Grande / XL',
    ];

    // Opciones exclusivas para Camas
    $camasCuevaMaterialesOpciones = [
        'Felpa suave',
        'Fieltro',
        'Algodón / Tela',
        'Ratán / Mimbre',
        'Espuma viscoelástica',
    ];

    $camasCuevaFormasOpciones = [
        'Iglú',
        'Casita',
        'Saco',
        'Convertible',
    ];

    $camasAcolchadasEstilosOpciones = [
        'Dona antiestrés',
        'Rectangular',
        'Con bordes',
        'Elevada',
    ];

    $camasAcolchadasTamanosOpciones = [
        'Pequeño / S',
        'Mediano / M',
        'Grande / L',
    ];

    $hamacasSujecionOpciones = [
        'Ventosas',
        'Colgante',
        'Pared',
    ];

    $hamacasDisenoOpciones = [
        'Nivel simple',
        'Doble nivel',
    ];

    $hamacasPesoOpciones = [
        'Hasta 10 kg',
        'Hasta 15 kg',
        'Hasta 20 kg o más',
    ];

    $mantasTiposOpciones = [
        'Polar',
        'Térmica',
        'Impermeable',
    ];

    $mantasTamanosOpciones = [
        'Pequeño',
        'Mediano',
        'Grande',
    ];

    $camasColoresOpciones = [
        ['nombre' => 'Beige', 'hex' => '#d6c684'],
        ['nombre' => 'Plomo', 'hex' => '#7a7a7a'],
        ['nombre' => 'Marrón', 'hex' => '#7a4909'],
        ['nombre' => 'Rosa', 'hex' => '#f2a2b8'],
        ['nombre' => 'Azul', 'hex' => '#2b7bbb'],
        ['nombre' => 'Turquesa', 'hex' => '#36b59f'],
        ['nombre' => 'Negro', 'hex' => '#000000'],
        ['nombre' => 'Blanco / Crema', 'hex' => '#f4f1ea'],
        ['nombre' => 'Verde', 'hex' => '#7ed33b'],
    ];

    // Opciones exclusivas para Higiene
    $cepillosTiposOpciones = [
        'Carda',
        'Deslanador',
        'Peine antipulgas',
        'Guante',
    ];

    $cepillosPeloOpciones = [
        'Pelo corto',
        'Pelo largo',
    ];

    $shampooTiposOpciones = [
        'Shampoo líquido',
        'Baño en seco / espuma',
        'Toallitas',
        'Limpiador de oídos / ojos',
        'Colonias',
    ];

    $shampooBeneficiosOpciones = [
        'Piel sensible',
        'Antipulgas',
        'Gatitos',
    ];

    $cortaunasTiposOpciones = [
        'Tijera',
        'Alicate / guillotina',
        'Lima eléctrica',
        'Con tope de seguridad',
    ];

    $dentalFormatosOpciones = [
        'Pasta dental',
        'Cepillo / dedal',
        'Aditivo para agua',
        'Gel',
        'Spray',
    ];

    $dentalSaboresOpciones = [
        'Pollo',
        'Menta / Fresco',
        'Salmón / Pescado',
        'Carne',
        'Sin sabor',
    ];

    // Opciones exclusivas para Juguetes
    $canasTiposOpciones = [
        'Vara con plumas',
        'Con peluche',
        'Retráctil',
        'Con ventosa',
    ];

    $canasCaracteristicasOpciones = [
        'Con catnip',
        'Con cascabel',
        'Repuestos',
    ];

    $pelotasTiposOpciones = [
        'Automática / eléctrica',
        'Circuito de pistas',
        'Dispensadora de premios',
        'Simple',
    ];

    $pelotasCaracteristicasOpciones = [
        'Con luz LED',
        'Con sonido',
        'Recargable USB',
        'Con catnip',
    ];

    $ratonesTiposOpciones = [
        'Ratón',
        'Peluche abrazable',
        'Con cuerda / movimiento',
        'Dental',
    ];

    $ratonesCaracteristicasOpciones = [
        'Con catnip',
        'Con sonido',
        'Matatabi',
    ];

    $tunelesDisenoOpciones = [
        'Recto',
        'En T o Y',
        'Múltiples salidas',
        'Con cama',
    ];

    $tunelesMaterialOpciones = [
        'Poliéster crujiente',
        'Felpa',
        'Fieltro',
    ];

    // Marcas por subcategoría con espacio reservado para logos futuros
    $marcasPorSubcategoria = [
        'alimento seco' => [
            ['nombre' => 'Royal Canin', 'slug' => 'royal-canin', 'logo' => 'images/marcas/royal-canin.png', 'sigla' => 'RC'],
            ['nombre' => 'Pro Plan', 'slug' => 'pro-plan', 'logo' => 'images/marcas/pro-plan.png', 'sigla' => 'PP'],
            ['nombre' => "Hill's Science Diet", 'slug' => 'hills-science-diet', 'logo' => 'images/marcas/hills.png', 'sigla' => 'HS'],
            ['nombre' => 'Brit Care', 'slug' => 'brit-care', 'logo' => 'images/marcas/brit-care.png', 'sigla' => 'BC'],
            ['nombre' => 'Equilibrio', 'slug' => 'equilibrio', 'logo' => 'images/marcas/equilibrio.png', 'sigla' => 'EQ'],
            ['nombre' => 'Ricocat', 'slug' => 'ricocat', 'logo' => 'images/marcas/ricocat.png', 'sigla' => 'RI'],
        ],
        'alimento húmedo' => [
            ['nombre' => 'Royal Canin', 'slug' => 'royal-canin', 'logo' => 'images/marcas/royal-canin.png', 'sigla' => 'RC'],
            ['nombre' => 'Fancy Feast', 'slug' => 'fancy-feast', 'logo' => 'images/marcas/fancy-feast.png', 'sigla' => 'FF'],
            ['nombre' => 'Felix', 'slug' => 'felix', 'logo' => 'images/marcas/felix.png', 'sigla' => 'FX'],
            ['nombre' => 'Brit Care', 'slug' => 'brit-care', 'logo' => 'images/marcas/brit-care.png', 'sigla' => 'BC'],
            ['nombre' => 'Monge', 'slug' => 'monge', 'logo' => 'images/marcas/monge.png', 'sigla' => 'MG'],
            ['nombre' => 'Ricocat', 'slug' => 'ricocat', 'logo' => 'images/marcas/ricocat.png', 'sigla' => 'RI'],
        ],
        'snacks' => [
            ['nombre' => 'Churu', 'slug' => 'churu', 'logo' => 'images/marcas/churu.png', 'sigla' => 'CH'],
            ['nombre' => 'Temptations', 'slug' => 'temptations', 'logo' => 'images/marcas/temptations.png', 'sigla' => 'TM'],
            ['nombre' => 'Brit Care', 'slug' => 'brit-care', 'logo' => 'images/marcas/brit-care.png', 'sigla' => 'BC'],
            ['nombre' => 'Barker', 'slug' => 'barker', 'logo' => 'images/marcas/barker.png', 'sigla' => 'BK'],
            ['nombre' => 'Monge', 'slug' => 'monge', 'logo' => 'images/marcas/monge.png', 'sigla' => 'MG'],
            ['nombre' => 'Beaphar', 'slug' => 'beaphar', 'logo' => 'images/marcas/beaphar.png', 'sigla' => 'BP'],
        ],
        'leches y fórmulas' => [
            ['nombre' => 'PetAg', 'slug' => 'petag', 'logo' => 'images/marcas/petag.png', 'sigla' => 'PA'],
            ['nombre' => 'Royal Canin', 'slug' => 'royal-canin', 'logo' => 'images/marcas/royal-canin.png', 'sigla' => 'RC'],
            ['nombre' => 'Beaphar', 'slug' => 'beaphar', 'logo' => 'images/marcas/beaphar.png', 'sigla' => 'BP'],
            ['nombre' => 'Brit Care', 'slug' => 'brit-care', 'logo' => 'images/marcas/brit-care.png', 'sigla' => 'BC'],
            ['nombre' => 'Catit', 'slug' => 'catit', 'logo' => 'images/marcas/catit.png', 'sigla' => 'CT'],
        ],
        'arena aglomerante' => [
            ['nombre' => 'Clean Paws', 'slug' => 'clean-paws', 'logo' => 'images/marcas/clean-paws.png', 'sigla' => 'CP'],
            ['nombre' => 'Klin Kat', 'slug' => 'klin-kat', 'logo' => 'images/marcas/klin-kat.png', 'sigla' => 'KK'],
            ['nombre' => 'Sanicat', 'slug' => 'sanicat', 'logo' => 'images/marcas/sanicat.png', 'sigla' => 'SC'],
            ['nombre' => 'M-Pets', 'slug' => 'm-pets', 'logo' => 'images/marcas/m-pets.png', 'sigla' => 'MP'],
            ['nombre' => 'TK-Pet', 'slug' => 'tk-pet', 'logo' => 'images/marcas/tk-pet.png', 'sigla' => 'TK'],
            ['nombre' => 'Sepicat', 'slug' => 'sepicat', 'logo' => 'images/marcas/sepicat.png', 'sigla' => 'SP'],
        ],
        'arena de sílice' => [
            ['nombre' => 'M-Pets', 'slug' => 'm-pets', 'logo' => 'images/marcas/m-pets.png', 'sigla' => 'MP'],
            ['nombre' => 'Sanicat', 'slug' => 'sanicat', 'logo' => 'images/marcas/sanicat.png', 'sigla' => 'SC'],
            ['nombre' => 'Trixie', 'slug' => 'trixie', 'logo' => 'images/marcas/trixie.png', 'sigla' => 'TX'],
            ['nombre' => 'Klin Kat', 'slug' => 'klin-kat', 'logo' => 'images/marcas/klin-kat.png', 'sigla' => 'KK'],
            ['nombre' => 'Sepicat', 'slug' => 'sepicat', 'logo' => 'images/marcas/sepicat.png', 'sigla' => 'SP'],
        ],
        'arena biodegradable' => [
            ['nombre' => 'Catit', 'slug' => 'catit', 'logo' => 'images/marcas/catit.png', 'sigla' => 'CT'],
            ['nombre' => 'M-Pets', 'slug' => 'm-pets', 'logo' => 'images/marcas/m-pets.png', 'sigla' => 'MP'],
            ['nombre' => 'Cat’s Best', 'buscar' => 'Cats Best', 'slug' => 'cats-best', 'logo' => 'images/marcas/cats-best.png', 'sigla' => 'CB'],
            ['nombre' => 'Tofu Cat', 'slug' => 'tofu-cat', 'logo' => 'images/marcas/tofu-cat.png', 'sigla' => 'TC'],
            ['nombre' => 'Sanicat', 'slug' => 'sanicat', 'logo' => 'images/marcas/sanicat.png', 'sigla' => 'SC'],
        ],
        'areneros y palas' => [
            ['nombre' => 'Catit', 'slug' => 'catit', 'logo' => 'images/marcas/catit.png', 'sigla' => 'CT'],
            ['nombre' => 'M-Pets', 'slug' => 'm-pets', 'logo' => 'images/marcas/m-pets.png', 'sigla' => 'MP'],
            ['nombre' => 'Trixie', 'slug' => 'trixie', 'logo' => 'images/marcas/trixie.png', 'sigla' => 'TX'],
            ['nombre' => 'PETKIT', 'slug' => 'petkit', 'logo' => 'images/marcas/petkit.png', 'sigla' => 'PK'],
            ['nombre' => 'Ferplast', 'slug' => 'ferplast', 'logo' => 'images/marcas/ferplast.png', 'sigla' => 'FP'],
            ['nombre' => 'Modkat', 'slug' => 'modkat', 'logo' => 'images/marcas/modkat.png', 'sigla' => 'MK'],
        ],
        'camas cueva' => [
            ['nombre' => 'Trixie', 'slug' => 'trixie', 'logo' => 'images/marcas/trixie.png', 'sigla' => 'TX'],
            ['nombre' => 'M-Pets', 'slug' => 'm-pets', 'logo' => 'images/marcas/m-pets.png', 'sigla' => 'MP'],
            ['nombre' => 'Ferplast', 'slug' => 'ferplast', 'logo' => 'images/marcas/ferplast.png', 'sigla' => 'FP'],
            ['nombre' => 'Leeby', 'slug' => 'leeby', 'logo' => 'images/marcas/leeby.png', 'sigla' => 'LB'],
            ['nombre' => 'Catit', 'slug' => 'catit', 'logo' => 'images/marcas/catit.png', 'sigla' => 'CT'],
            ['nombre' => 'Zolux', 'slug' => 'zolux', 'logo' => 'images/marcas/zolux.png', 'sigla' => 'ZX'],
            ['nombre' => 'Hoopet', 'slug' => 'hoopet', 'logo' => 'images/marcas/hoopet.png', 'sigla' => 'HP'],
            ['nombre' => 'Accecan', 'slug' => 'accecan', 'logo' => 'images/marcas/accecan.png', 'sigla' => 'AC'],
            ['nombre' => 'K&H Pet Products', 'buscar' => 'K&H', 'slug' => 'kh-pet-products', 'logo' => 'images/marcas/kh.png', 'sigla' => 'KH'],
        ],
        'camas acolchadas' => [
            ['nombre' => 'M-Pets', 'slug' => 'm-pets', 'logo' => 'images/marcas/m-pets.png', 'sigla' => 'MP'],
            ['nombre' => 'Trixie', 'slug' => 'trixie', 'logo' => 'images/marcas/trixie.png', 'sigla' => 'TX'],
            ['nombre' => 'Ferplast', 'slug' => 'ferplast', 'logo' => 'images/marcas/ferplast.png', 'sigla' => 'FP'],
            ['nombre' => 'Zee.Cat', 'buscar' => 'Zeecat', 'slug' => 'zeecat', 'logo' => 'images/marcas/zeecat.png', 'sigla' => 'ZC'],
            ['nombre' => 'PetSafe', 'slug' => 'petsafe', 'logo' => 'images/marcas/petsafe.png', 'sigla' => 'PS'],
            ['nombre' => 'K&H Pet Products', 'buscar' => 'K&H', 'slug' => 'kh-pet-products', 'logo' => 'images/marcas/kh.png', 'sigla' => 'KH'],
            ['nombre' => 'Zolux', 'slug' => 'zolux', 'logo' => 'images/marcas/zolux.png', 'sigla' => 'ZX'],
            ['nombre' => 'Leeby', 'slug' => 'leeby', 'logo' => 'images/marcas/leeby.png', 'sigla' => 'LB'],
        ],
        'hamacas de ventana' => [
            ['nombre' => 'K&H Pet Products', 'buscar' => 'K&H', 'slug' => 'kh-pet-products', 'logo' => 'images/marcas/kh.png', 'sigla' => 'KH'],
            ['nombre' => 'Trixie', 'slug' => 'trixie', 'logo' => 'images/marcas/trixie.png', 'sigla' => 'TX'],
            ['nombre' => 'M-Pets', 'slug' => 'm-pets', 'logo' => 'images/marcas/m-pets.png', 'sigla' => 'MP'],
            ['nombre' => 'Catit', 'slug' => 'catit', 'logo' => 'images/marcas/catit.png', 'sigla' => 'CT'],
            ['nombre' => 'Hoopet', 'slug' => 'hoopet', 'logo' => 'images/marcas/hoopet.png', 'sigla' => 'HP'],
            ['nombre' => 'Accecan', 'slug' => 'accecan', 'logo' => 'images/marcas/accecan.png', 'sigla' => 'AC'],
            ['nombre' => 'Zolux', 'slug' => 'zolux', 'logo' => 'images/marcas/zolux.png', 'sigla' => 'ZX'],
        ],
        'mantas' => [
            ['nombre' => 'Trixie', 'slug' => 'trixie', 'logo' => 'images/marcas/trixie.png', 'sigla' => 'TX'],
            ['nombre' => 'M-Pets', 'slug' => 'm-pets', 'logo' => 'images/marcas/m-pets.png', 'sigla' => 'MP'],
            ['nombre' => 'Ferplast', 'slug' => 'ferplast', 'logo' => 'images/marcas/ferplast.png', 'sigla' => 'FP'],
            ['nombre' => 'K&H Pet Products', 'buscar' => 'K&H', 'slug' => 'kh-pet-products', 'logo' => 'images/marcas/kh.png', 'sigla' => 'KH'],
            ['nombre' => 'Leeby', 'slug' => 'leeby', 'logo' => 'images/marcas/leeby.png', 'sigla' => 'LB'],
            ['nombre' => 'Zolux', 'slug' => 'zolux', 'logo' => 'images/marcas/zolux.png', 'sigla' => 'ZX'],
        ],
        'cepillos y peines' => [
            ['nombre' => 'FURminator', 'slug' => 'furminator', 'logo' => 'images/marcas/furminator.png', 'sigla' => 'FM'],
            ['nombre' => 'Trixie', 'slug' => 'trixie', 'logo' => 'images/marcas/trixie.png', 'sigla' => 'TX'],
            ['nombre' => 'M-Pets', 'slug' => 'm-pets', 'logo' => 'images/marcas/m-pets.png', 'sigla' => 'MP'],
            ['nombre' => 'Ferplast', 'slug' => 'ferplast', 'logo' => 'images/marcas/ferplast.png', 'sigla' => 'FP'],
            ['nombre' => 'Catit', 'slug' => 'catit', 'logo' => 'images/marcas/catit.png', 'sigla' => 'CT'],
            ['nombre' => 'Hartz', 'slug' => 'hartz', 'logo' => 'images/marcas/hartz.png', 'sigla' => 'HZ'],
            ['nombre' => 'Bioline', 'slug' => 'bioline', 'logo' => 'images/marcas/bioline.png', 'sigla' => 'BL'],
            ['nombre' => 'Zolux', 'slug' => 'zolux', 'logo' => 'images/marcas/zolux.png', 'sigla' => 'ZX'],
        ],
        'shampoo y limpieza' => [
            ['nombre' => 'TropiClean', 'slug' => 'tropiclean', 'logo' => 'images/marcas/tropiclean.png', 'sigla' => 'TC'],
            ['nombre' => 'Beaphar', 'slug' => 'beaphar', 'logo' => 'images/marcas/beaphar.png', 'sigla' => 'BP'],
            ['nombre' => 'Bioline', 'slug' => 'bioline', 'logo' => 'images/marcas/bioline.png', 'sigla' => 'BL'],
            ['nombre' => 'Trixie', 'slug' => 'trixie', 'logo' => 'images/marcas/trixie.png', 'sigla' => 'TX'],
            ['nombre' => 'M-Pets', 'slug' => 'm-pets', 'logo' => 'images/marcas/m-pets.png', 'sigla' => 'MP'],
            ['nombre' => 'Petys', 'slug' => 'petys', 'logo' => 'images/marcas/petys.png', 'sigla' => 'PT'],
            ['nombre' => 'Hartz', 'slug' => 'hartz', 'logo' => 'images/marcas/hartz.png', 'sigla' => 'HZ'],
            ['nombre' => 'Earthbath', 'slug' => 'earthbath', 'logo' => 'images/marcas/earthbath.png', 'sigla' => 'EB'],
        ],
        'cortaúñas' => [
            ['nombre' => 'Trixie', 'slug' => 'trixie', 'logo' => 'images/marcas/trixie.png', 'sigla' => 'TX'],
            ['nombre' => 'M-Pets', 'slug' => 'm-pets', 'logo' => 'images/marcas/m-pets.png', 'sigla' => 'MP'],
            ['nombre' => 'Ferplast', 'slug' => 'ferplast', 'logo' => 'images/marcas/ferplast.png', 'sigla' => 'FP'],
            ['nombre' => 'Catit', 'slug' => 'catit', 'logo' => 'images/marcas/catit.png', 'sigla' => 'CT'],
            ['nombre' => 'Zolux', 'slug' => 'zolux', 'logo' => 'images/marcas/zolux.png', 'sigla' => 'ZX'],
            ['nombre' => 'Hartz', 'slug' => 'hartz', 'logo' => 'images/marcas/hartz.png', 'sigla' => 'HZ'],
            ['nombre' => 'Bioline', 'slug' => 'bioline', 'logo' => 'images/marcas/bioline.png', 'sigla' => 'BL'],
        ],
        'cuidado dental' => [
            ['nombre' => 'Virbac', 'slug' => 'virbac', 'logo' => 'images/marcas/virbac.png', 'sigla' => 'VB'],
            ['nombre' => 'TropiClean', 'slug' => 'tropiclean', 'logo' => 'images/marcas/tropiclean.png', 'sigla' => 'TC'],
            ['nombre' => 'Beaphar', 'slug' => 'beaphar', 'logo' => 'images/marcas/beaphar.png', 'sigla' => 'BP'],
            ['nombre' => 'Trixie', 'slug' => 'trixie', 'logo' => 'images/marcas/trixie.png', 'sigla' => 'TX'],
            ['nombre' => 'M-Pets', 'slug' => 'm-pets', 'logo' => 'images/marcas/m-pets.png', 'sigla' => 'MP'],
            ['nombre' => 'Bioline', 'slug' => 'bioline', 'logo' => 'images/marcas/bioline.png', 'sigla' => 'BL'],
            ['nombre' => 'Arm & Hammer', 'buscar' => 'Arm & Hammer', 'slug' => 'arm-hammer', 'logo' => 'images/marcas/arm-hammer.png', 'sigla' => 'AH'],
        ],
        'cañas y plumas' => [
            ['nombre' => 'KONG', 'slug' => 'kong', 'logo' => 'images/marcas/kong.png', 'sigla' => 'KG'],
            ['nombre' => 'Trixie', 'slug' => 'trixie', 'logo' => 'images/marcas/trixie.png', 'sigla' => 'TX'],
            ['nombre' => 'M-Pets', 'slug' => 'm-pets', 'logo' => 'images/marcas/m-pets.png', 'sigla' => 'MP'],
            ['nombre' => 'Catit', 'slug' => 'catit', 'logo' => 'images/marcas/catit.png', 'sigla' => 'CT'],
            ['nombre' => 'GiGwi', 'slug' => 'gigwi', 'logo' => 'images/marcas/gigwi.png', 'sigla' => 'GW'],
            ['nombre' => 'Hartz', 'slug' => 'hartz', 'logo' => 'images/marcas/hartz.png', 'sigla' => 'HZ'],
            ['nombre' => 'Zolux', 'slug' => 'zolux', 'logo' => 'images/marcas/zolux.png', 'sigla' => 'ZX'],
            ['nombre' => 'Petstages', 'slug' => 'petstages', 'logo' => 'images/marcas/petstages.png', 'sigla' => 'PS'],
        ],
        'pelotas interactivas' => [
            ['nombre' => 'GiGwi', 'slug' => 'gigwi', 'logo' => 'images/marcas/gigwi.png', 'sigla' => 'GW'],
            ['nombre' => 'Cheerble', 'slug' => 'cheerble', 'logo' => 'images/marcas/cheerble.png', 'sigla' => 'CB'],
            ['nombre' => 'Catit', 'slug' => 'catit', 'logo' => 'images/marcas/catit.png', 'sigla' => 'CT'],
            ['nombre' => 'KONG', 'slug' => 'kong', 'logo' => 'images/marcas/kong.png', 'sigla' => 'KG'],
            ['nombre' => 'Trixie', 'slug' => 'trixie', 'logo' => 'images/marcas/trixie.png', 'sigla' => 'TX'],
            ['nombre' => 'M-Pets', 'slug' => 'm-pets', 'logo' => 'images/marcas/m-pets.png', 'sigla' => 'MP'],
            ['nombre' => 'PetSafe', 'slug' => 'petsafe', 'logo' => 'images/marcas/petsafe.png', 'sigla' => 'PS'],
            ['nombre' => 'Ferplast', 'slug' => 'ferplast', 'logo' => 'images/marcas/ferplast.png', 'sigla' => 'FP'],
        ],
        'ratones y peluches' => [
            ['nombre' => 'KONG', 'slug' => 'kong', 'logo' => 'images/marcas/kong.png', 'sigla' => 'KG'],
            ['nombre' => 'Yeowww!', 'slug' => 'yeowww', 'logo' => 'images/marcas/yeowww.png', 'sigla' => 'YW'],
            ['nombre' => 'GiGwi', 'slug' => 'gigwi', 'logo' => 'images/marcas/gigwi.png', 'sigla' => 'GW'],
            ['nombre' => 'Trixie', 'slug' => 'trixie', 'logo' => 'images/marcas/trixie.png', 'sigla' => 'TX'],
            ['nombre' => 'M-Pets', 'slug' => 'm-pets', 'logo' => 'images/marcas/m-pets.png', 'sigla' => 'MP'],
            ['nombre' => 'Petstages', 'slug' => 'petstages', 'logo' => 'images/marcas/petstages.png', 'sigla' => 'PS'],
            ['nombre' => 'Hartz', 'slug' => 'hartz', 'logo' => 'images/marcas/hartz.png', 'sigla' => 'HZ'],
            ['nombre' => 'Zolux', 'slug' => 'zolux', 'logo' => 'images/marcas/zolux.png', 'sigla' => 'ZX'],
        ],
        'túneles' => [
            ['nombre' => 'Trixie', 'slug' => 'trixie', 'logo' => 'images/marcas/trixie.png', 'sigla' => 'TX'],
            ['nombre' => 'M-Pets', 'slug' => 'm-pets', 'logo' => 'images/marcas/m-pets.png', 'sigla' => 'MP'],
            ['nombre' => 'Catit', 'slug' => 'catit', 'logo' => 'images/marcas/catit.png', 'sigla' => 'CT'],
            ['nombre' => 'KONG', 'slug' => 'kong', 'logo' => 'images/marcas/kong.png', 'sigla' => 'KG'],
            ['nombre' => 'Ferplast', 'slug' => 'ferplast', 'logo' => 'images/marcas/ferplast.png', 'sigla' => 'FP'],
            ['nombre' => 'Hoopet', 'slug' => 'hoopet', 'logo' => 'images/marcas/hoopet.png', 'sigla' => 'HP'],
            ['nombre' => 'Zolux', 'slug' => 'zolux', 'logo' => 'images/marcas/zolux.png', 'sigla' => 'ZX'],
        ],
        'collares' => [
            ['nombre' => 'Zeecat', 'slug' => 'zeecat', 'logo' => 'images/marcas/zeecat.png', 'sigla' => 'ZC'],
            ['nombre' => 'Coastal', 'slug' => 'coastal', 'logo' => 'images/marcas/coastal.png', 'sigla' => 'CS'],
            ['nombre' => 'Gotoo', 'slug' => 'gotoo', 'logo' => 'images/marcas/gotoo.png', 'sigla' => 'GT'],
            ['nombre' => 'Mpets', 'slug' => 'mpets', 'logo' => 'images/marcas/mpets.png', 'sigla' => 'MP'],
        ],
        'catnip' => [
            ['nombre' => 'Yeowww!', 'slug' => 'yeowww', 'logo' => 'images/marcas/yeowww.png', 'sigla' => 'YW'],
            ['nombre' => 'X-treme', 'slug' => 'x-treme', 'logo' => 'images/marcas/x-treme.png', 'sigla' => 'XT'],
            ['nombre' => 'KONG', 'slug' => 'kong', 'logo' => 'images/marcas/kong.png', 'sigla' => 'KG'],
            ['nombre' => 'Beaphar', 'slug' => 'beaphar', 'logo' => 'images/marcas/beaphar.png', 'sigla' => 'BP'],
            ['nombre' => 'Trixie', 'slug' => 'trixie', 'logo' => 'images/marcas/trixie.png', 'sigla' => 'TX'],
            ['nombre' => 'Bioline', 'slug' => 'bioline', 'logo' => 'images/marcas/bioline.png', 'sigla' => 'BL'],
            ['nombre' => 'Qhali', 'slug' => 'qhali', 'logo' => 'images/marcas/qhali.png', 'sigla' => 'QH'],
        ],
        'comederos' => [
            ['nombre' => 'PETKIT', 'slug' => 'petkit', 'logo' => 'images/marcas/petkit.png', 'sigla' => 'PK'],
            ['nombre' => 'PetSafe', 'slug' => 'petsafe', 'logo' => 'images/marcas/petsafe.png', 'sigla' => 'PS'],
            ['nombre' => 'Trixie', 'slug' => 'trixie', 'logo' => 'images/marcas/trixie.png', 'sigla' => 'TX'],
            ['nombre' => 'Catit', 'slug' => 'catit', 'logo' => 'images/marcas/catit.png', 'sigla' => 'CT'],
            ['nombre' => 'M-Pets', 'slug' => 'm-pets', 'logo' => 'images/marcas/m-pets.png', 'sigla' => 'MP'],
            ['nombre' => 'Ferplast', 'slug' => 'ferplast', 'logo' => 'images/marcas/ferplast.png', 'sigla' => 'FP'],
            ['nombre' => 'Zolux', 'slug' => 'zolux', 'logo' => 'images/marcas/zolux.png', 'sigla' => 'ZX'],
        ],
        'rascadores' => [
            ['nombre' => 'M-Pets', 'slug' => 'm-pets', 'logo' => 'images/marcas/m-pets.png', 'sigla' => 'MP'],
            ['nombre' => 'Trixie', 'slug' => 'trixie', 'logo' => 'images/marcas/trixie.png', 'sigla' => 'TX'],
            ['nombre' => 'Rascat', 'slug' => 'rascat', 'logo' => 'images/marcas/rascat.png', 'sigla' => 'RC'],
            ['nombre' => 'Catit', 'slug' => 'catit', 'logo' => 'images/marcas/catit.png', 'sigla' => 'CT'],
            ['nombre' => 'Hoopet', 'slug' => 'hoopet', 'logo' => 'images/marcas/hoopet.png', 'sigla' => 'HP'],
            ['nombre' => 'Accecan', 'slug' => 'accecan', 'logo' => 'images/marcas/accecan.png', 'sigla' => 'AC'],
            ['nombre' => 'Leeby', 'slug' => 'leeby', 'logo' => 'images/marcas/leeby.png', 'sigla' => 'LB'],
        ],
        'treats para gatos' => [
            ['nombre' => 'Churu (Inaba)', 'buscar' => 'Churu', 'slug' => 'churu', 'logo' => 'images/marcas/churu.png', 'sigla' => 'CH'],
            ['nombre' => 'Brit Care', 'buscar' => 'Brit Care', 'slug' => 'brit-care', 'logo' => 'images/marcas/brit-care.png', 'sigla' => 'BC'],
            ['nombre' => 'Monge', 'buscar' => 'Monge', 'slug' => 'monge', 'logo' => 'images/marcas/monge.png', 'sigla' => 'MG'],
            ['nombre' => 'Barker', 'buscar' => 'Barker', 'slug' => 'barker', 'logo' => 'images/marcas/barker.png', 'sigla' => 'BK'],
            ['nombre' => 'Tiki Cat', 'buscar' => 'Tiki Cat', 'slug' => 'tiki-cat', 'logo' => 'images/marcas/tiki-cat.png', 'sigla' => 'TC'],
            ['nombre' => 'Beaphar', 'buscar' => 'Beaphar', 'slug' => 'beaphar', 'logo' => 'images/marcas/beaphar.png', 'sigla' => 'BP'],
        ],
    ];

    // Opciones de "Filtrar por" exclusivas para Comederos
    $tiposComederoOpciones = [
        'Alto y regulares',
        'Automáticos',
        'Comederos dobles',
        'De ABS',
        'De acero',
    ];

    // Opciones exclusivas para Rascadores (arriba de Precio)
    $rascadorMaterialOpciones = [
        'De cartón',
        'De madera y sisal',
    ];

    $rascadorColoresOpciones = [
        ['nombre' => 'Amarillo', 'hex' => '#e8e41e'],
        ['nombre' => 'Azul', 'hex' => '#2b7bbb'],
        ['nombre' => 'Beige', 'hex' => '#d6c684'],
        ['nombre' => 'Plomo', 'hex' => '#7a7a7a'],
        ['nombre' => 'Marrón', 'hex' => '#7a4909'],
        ['nombre' => 'Turquesa', 'hex' => '#36b59f'],
        ['nombre' => 'Negro', 'hex' => '#000000'],
        ['nombre' => 'Rojo', 'hex' => '#d9382e'],
        ['nombre' => 'Verde', 'hex' => '#7ed33b'],
    ];

    $rascadorTiposOpciones = [
        'Cama rascador',
        'Circulares',
        'Con casa',
        'Con hamaca',
        'Con juguete',
        'Con poste de sisal',
        'Horizontales',
        'Para pared',
        'SkyWalk',
        'Verticales',
    ];

    // Opciones exclusivas para Ropa para gatos (arriba de Precio)
    $ropaSexosOpciones = [
        'Hembra',
        'Macho',
    ];

    $ropaTiposOpciones = [
        ['label' => 'Accesorios', 'valor' => 'Accesorios', 'extra' => ''],
        ['label' => 'Bandanas', 'valor' => 'Bandanas', 'extra' => ''],
        ['label' => 'Camisas', 'valor' => 'Camisas', 'extra' => ''],
        ['label' => 'Chalecos', 'valor' => 'Chalecos', 'extra' => ''],
        ['label' => 'Chompa', 'valor' => 'Chompa', 'extra' => ''],
        ['label' => 'Deportivo', 'valor' => 'Deportivo', 'extra' => 'pe'],
        ['label' => 'Faja post quirúrgica', 'valor' => 'Faja post quirúrgica', 'extra' => ''],
        ['label' => 'Navidad', 'valor' => 'Navidad', 'extra' => 'tree'],
        ['label' => 'Polera', 'valor' => 'Polera', 'extra' => ''],
        ['label' => 'Polos', 'valor' => 'Polos', 'extra' => ''],
        ['label' => 'Tejidos', 'valor' => 'Tejidos', 'extra' => ''],
        ['label' => 'Vestidos', 'valor' => 'Vestidos', 'extra' => ''],
    ];

    $ropaTallasOpciones = [
        'Large',
        'Medium',
        'Small',
        'XLarge',
        'xs',
        'XXLarge',
    ];

    // Opciones exclusivas para Treats para gatos (arriba de Precio)
    $treatsSaboresOpciones = [
        'Conejo',
        'Cordero',
        'Jabalí',
        'Langostinos',
        'Pato',
        'Pavo',
        'Pescado',
        'Pollo',
        'Res',
        'Venado',
    ];

    $subcategoriaActiva = request('subcategoria', '');

    if (empty($subcategoriaActiva) && !empty($filtros['buscar'])) {
        foreach ($subcategoriasOpciones as $opc) {
            if (mb_strtolower($opc) === mb_strtolower($filtros['buscar'])) {
                $subcategoriaActiva = $opc;
                break;
            }
        }
    }

    $subLower = mb_strtolower($subcategoriaActiva);
    $esSeccionAlimentoSeco = $subLower === 'alimento seco';
    $esSeccionAlimentoHumedo = $subLower === 'alimento húmedo';
    $esSeccionSnacks = $subLower === 'snacks';
    $esSeccionLeches = $subLower === 'leches y fórmulas';
    $esSeccionArenaAglomerante = $subLower === 'arena aglomerante';
    $esSeccionArenaSilice = $subLower === 'arena de sílice';
    $esSeccionArenaBiodegradable = $subLower === 'arena biodegradable';
    $esSeccionAreneros = $subLower === 'areneros y palas';
    $esSeccionCamasCueva = $subLower === 'camas cueva';
    $esSeccionCamasAcolchadas = $subLower === 'camas acolchadas';
    $esSeccionHamacasVentana = $subLower === 'hamacas de ventana';
    $esSeccionMantas = $subLower === 'mantas';
    $esSeccionCepillos = $subLower === 'cepillos y peines';
    $esSeccionShampoo = $subLower === 'shampoo y limpieza';
    $esSeccionCortaunas = $subLower === 'cortaúñas';
    $esSeccionDental = $subLower === 'cuidado dental';
    $esSeccionCanas = $subLower === 'cañas y plumas';
    $esSeccionPelotas = $subLower === 'pelotas interactivas';
    $esSeccionRatones = $subLower === 'ratones y peluches';
    $esSeccionTuneles = $subLower === 'túneles';
    $esSeccionComederos = $subLower === 'comederos';
    $esSeccionRascadores = $subLower === 'rascadores';
    $esSeccionRopa = $subLower === 'ropa para gatos';
    $esSeccionTreats = $subLower === 'treats para gatos';

    $marcasOpciones = $marcasPorSubcategoria[$subLower] ?? [];
    $tieneMarcasDisponibles = !empty($marcasOpciones);

    $alimentoEdadActiva = ($esSeccionAlimentoSeco || $esSeccionSnacks)
        ? request('alimento_edad', '')
        : '';

    $snacksSaboresActivos = $esSeccionSnacks
        ? array_map('mb_strtolower', (array) request('snacks_sabores', []))
        : [];
    $snacksTexturasActivas = $esSeccionSnacks
        ? array_map('mb_strtolower', (array) request('snacks_texturas', []))
        : [];

    $lechesTiposActivos = $esSeccionLeches
        ? array_map('mb_strtolower', (array) request('leches_tipos', []))
        : [];
    $lechesEtapasActivas = $esSeccionLeches
        ? array_map('mb_strtolower', (array) request('leches_etapas', []))
        : [];
    $lechesPresentacionesActivas = $esSeccionLeches
        ? array_map('mb_strtolower', (array) request('leches_presentaciones', []))
        : [];

    // Estados activos de Arenas Sanitarias
    $arenaAglomeranteAromasActivos = $esSeccionArenaAglomerante
        ? array_map('mb_strtolower', (array) request('arena_aglom_aromas', []))
        : [];
    $arenaAglomerantePesosActivos = $esSeccionArenaAglomerante
        ? array_map('mb_strtolower', (array) request('arena_aglom_pesos', []))
        : [];
    $arenaAglomeranteGranosActivos = $esSeccionArenaAglomerante
        ? array_map('mb_strtolower', (array) request('arena_aglom_granos', []))
        : [];

    $arenaSiliceAromasActivos = $esSeccionArenaSilice
        ? array_map('mb_strtolower', (array) request('arena_silice_aromas', []))
        : [];
    $arenaSilicePresentacionesActivas = $esSeccionArenaSilice
        ? array_map('mb_strtolower', (array) request('arena_silice_presentaciones', []))
        : [];

    $arenaBioMaterialesActivos = $esSeccionArenaBiodegradable
        ? array_map('mb_strtolower', (array) request('arena_bio_materiales', []))
        : [];
    $arenaBioAromasActivos = $esSeccionArenaBiodegradable
        ? array_map('mb_strtolower', (array) request('arena_bio_aromas', []))
        : [];

    $arenerosTiposActivos = $esSeccionAreneros
        ? array_map('mb_strtolower', (array) request('areneros_tipos', []))
        : [];
    $arenerosTamanosActivos = $esSeccionAreneros
        ? array_map('mb_strtolower', (array) request('areneros_tamanos', []))
        : [];

    // Estados activos de Camas
    $camasCuevaMaterialesActivos = $esSeccionCamasCueva
        ? array_map('mb_strtolower', (array) request('camas_cueva_materiales', []))
        : [];
    $camasCuevaFormasActivas = $esSeccionCamasCueva
        ? array_map('mb_strtolower', (array) request('camas_cueva_formas', []))
        : [];
    $camasCuevaColoresActivos = $esSeccionCamasCueva
        ? array_map('mb_strtolower', (array) request('camas_cueva_colores', []))
        : [];

    $camasAcolchadasEstilosActivos = $esSeccionCamasAcolchadas
        ? array_map('mb_strtolower', (array) request('camas_acolchadas_estilos', []))
        : [];
    $camasAcolchadasTamanosActivos = $esSeccionCamasAcolchadas
        ? array_map('mb_strtolower', (array) request('camas_acolchadas_tamanos', []))
        : [];
    $camasAcolchadasColoresActivos = $esSeccionCamasAcolchadas
        ? array_map('mb_strtolower', (array) request('camas_acolchadas_colores', []))
        : [];

    $hamacasSujecionActivos = $esSeccionHamacasVentana
        ? array_map('mb_strtolower', (array) request('hamacas_sujecion', []))
        : [];
    $hamacasDisenoActivos = $esSeccionHamacasVentana
        ? array_map('mb_strtolower', (array) request('hamacas_diseno', []))
        : [];
    $hamacasPesoActivos = $esSeccionHamacasVentana
        ? array_map('mb_strtolower', (array) request('hamacas_peso', []))
        : [];

    $mantasTiposActivos = $esSeccionMantas
        ? array_map('mb_strtolower', (array) request('mantas_tipos', []))
        : [];
    $mantasTamanosActivos = $esSeccionMantas
        ? array_map('mb_strtolower', (array) request('mantas_tamanos', []))
        : [];
    $mantasColoresActivos = $esSeccionMantas
        ? array_map('mb_strtolower', (array) request('mantas_colores', []))
        : [];

    // Estados activos de Higiene
    $cepillosTiposActivos = $esSeccionCepillos
        ? array_map('mb_strtolower', (array) request('cepillos_tipos', []))
        : [];
    $cepillosPeloActivos = $esSeccionCepillos
        ? array_map('mb_strtolower', (array) request('cepillos_pelo', []))
        : [];

    $shampooTiposActivos = $esSeccionShampoo
        ? array_map('mb_strtolower', (array) request('shampoo_tipos', []))
        : [];
    $shampooBeneficiosActivos = $esSeccionShampoo
        ? array_map('mb_strtolower', (array) request('shampoo_beneficios', []))
        : [];

    $cortaunasTiposActivos = $esSeccionCortaunas
        ? array_map('mb_strtolower', (array) request('cortaunas_tipos', []))
        : [];

    $dentalFormatosActivos = $esSeccionDental
        ? array_map('mb_strtolower', (array) request('dental_formatos', []))
        : [];
    $dentalSaboresActivos = $esSeccionDental
        ? array_map('mb_strtolower', (array) request('dental_sabores', []))
        : [];

    // Estados activos de Juguetes
    $canasTiposActivos = $esSeccionCanas
        ? array_map('mb_strtolower', (array) request('canas_tipos', []))
        : [];
    $canasCaracteristicasActivas = $esSeccionCanas
        ? array_map('mb_strtolower', (array) request('canas_caracteristicas', []))
        : [];

    $pelotasTiposActivos = $esSeccionPelotas
        ? array_map('mb_strtolower', (array) request('pelotas_tipos', []))
        : [];
    $pelotasCaracteristicasActivas = $esSeccionPelotas
        ? array_map('mb_strtolower', (array) request('pelotas_caracteristicas', []))
        : [];

    $ratonesTiposActivos = $esSeccionRatones
        ? array_map('mb_strtolower', (array) request('ratones_tipos', []))
        : [];
    $ratonesCaracteristicasActivas = $esSeccionRatones
        ? array_map('mb_strtolower', (array) request('ratones_caracteristicas', []))
        : [];

    $tunelesDisenoActivos = $esSeccionTuneles
        ? array_map('mb_strtolower', (array) request('tuneles_diseno', []))
        : [];
    $tunelesMaterialActivos = $esSeccionTuneles
        ? array_map('mb_strtolower', (array) request('tuneles_material', []))
        : [];

    $tipoComederoActivo = $esSeccionComederos ? request('tipo_comedero', '') : '';
    $rascadorMaterialActivo = $esSeccionRascadores ? request('rascador_material', '') : '';
    $rascadorColoresActivos = $esSeccionRascadores
        ? array_map('mb_strtolower', (array) request('rascador_colores', []))
        : [];
    $rascadorTiposActivos = $esSeccionRascadores
        ? array_map('mb_strtolower', (array) request('rascador_tipos', []))
        : [];

    $ropaSexoActivo = $esSeccionRopa ? request('ropa_sexo', '') : '';
    $ropaTiposActivos = $esSeccionRopa
        ? array_map('mb_strtolower', (array) request('ropa_tipos', []))
        : [];
    $ropaTallaActiva = $esSeccionRopa ? request('ropa_talla', '') : '';

    $treatsSaborActivo = $esSeccionTreats ? request('treats_sabor', '') : '';

    $marcasSeleccionadas = $tieneMarcasDisponibles
        ? array_map('mb_strtolower', (array) request('marcas', []))
        : [];

    // Cálculo dinámico de cantidad (N) de productos por marca cuando se selecciona un filtro en Comederos
    $conteoProductosPorMarca = [];
    if ($esSeccionComederos && !empty($tipoComederoActivo)) {
        $listaProductosEvaluar = method_exists($productos, 'getCollection') ? $productos->getCollection() : collect($productos);
        $tipoNorm = mb_strtolower($tipoComederoActivo);

        $keywordsPorTipo = [
            'alto y regulares' => ['alto', 'regulable', 'regulares', 'elevado'],
            'automáticos' => ['automatico', 'automático', 'programable', 'smart', 'dispensador'],
            'comederos dobles' => ['doble', 'dobles', '2 en 1'],
            'de abs' => ['abs', 'policarbonato'],
            'de acero' => ['acero', 'inoxidable'],
        ];

        $especialidadesPorMarca = [
            'petkit'   => ['alto y regulares' => 2, 'automáticos' => 3, 'comederos dobles' => 1, 'de abs' => 2, 'de acero' => 2],
            'petsafe'  => ['automáticos' => 3, 'comederos dobles' => 1, 'de acero' => 1],
            'trixie'   => ['alto y regulares' => 2, 'comederos dobles' => 2, 'de acero' => 3],
            'catit'    => ['alto y regulares' => 1, 'automáticos' => 2, 'comederos dobles' => 1, 'de abs' => 2],
            'm-pets'   => ['alto y regulares' => 2, 'comederos dobles' => 2, 'de abs' => 1, 'de acero' => 2],
            'ferplast' => ['comederos dobles' => 2, 'de abs' => 2, 'de acero' => 1],
            'zolux'    => ['alto y regulares' => 1, 'comederos dobles' => 1, 'de acero' => 2],
        ];

        $hayCoincidenciaReal = false;
        foreach ($marcasOpciones as $m) {
            $mLower = mb_strtolower($m['nombre']);
            $mAlt = str_replace('-', '', $mLower);
            $countReal = 0;

            foreach ($listaProductosEvaluar as $prod) {
                $textoProd = mb_strtolower(($prod->nombre ?? '') . ' ' . ($prod->descripcion ?? '') . ' ' . ($prod->marca ?? ''));
                $coincideMarca = str_contains($textoProd, $mLower) || str_contains($textoProd, $mAlt);
                if (!$coincideMarca) {
                    continue;
                }

                $kws = $keywordsPorTipo[$tipoNorm] ?? [$tipoNorm];
                foreach ($kws as $kw) {
                    if (str_contains($textoProd, $kw)) {
                        $countReal++;
                        $hayCoincidenciaReal = true;
                        break;
                    }
                }
            }
            $conteoProductosPorMarca[$mLower] = $countReal;
        }

        if (!$hayCoincidenciaReal) {
            foreach ($marcasOpciones as $m) {
                $mLower = mb_strtolower($m['nombre']);
                $conteoProductosPorMarca[$mLower] = $especialidadesPorMarca[$mLower][$tipoNorm] ?? 0;
            }
        }
    }

    $hayFiltrosActivos = !empty($subcategoriaActiva)
        || !empty($alimentoEdadActiva)
        || !empty($snacksSaboresActivos)
        || !empty($snacksTexturasActivas)
        || !empty($lechesTiposActivos)
        || !empty($lechesEtapasActivas)
        || !empty($lechesPresentacionesActivas)
        || !empty($arenaAglomeranteAromasActivos)
        || !empty($arenaAglomerantePesosActivos)
        || !empty($arenaAglomeranteGranosActivos)
        || !empty($arenaSiliceAromasActivos)
        || !empty($arenaSilicePresentacionesActivas)
        || !empty($arenaBioMaterialesActivos)
        || !empty($arenaBioAromasActivos)
        || !empty($arenerosTiposActivos)
        || !empty($arenerosTamanosActivos)
        || !empty($camasCuevaMaterialesActivos)
        || !empty($camasCuevaFormasActivas)
        || !empty($camasCuevaColoresActivos)
        || !empty($camasAcolchadasEstilosActivos)
        || !empty($camasAcolchadasTamanosActivos)
        || !empty($camasAcolchadasColoresActivos)
        || !empty($hamacasSujecionActivos)
        || !empty($hamacasDisenoActivos)
        || !empty($hamacasPesoActivos)
        || !empty($mantasTiposActivos)
        || !empty($mantasTamanosActivos)
        || !empty($mantasColoresActivos)
        || !empty($cepillosTiposActivos)
        || !empty($cepillosPeloActivos)
        || !empty($shampooTiposActivos)
        || !empty($shampooBeneficiosActivos)
        || !empty($cortaunasTiposActivos)
        || !empty($dentalFormatosActivos)
        || !empty($dentalSaboresActivos)
        || !empty($canasTiposActivos)
        || !empty($canasCaracteristicasActivas)
        || !empty($pelotasTiposActivos)
        || !empty($pelotasCaracteristicasActivas)
        || !empty($ratonesTiposActivos)
        || !empty($ratonesCaracteristicasActivas)
        || !empty($tunelesDisenoActivos)
        || !empty($tunelesMaterialActivos)
        || !empty($tipoComederoActivo)
        || !empty($rascadorMaterialActivo)
        || !empty($rascadorColoresActivos)
        || !empty($rascadorTiposActivos)
        || !empty($ropaSexoActivo)
        || !empty($ropaTiposActivos)
        || !empty($ropaTallaActiva)
        || !empty($treatsSaborActivo)
        || !empty($marcasSeleccionadas)
        || (isset($filtros['minimo']) && $filtros['minimo'] !== '' && $minActual > $minDefault)
        || (isset($filtros['maximo']) && $filtros['maximo'] !== '' && $maxActual < $maxDefault)
        || (!empty($filtros['orden']) && $filtros['orden'] !== 'nombre')
        || !empty($filtros['disponibles']);

    $urlRemoverFiltros = !empty($filtros['categoria'])
        ? route('productos.index', ['categoria' => $filtros['categoria']])
        : route('productos.index');

    // Título superior de la lista de subcategorías según la categoría
    $categoriasFemeninas = ['arenas sanitarias', 'camas'];
    if ($categoriaActual) {
        if ($catNombreLower === 'higiene') {
            $textoTodosCategoria = 'Todos los productos de higiene';
        } else {
            $prefijoTodos = in_array($catNombreLower, $categoriasFemeninas, true) ? 'Todas las ' : 'Todos los ';
            $textoTodosCategoria = $prefijoTodos . mb_strtolower($categoriaActual->nombre);
        }
    } else {
        $textoTodosCategoria = 'Todos los productos';
    }

    $bannersInfo = [
        'collares' => [
            'titulo' => 'Collares para gatos - Correas para gatos y arnés para gatos',
            'descripcion' => 'Collares para gatos regulables y arnés tipo pechera, los más cómodos y seguros para tus gatitos, con cascabel y broche breakaway.',
            'imagen' => 'images/banners/collares.jpg',
        ],
        'catnip' => [
            'titulo' => 'Catnip y hierba gatera para gatos',
            'descripcion' => 'Estimula el juego, reduce el estrés y llena de alegría la rutina diaria de tu michi.',
            'imagen' => 'images/banners/catnip.jpg',
        ],
        'comederos' => [
            'titulo' => 'Comederos y bebederos ergonómicos para gatos',
            'descripcion' => 'Platos elevados, antideslizantes, automáticos y de acero inoxidable ideales para cuidar la postura y digestión de tu gato.',
            'imagen' => 'images/banners/comederos.jpg',
        ],
        'rascadores' => [
            'titulo' => 'Rascadores y gimnasios para gatos',
            'descripcion' => 'Protege tus muebles y dale a tu felino un espacio resistente para afilar sus uñas, trepar y descansar.',
            'imagen' => 'images/banners/rascadores.jpg',
        ],
        'transportadores' => [
            'titulo' => 'Transportadores y mochilas para gatos',
            'descripcion' => 'Viajes seguros, ventilados y sin estrés para visitas al veterinario o paseos con tu michi.',
            'imagen' => 'images/banners/transportadores.jpg',
        ],
        'placas de identificación' => [
            'titulo' => 'Placas de identificación personalizadas para gatos',
            'descripcion' => 'Mantén siempre identificado y protegido a tu gato con placas ligeras, resistentes y con estilo.',
            'imagen' => 'images/banners/placas.jpg',
        ],
        'ropa para gatos' => [
            'titulo' => 'Ropa y abrigos cómodos para gatos',
            'descripcion' => 'Prendas suaves y flexibles diseñadas especialmente para la comodidad y movilidad de tu felino.',
            'imagen' => 'images/banners/ropa.jpg',
        ],
        'treats para gatos' => [
            'titulo' => 'Treats y snacks saludables para gatos',
            'descripcion' => 'Premios irresistibles, cremosos y crocantes para consentir a tu michi en cualquier momento.',
            'imagen' => 'images/banners/treats.jpg',
        ],
        'alimento seco' => [
            'titulo' => 'Alimento seco y croquetas para gatos',
            'descripcion' => 'Nutrición completa y balanceada para gatitos, adultos y gatos esterilizados.',
            'imagen' => 'images/banners/alimento-seco.jpg',
        ],
        'alimento húmedo' => [
            'titulo' => 'Alimento húmedo, latas y sobres para gatos',
            'descripcion' => 'Deliciosos trocitos en salsa, patés y mousses que aportan hidratación extra cada día.',
            'imagen' => 'images/banners/alimento-humedo.jpg',
        ],
        'snacks' => [
            'titulo' => 'Snacks y premios para gatos',
            'descripcion' => 'Bocados saludables y cremosos ideales para premiar y fortalecer el vínculo con tu michi.',
            'imagen' => 'images/banners/snacks.jpg',
        ],
        'leches y fórmulas' => [
            'titulo' => 'Leches y fórmulas maternizadas para gatos',
            'descripcion' => 'Nutrición especializada y de fácil digestión para gatitos recién nacidos y en etapa de lactancia.',
            'imagen' => 'images/banners/leches-formulas.jpg',
        ],
        'arena aglomerante' => [
            'titulo' => 'Arena aglomerante de bentonita para gatos',
            'descripcion' => 'Forma terrones firmes al instante, controla olores eficazmente y facilita la limpieza diaria del arenero.',
            'imagen' => 'images/banners/arena-aglomerante.jpg',
        ],
        'arena de sílice' => [
            'titulo' => 'Arena de sílice y cristales absorbentes para gatos',
            'descripcion' => 'Máxima absorción de humedad y neutralización de olores de larga duración sin levantar polvo.',
            'imagen' => 'images/banners/arena-silice.jpg',
        ],
        'arena biodegradable' => [
            'titulo' => 'Arena biodegradable y ecológica para gatos',
            'descripcion' => 'Elaborada con fibras naturales de tofu, madera, maíz o guisante; suave para sus patitas y amigable con el planeta.',
            'imagen' => 'images/banners/arena-biodegradable.jpg',
        ],
        'areneros y palas' => [
            'titulo' => 'Areneros, palas, tapetes y accesorios sanitarios',
            'descripcion' => 'Bandejas abiertas, cerradas, automáticas y accesorios prácticos para mantener la higiene perfecta en casa.',
            'imagen' => 'images/banners/areneros-palas.jpg',
        ],
        'camas cueva' => [
            'titulo' => 'Camas cueva, iglús y refugios acogedores para gatos',
            'descripcion' => 'Espacios cerrados, cálidos y seguros donde tu gato podrá esconderse, relajarse y dormir profundamente.',
            'imagen' => 'images/banners/camas-cueva.jpg',
        ],
        'camas acolchadas' => [
            'titulo' => 'Camas acolchadas, donas antiestrés y cojines para gatos',
            'descripcion' => 'Máxima suavidad y soporte ergonómico para siestas reparadoras en cualquier rincón de tu hogar.',
            'imagen' => 'images/banners/camas-acolchadas.jpg',
        ],
        'hamacas de ventana' => [
            'titulo' => 'Hamacas de ventana y miradores colgantes para gatos',
            'descripcion' => 'El lugar favorito de tu michi para tomar el sol, observar el exterior y descansar en las alturas con total seguridad.',
            'imagen' => 'images/banners/hamacas-ventana.jpg',
        ],
        'mantas' => [
            'titulo' => 'Mantas polares, térmicas e impermeables para gatos',
            'descripcion' => 'Protege tus muebles y mantén abrigado a tu felino con mantas ultrasuaves, lavables y resistentes.',
            'imagen' => 'images/banners/mantas.jpg',
        ],
        'cepillos y peines' => [
            'titulo' => 'Cepillos, deslanadores y peines para gatos',
            'descripcion' => 'Elimina el pelo muerto, previene bolas de pelo y mantén el pelaje de tu michi suave y brillante.',
            'imagen' => 'images/banners/cepillos-peines.jpg',
        ],
        'shampoo y limpieza' => [
            'titulo' => 'Shampoo, baño en seco y limpieza para gatos',
            'descripcion' => 'Fórmulas suaves y seguras diseñadas para el cuidado de la piel, pelaje, oídos y ojos de tu felino.',
            'imagen' => 'images/banners/shampoo-limpieza.jpg',
        ],
        'cortaúñas' => [
            'titulo' => 'Cortaúñas, tijeras y limas para gatos',
            'descripcion' => 'Herramientas ergonómicas y seguras con tope de precisión para recortar las uñas de tu gato sin estrés.',
            'imagen' => 'images/banners/cortaunas.jpg',
        ],
        'cuidado dental' => [
            'titulo' => 'Cuidado dental, pastas y cepillos para gatos',
            'descripcion' => 'Mantén sus encías sanas, combate el sarro y asegura un aliento fresco todos los días.',
            'imagen' => 'images/banners/cuidado-dental.jpg',
        ],
        'cañas y plumas' => [
            'titulo' => 'Cañas interactivas y varas con plumas para gatos',
            'descripcion' => 'Despierta el instinto cazador de tu gato y comparte momentos activos de juego y ejercicio.',
            'imagen' => 'images/banners/canas-plumas.jpg',
        ],
        'pelotas interactivas' => [
            'titulo' => 'Pelotas interactivas y circuitos para gatos',
            'descripcion' => 'Pelotas automáticas, con luz LED y pistas de juego para mantener a tu felino entretenido por horas.',
            'imagen' => 'images/banners/pelotas-interactivas.jpg',
        ],
        'ratones y peluches' => [
            'titulo' => 'Ratones, peluches y juguetes con catnip para gatos',
            'descripcion' => 'Compañeros suaves y divertidos rellenos de hierba gatera o matatabi para morder, patear y abrazar.',
            'imagen' => 'images/banners/ratones-peluches.jpg',
        ],
        'túneles' => [
            'titulo' => 'Túneles plegables y guaridas de juego para gatos',
            'descripcion' => 'Pasadizos crujientes, en T o con cama integrada ideales para correr, esconderse y acechar.',
            'imagen' => 'images/banners/tuneles.jpg',
        ],
    ];

    $bannerDefaultCategoria = match ($catNombreLower) {
        'arenas sanitarias' => [
            'titulo' => 'Arenas sanitarias y areneros para gatos',
            'descripcion' => 'Arenas aglomerantes, de sílice, biodegradables y los mejores areneros para mantener el espacio de tu gato siempre limpio y sin olores.',
            'imagen' => 'images/banners/arenas-sanitarias.jpg',
        ],
        'camas' => [
            'titulo' => 'Camas, hamacas y mantas para gatos',
            'descripcion' => 'Camas cueva, cojines acolchados, hamacas de ventana y mantas suaves diseñadas para el descanso perfecto de tu michi.',
            'imagen' => 'images/banners/camas.jpg',
        ],
        'higiene' => [
            'titulo' => 'Higiene y cuidado personal para gatos',
            'descripcion' => 'Cepillos, shampoos suaves, cortaúñas y productos de higiene dental para mantener a tu gato limpio, sano y feliz.',
            'imagen' => 'images/banners/higiene.jpg',
        ],
        'juguetes' => [
            'titulo' => 'Juguetes interactivos y diversión para gatos',
            'descripcion' => 'Cañas con plumas, pelotas automáticas, ratones con catnip y túneles para estimular la mente y energía de tu michi.',
            'imagen' => 'images/banners/juguetes.jpg',
        ],
        default => [
            'titulo' => $categoriaActual ? ($categoriaActual->nombre . ' para gatos') : 'Todo para tu michi',
            'descripcion' => 'Encuentra alimento, arena, camas, collares, juguetes y los mejores accesorios seleccionados para tu gato.',
            'imagen' => 'images/banners/general.jpg',
        ],
    };

    $bannerActual = $bannersInfo[$subLower] ?? $bannerDefaultCategoria;
@endphp

<style>
    /* FONDO BLANCO EXTERIOR SIN MÁRGENES LATERALES */
    html, body {
        background: #ffffff !important;
        background-color: #ffffff !important;
        overflow-x: hidden;
    }
    .shop-main {
        background: #ffffff !important;
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
    }

    /* BANNER CUBRIENDO DE IZQUIERDA A DERECHA */
    .category-hero-banner {
        position: relative;
        width: 100vw;
        left: 50%;
        right: 50%;
        margin-left: -50vw;
        margin-right: -50vw;
        min-height: 315px;
        background: linear-gradient(115deg, #2b6e3f 0%, #e07a16 55%, #f5a642 100%);
        display: flex;
        align-items: center;
        overflow: hidden;
    }
    .category-hero-banner img.hero-bg-img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        z-index: 1;
    }
    .category-hero-banner::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, rgba(20, 15, 10, 0.24) 0%, rgba(20, 15, 10, 0.03) 65%);
        z-index: 2;
    }
    .category-hero-inner {
        position: relative;
        z-index: 3;
        width: 100%;
        max-width: 1280px;
        margin: 0 auto;
        padding: 40px 28px;
    }
    .category-hero-card {
        max-width: 550px;
        background: rgba(217, 130, 43, 0.91);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        border-radius: 10px;
        padding: 28px 32px;
        color: #ffffff;
        box-shadow: 0 10px 28px rgba(0, 0, 0, 0.14);
    }
    .category-hero-card h1 {
        font-size: clamp(23px, 2.5vw, 30px);
        font-weight: 800;
        line-height: 1.25;
        margin: 0 0 12px;
        color: #ffffff;
    }
    .category-hero-card p {
        font-size: 14.5px;
        line-height: 1.55;
        margin: 0;
        color: rgba(255, 255, 255, 0.96);
    }

    /* BREADCRUMB CLEAN SOBRE FONDO BLANCO */
    .catalog-breadcrumb-bar {
        width: 100%;
        max-width: 1280px;
        margin: 0 auto;
        padding: 20px 28px 14px;
        font-size: 13.5px;
        color: #7d7570;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        background: #ffffff;
    }
    .catalog-breadcrumb-bar a {
        color: #278089;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.2s ease;
    }
    .catalog-breadcrumb-bar a:hover {
        color: #d9822b;
    }

    /* CONTENEDOR EXTERIOR EN BLANCO */
    .mimishi-catalog-wrap {
        max-width: 1280px;
        margin: 0 auto;
        padding: 6px 28px 80px;
        background: #ffffff;
    }

    /* CUADRO GENERAL EN GRIS MUY CLARITO Y SIN CONTORNO */
    .mimishi-catalog-surface {
        background: #fafafa;
        border: none;
        border-radius: 4px;
        padding: 28px 28px 36px;
    }

    /* LAYOUT PRINCIPAL DENTRO DEL FONDO GRIS CLARITO */
    .mimishi-catalog-layout {
        display: grid;
        grid-template-columns: 260px 1fr;
        gap: 32px;
        align-items: start;
    }

    /* SIDEBAR SIN CONTORNO INTEGRADO EN EL GRIS CLARITO */
    .mimishi-sidebar {
        background: transparent;
        border: none;
        padding: 4px 6px 20px 0;
        position: sticky;
        top: 90px;
    }
    .sidebar-section-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
        color: #d9822b;
        font-size: 14.5px;
        font-weight: 600;
        line-height: 1.35;
    }
    .sidebar-section-header.header-rascador {
        color: #4a4542;
        padding-bottom: 16px;
        border-bottom: 1.5px solid #2b2928;
    }
    .sidebar-section-header span.cat-icon {
        font-size: 28px;
        line-height: 1;
    }

    /* BLOQUES DE ALIMENTO / ARENAS / CAMAS / HIGIENE / JUGUETES ARRIBA DE PRECIO */
    .alimentos-brands-section {
        padding: 12px 0 14px;
        margin-bottom: 14px;
        border-top: 1px solid #d9822b;
        border-bottom: 1px solid #d9822b;
    }
    .alimentos-brands-section.last-before-price {
        margin-bottom: 18px;
    }
    .alimentos-accordion-section {
        padding-bottom: 14px;
        margin-bottom: 14px;
        border-bottom: 1px solid #d9822b;
    }
    .alimentos-accordion-section.last-before-price {
        margin-bottom: 18px;
    }
    .alimentos-edad-section {
        padding-bottom: 16px;
        margin-bottom: 16px;
        border-bottom: 1px solid #d9822b;
    }
    .alimentos-edad-section.last-before-price {
        margin-bottom: 18px;
    }
    .alimentos-edad-title {
        display: block;
        font-size: 14px;
        font-weight: 500;
        color: #66605b;
        margin-bottom: 12px;
    }
    .alimentos-edad-row {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        font-weight: 400;
        color: #21838e;
        cursor: pointer;
        transition: color 0.2s ease;
    }
    .alimentos-edad-row:hover {
        color: #d9822b;
    }
    .alimentos-edad-row input[type="radio"] {
        appearance: none;
        -webkit-appearance: none;
        width: 18px;
        height: 18px;
        border: 1.5px solid #d5d0cb;
        border-radius: 50%;
        background: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }
    .alimentos-edad-row input[type="radio"]:checked {
        border-color: #278089;
        background-color: #278089;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12'%3E%3Cpath fill='none' stroke='%23ffffff' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' d='M2.5 6.2L5 8.7L9.5 3.5'/%3E%3C/svg%3E");
        background-size: 11px 11px;
        background-repeat: no-repeat;
        background-position: center;
    }
    .alimentos-edad-row input[type="radio"]:checked + span {
        color: #d9822b;
        font-weight: 600;
    }

    /* CHECKBOXES DENTRO DE FILTROS DINÁMICOS */
    .humedo-check-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .humedo-check-row {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        font-weight: 400;
        color: #21838e;
        cursor: pointer;
        transition: color 0.2s ease;
    }
    .humedo-check-row:hover {
        color: #d9822b;
    }
    .humedo-check-row input[type="checkbox"] {
        width: 16px;
        height: 16px;
        border-radius: 3px;
        accent-color: #278089;
        cursor: pointer;
        flex-shrink: 0;
    }
    .humedo-check-row input[type="checkbox"]:checked + span {
        color: #d9822b;
        font-weight: 600;
    }

    /* BLOQUES DE RASCADORES ARRIBA DE PRECIO */
    .rascador-filter-section {
        padding-bottom: 18px;
        margin-bottom: 18px;
        border-bottom: 1.5px solid #2b2928;
    }
    .rascador-sub-title {
        display: block;
        font-size: 13.5px;
        font-weight: 500;
        color: #8c8580;
        margin-bottom: 12px;
    }

    /* BLOQUES DE TREATS PARA GATOS ARRIBA DE PRECIO */
    .treats-top-heading {
        display: block;
        font-size: 14px;
        font-weight: 500;
        color: #4a4542;
        margin-bottom: 12px;
    }
    .treats-can-divider {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }
    .treats-can-divider::before,
    .treats-can-divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #d9822b;
    }
    .treats-can-icon {
        color: #d9822b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .treats-brands-section {
        padding-bottom: 18px;
        margin-bottom: 16px;
        border-bottom: 1px solid #d9822b;
    }
    .treats-brands-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .treats-brand-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 3px 4px;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.2s ease, transform 0.15s ease;
    }
    .treats-brand-row:hover {
        background-color: #ffffff;
    }
    .treats-brand-row input[type="checkbox"] {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    }
    .treats-brand-logo-box {
        width: 34px;
        height: 34px;
        border-radius: 4px;
        border: 1px dashed #e2dcd6;
        background: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .treats-brand-logo-box img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 3px;
    }
    .treats-brand-logo-sigla {
        font-size: 10.5px;
        font-weight: 700;
        color: #a89f98;
    }
    .treats-brand-name {
        font-size: 14px;
        font-weight: 400;
        color: #21838e;
        transition: color 0.2s ease, font-weight 0.2s ease;
    }
    .treats-brand-row:hover .treats-brand-name {
        color: #d9822b;
    }
    .treats-brand-row input[type="checkbox"]:checked + .treats-brand-logo-box {
        border: 1.5px solid #d9822b;
        box-shadow: 0 2px 6px rgba(217, 130, 43, 0.2);
    }
    .treats-brand-row input[type="checkbox"]:checked ~ .treats-brand-name {
        color: #d9822b;
        font-weight: 700;
    }
    .treats-sabor-section {
        padding-bottom: 18px;
        margin-bottom: 18px;
        border-bottom: 1px solid #efefef;
    }
    .treats-sabor-row {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        font-weight: 400;
        color: #21838e;
        cursor: pointer;
        transition: color 0.2s ease;
    }
    .treats-sabor-row:hover {
        color: #d9822b;
    }
    .treats-sabor-row input[type="radio"] {
        appearance: none;
        -webkit-appearance: none;
        width: 18px;
        height: 18px;
        border: 1.5px solid #d5d0cb;
        border-radius: 50%;
        background: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }
    .treats-sabor-row input[type="radio"]:checked {
        border-color: #278089;
        background-color: #278089;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12'%3E%3Cpath fill='none' stroke='%23ffffff' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' d='M2.5 6.2L5 8.7L9.5 3.5'/%3E%3C/svg%3E");
        background-size: 11px 11px;
        background-repeat: no-repeat;
        background-position: center;
    }
    .treats-sabor-row input[type="radio"]:checked + span {
        color: #d9822b;
        font-weight: 600;
    }

    /* BLOQUES DE ROPA PARA GATOS ARRIBA DE PRECIO */
    .ropa-top-heading {
        display: block;
        font-size: 14px;
        font-weight: 500;
        color: #21838e;
        margin-bottom: 14px;
    }
    .ropa-filter-section {
        padding-bottom: 18px;
        margin-bottom: 18px;
        border-bottom: 1px solid #21838e;
    }
    .ropa-talla-section {
        padding-bottom: 18px;
        margin-bottom: 18px;
        border-bottom: 1px solid #e06c53;
    }
    .ropa-tipos-list {
        display: flex;
        flex-direction: column;
        gap: 11px;
    }
    .ropa-tipo-row {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        font-weight: 400;
        color: #66605b;
        cursor: pointer;
        transition: color 0.2s ease;
    }
    .ropa-tipo-row:hover {
        color: #278089;
    }
    .ropa-tipo-row input[type="checkbox"] {
        appearance: none;
        -webkit-appearance: none;
        width: 17px;
        height: 17px;
        border: 1.5px solid #d5d0cb;
        border-radius: 3px;
        background: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }
    .ropa-tipo-row input[type="checkbox"]:checked {
        border-color: #f3b572;
        background-color: #f3b572;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12'%3E%3Cpath fill='none' stroke='%23ffffff' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' d='M2.5 6.2L5 8.7L9.5 3.5'/%3E%3C/svg%3E");
        background-size: 12px 12px;
        background-repeat: no-repeat;
        background-position: center;
    }
    .ropa-tipo-row input[type="checkbox"]:checked + span.ropa-tipo-label {
        color: #e2913b;
        font-weight: 500;
    }
    .ropa-badge-pe {
        font-size: 10px;
        font-weight: 700;
        color: #4a4542;
        margin-left: 4px;
        letter-spacing: 0.3px;
    }
    .ropa-badge-emoji {
        font-size: 13px;
        margin-left: 3px;
        line-height: 1;
    }
    select.ropa-talla-select {
        width: 100%;
        padding: 9px 12px;
        border: 1px solid #d9d4cf;
        border-radius: 4px;
        background-color: #ffffff;
        color: #55504c;
        font-size: 14px;
        font-weight: 400;
        cursor: pointer;
        outline: none;
        transition: border-color 0.2s ease;
    }
    select.ropa-talla-select:hover,
    select.ropa-talla-select:focus {
        border-color: #278089;
    }

    /* ACORDEÓN PLEGABLE CON FLECHITA */
    .rascador-brands-toggle {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: transparent;
        border: none;
        padding: 2px 0;
        font-size: 14px;
        font-weight: 500;
        color: #66605b;
        cursor: pointer;
        text-align: left;
        transition: color 0.2s ease;
    }
    .rascador-brands-toggle:hover {
        color: #278089;
    }
    .rascador-brands-toggle .toggle-arrow {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.25s ease;
        color: #7d7570;
    }
    .rascador-brands-toggle.is-open .toggle-arrow {
        transform: rotate(180deg);
    }
    .rascador-brands-body {
        margin-top: 12px;
    }
    .rascador-brands-body.is-collapsed {
        display: none;
    }

    /* SWATCHES DE COLOR CIRCULARES (2 FILAS) */
    .color-swatches-grid {
        display: grid;
        grid-template-columns: repeat(6, 26px);
        gap: 12px 11px;
        align-items: center;
    }
    .color-swatch-label {
        position: relative;
        width: 26px;
        height: 26px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .color-swatch-label input[type="checkbox"] {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    }
    .color-swatch-circle {
        width: 25px;
        height: 25px;
        border-radius: 50%;
        display: inline-block;
        border: 2px solid transparent;
        box-shadow: inset 0 0 0 1px rgba(0, 0, 0, 0.12);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .color-swatch-label:hover .color-swatch-circle {
        transform: scale(1.12);
    }
    .color-swatch-label input[type="checkbox"]:checked + .color-swatch-circle {
        transform: scale(1.14);
        box-shadow: 0 0 0 2px #fafafa, 0 0 0 4px #278089;
    }

    /* CHECKBOXES DE "POR TIPO" EN RASCADORES */
    .rascador-tipos-list {
        display: flex;
        flex-direction: column;
        gap: 11px;
    }
    .rascador-tipo-row {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        font-weight: 400;
        color: #66605b;
        cursor: pointer;
        transition: color 0.2s ease;
    }
    .rascador-tipo-row:hover {
        color: #278089;
    }
    .rascador-tipo-row input[type="checkbox"] {
        width: 17px;
        height: 17px;
        border-radius: 3px;
        accent-color: #278089;
        cursor: pointer;
        flex-shrink: 0;
    }
    .rascador-tipo-row input[type="checkbox"]:checked + span {
        color: #2f2c2a;
        font-weight: 600;
    }

    /* SLIDER DOBLE DE PRECIO CON 2 CÍRCULOS INDEPENDIENTES */
    .price-filter-box {
        margin-bottom: 18px;
        padding-bottom: 18px;
        border-bottom: 1px solid #efefef;
    }
    .filter-block-title {
        display: block;
        font-size: 14.5px;
        font-weight: 700;
        color: #21838e;
        margin-bottom: 14px;
    }
    .dual-range-wrap {
        position: relative;
        width: 100%;
        height: 24px;
        display: flex;
        align-items: center;
    }
    .dual-range-track {
        position: absolute;
        left: 0;
        right: 0;
        height: 4px;
        background: #e4e0dc;
        border-radius: 4px;
        z-index: 1;
    }
    .dual-range-fill {
        position: absolute;
        height: 4px;
        background: #d9822b;
        border-radius: 4px;
        z-index: 2;
    }
    .mimishi-sidebar input[type="range"].dual-range-input {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        height: 24px;
        margin: 0;
        padding: 0;
        border: none !important;
        box-shadow: none !important;
        outline: none !important;
        background: transparent !important;
        pointer-events: none;
        -webkit-appearance: none;
        appearance: none;
        z-index: 3;
    }
    .mimishi-sidebar input[type="range"].dual-range-input::-webkit-slider-runnable-track {
        background: transparent;
        border: none;
        height: 4px;
    }
    .mimishi-sidebar input[type="range"].dual-range-input::-moz-range-track {
        background: transparent;
        border: none;
        height: 4px;
    }
    .mimishi-sidebar input[type="range"].dual-range-input::-webkit-slider-thumb {
        pointer-events: auto;
        -webkit-appearance: none;
        appearance: none;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #278089;
        cursor: pointer;
        border: 2px solid #ffffff;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.22);
        margin-top: -7px;
        transition: transform 0.15s ease;
    }
    .mimishi-sidebar input[type="range"].dual-range-input::-webkit-slider-thumb:hover {
        transform: scale(1.15);
    }
    .mimishi-sidebar input[type="range"].dual-range-input::-moz-range-thumb {
        pointer-events: auto;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #278089;
        cursor: pointer;
        border: 2px solid #ffffff;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.22);
    }
    .price-range-readout {
        text-align: center;
        font-size: 14px;
        font-weight: 500;
        color: #55504c;
        margin-top: 8px;
    }

    /* BOTÓN REMOVER FILTROS */
    .btn-remove-filters {
        display: block;
        width: 100%;
        margin-top: 14px;
        padding: 9px 18px;
        border-radius: 50px;
        background: #d9822b;
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        text-align: center;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: background 0.2s ease;
    }
    .btn-remove-filters:hover {
        background: #c26f1d;
        color: #ffffff;
    }

    /* SOLO CON STOCK */
    .stock-auto-check {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 14px;
        font-weight: 500;
        color: #55504c;
        padding-bottom: 18px;
        margin-bottom: 14px;
        border-bottom: 1px solid #efefef;
        cursor: pointer;
        transition: color 0.2s ease;
    }
    .stock-auto-check:hover {
        color: #278089;
    }
    .stock-auto-check input {
        width: 16px;
        height: 16px;
        accent-color: #278089;
        cursor: pointer;
    }

    /* RADIOS LIMPIOS (USADOS EN "QUIERO...", "POR SEXO" Y "FILTRAR POR") */
    .filtrar-por-box {
        padding-top: 4px;
        padding-bottom: 18px;
        margin-bottom: 14px;
        border-bottom: 1px solid #efefef;
    }
    .filtrar-por-list {
        display: flex;
        flex-direction: column;
        gap: 11px;
    }
    .filtrar-radio-row {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        font-weight: 400;
        color: #66605b;
        cursor: pointer;
        transition: color 0.2s ease;
    }
    .filtrar-radio-row:hover {
        color: #278089;
    }
    .filtrar-radio-row input[type="radio"] {
        appearance: none;
        -webkit-appearance: none;
        width: 18px;
        height: 18px;
        border: 1.5px solid #d5d0cb;
        border-radius: 50%;
        background: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }
    .filtrar-radio-row input[type="radio"]:checked {
        border-color: #278089;
        background-color: #278089;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12'%3E%3Cpath fill='none' stroke='%23ffffff' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' d='M2.5 6.2L5 8.7L9.5 3.5'/%3E%3C/svg%3E");
        background-size: 11px 11px;
        background-repeat: no-repeat;
        background-position: center;
    }
    .filtrar-radio-row input[type="radio"]:checked + span {
        color: #2f2c2a;
        font-weight: 600;
    }

    /* SECCIÓN DE MARCAS */
    .brands-filter-box {
        padding-top: 4px;
        padding-bottom: 18px;
        margin-bottom: 12px;
        border-bottom: 1px solid #efefef;
    }
    .brands-list {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }
    .brand-option-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 5px 6px;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.2s ease, opacity 0.2s ease;
    }
    .brand-option-row:hover {
        background-color: #ffffff;
    }
    .brand-option-row.brand-zero-count {
        opacity: 0.55;
    }
    .brand-left-check {
        display: flex;
        align-items: center;
        gap: 9px;
        font-size: 14px;
        font-weight: 500;
        color: #55504c;
        transition: color 0.2s ease;
    }
    .brand-option-row:hover .brand-left-check {
        color: #d9822b;
    }
    .brand-left-check input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: #278089;
        cursor: pointer;
    }
    .brand-left-check input[type="checkbox"]:checked + span.brand-name-text {
        color: #d9822b;
        font-weight: 700;
    }
    .brand-count-badge {
        font-size: 12.5px;
        font-weight: 600;
        color: #278089;
    }
    .brand-logo-slot {
        width: 34px;
        height: 24px;
        border-radius: 4px;
        border: 1px dashed #e2dcd6;
        background: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        flex-shrink: 0;
    }
    .brand-logo-slot img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 2px;
    }
    .brand-logo-placeholder {
        font-size: 10px;
        font-weight: 700;
        color: #a89f98;
    }

    /* LISTA DE SUBCATEGORÍAS CON APARICIÓN/DESAPARICIÓN SUAVE DE LÍNEA */
    .sidebar-subcat-list {
        list-style: none;
        padding: 2px 0 0;
        margin: 0;
        display: flex;
        flex-direction: column;
    }
    .sidebar-subcat-list li a {
        display: block;
        padding: 11px 2px;
        font-size: 14px;
        font-weight: 400;
        color: #66605b;
        text-decoration: none;
        border-bottom: 1.5px solid transparent;
        transition: color 0.22s ease, border-bottom-color 0.25s ease;
    }
    .sidebar-subcat-list li a:hover {
        color: #e2913b;
        border-bottom-color: #8a2c3b;
    }
    .sidebar-subcat-list li a.active {
        color: #e2913b;
        font-weight: 600;
        border-bottom-color: #8a2c3b;
    }

    /* BARRA SUPERIOR DERECHA: ORDEN PREDETERMINADO COMPACTO A LA DERECHA Y SIN BORDE */
    .catalog-top-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    .results-count {
        font-size: 13.5px;
        color: #8c8580;
        margin: 0;
    }
    .top-sort-wrap {
        margin-left: auto;
    }
    select.top-sort-select {
        width: auto !important;
        min-width: 210px;
        max-width: 260px;
        padding: 6px 28px 6px 8px !important;
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
        background-color: transparent !important;
        color: #55504c !important;
        font-size: 13.5px !important;
        font-weight: 500 !important;
        cursor: pointer;
        text-align: right;
        text-align-last: right;
        transition: color 0.2s ease;
    }
    select.top-sort-select:hover,
    select.top-sort-select:focus {
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
        color: #278089 !important;
    }
    select.top-sort-select option {
        text-align: left;
        background: #ffffff;
        color: #4a4542;
    }

    /* GRILLA DE 4 COLUMNAS CON CUADROS BLANCOS PUROS RESALTANDO SOBRE EL FONDO GRIS CLARITO */
    .mimishi-products-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 20px 18px;
    }
    .mimishi-product-card {
        position: relative;
        background: #ffffff;
        border: none;
        border-radius: 4px;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 16px 14px 20px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .mimishi-product-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.04);
    }

    /* BADGE CIRCULAR ROJO DE DESCUENTO (Ahorras X%) */
    .discount-circle-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 4;
        background: #d32f2f;
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        padding: 11px 8px;
        border-radius: 50%;
        line-height: 1.1;
        box-shadow: 0 3px 10px rgba(211, 47, 47, 0.25);
    }

    .mimishi-product-img {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 215px;
        background: #ffffff;
        overflow: hidden;
        text-decoration: none;
        margin-bottom: 12px;
    }
    .mimishi-product-img img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 6px;
        transition: transform 0.3s ease;
    }
    .mimishi-product-card:hover .mimishi-product-img img {
        transform: scale(1.04);
    }
    .mimishi-product-img .fallback {
        font-size: 56px;
    }

    /* FRANJA AGOTADO SOBRE LA IMAGEN */
    .sold-out-strip {
        position: absolute;
        bottom: 4px;
        left: 0;
        right: 0;
        background: rgba(255, 255, 255, 0.94);
        color: #666666;
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        padding: 6px 0;
        border-top: 1px solid #f2f2f2;
        border-bottom: 1px solid #f2f2f2;
    }

    .mimishi-product-body {
        width: 100%;
        padding: 0 4px;
        display: flex;
        flex-direction: column;
        align-items: center;
        flex: 1;
    }
    .mimishi-product-body h3 {
        font-size: 14.5px;
        font-weight: 600;
        color: #4a4542;
        margin: 0 0 6px;
        line-height: 1.38;
        min-height: 40px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        transition: color 0.2s ease;
    }
    .mimishi-product-card:hover .mimishi-product-body h3 {
        color: #278089;
    }
    .prod-presentation {
        font-size: 12.5px;
        color: #8c8580;
        margin-bottom: 8px;
    }
    .prod-price-row {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-top: auto;
        margin-bottom: 12px;
    }
    .prod-old-price {
        font-size: 13px;
        color: #b0a9a4;
        text-decoration: line-through;
    }
    .prod-current-price {
        font-size: 15px;
        font-weight: 800;
        color: #c62828;
    }

    /* BOTÓN TURQUESA REDONDEADO */
    .btn-view-product {
        display: inline-block;
        min-width: 148px;
        text-align: center;
        background: #278089;
        color: #ffffff;
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 13px;
        text-decoration: none;
        transition: background 0.2s ease;
    }
    .btn-view-product:hover {
        background: #1c656d;
        color: #ffffff;
    }

    @media (max-width: 1120px) {
        .mimishi-products-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }
    @media (max-width: 860px) {
        .mimishi-catalog-layout {
            grid-template-columns: 1fr;
        }
        .mimishi-sidebar {
            position: static;
        }
        .mimishi-products-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 480px) {
        .mimishi-products-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<!-- BANNER SUPERIOR CUBRIENDO DE IZQUIERDA A DERECHA -->
<section class="category-hero-banner">
    <img class="hero-bg-img"
         src="{{ asset($bannerActual['imagen']) }}"
         alt="{{ $bannerActual['titulo'] }}"
         onerror="this.style.display='none';">
    <div class="category-hero-inner">
        <div class="category-hero-card">
            <h1>{{ $bannerActual['titulo'] }}</h1>
            <p>{{ $bannerActual['descripcion'] }}</p>
        </div>
    </div>
</section>

<!-- BREADCRUMB (Inicio / Categoría / Subcategoría) -->
<nav class="catalog-breadcrumb-bar" aria-label="Ruta de navegación">
    <a href="{{ route('home') }}">Inicio</a>
    <span>/</span>
    @if($categoriaActual)
        <a href="{{ route('productos.index', ['categoria' => $categoriaActual->id]) }}">{{ $categoriaActual->nombre }}</a>
    @else
        <a href="{{ route('productos.index') }}">Catálogo</a>
    @endif
    @if(!empty($subcategoriaActiva))
        <span>/</span>
        <span>{{ $subcategoriaActiva }}</span>
    @endif
</nav>

<div class="mimishi-catalog-wrap">
    <!-- SUPERFICIE GRIS MUY CLARITA Y SIN CONTORNO -->
    <div class="mimishi-catalog-surface">
        <div class="mimishi-catalog-layout">
            <!-- PANEL IZQUIERDO DE FILTROS -->
            <aside class="mimishi-sidebar">
                @if(!$esSeccionRopa && !$esSeccionTreats)
                    <div class="sidebar-section-header {{ $esSeccionRascadores ? 'header-rascador' : '' }}">
                        <span class="cat-icon">🐱</span>
                        @if($esSeccionRascadores)
                            <span>Filtra y encuentra tu<br>rascador favorito:</span>
                        @else
                            <span>Categorías de productos<br>para gatos</span>
                        @endif
                    </div>
                @endif

                <form method="GET" action="{{ route('productos.index') }}" id="autoFilterForm">
                    @if(!empty($filtros['categoria']))
                        <input type="hidden" name="categoria" value="{{ $filtros['categoria'] }}">
                    @endif
                    @if(!empty($subcategoriaActiva))
                        <input type="hidden" name="subcategoria" value="{{ $subcategoriaActiva }}">
                    @endif
                    @php
                        $marcasActivasParaBuscar = [];
                        if ($tieneMarcasDisponibles) {
                            $reqMarcas = array_map('mb_strtolower', (array) request('marcas', []));
                            foreach ($marcasOpciones as $mOpc) {
                                if (in_array(mb_strtolower($mOpc['nombre']), $reqMarcas, true)) {
                                    $marcasActivasParaBuscar[] = $mOpc['buscar'] ?? $mOpc['nombre'];
                                }
                            }
                        }

                        $terminoBusquedaActual = trim(implode(' ', array_filter([
                            $subcategoriaActiva,
                            $alimentoEdadActiva,
                            ...$snacksSaboresActivos,
                            ...$snacksTexturasActivas,
                            ...$lechesTiposActivos,
                            ...$lechesEtapasActivas,
                            ...$lechesPresentacionesActivas,
                            ...$arenaAglomeranteAromasActivos,
                            ...$arenaAglomerantePesosActivos,
                            ...$arenaAglomeranteGranosActivos,
                            ...$arenaSiliceAromasActivos,
                            ...$arenaSilicePresentacionesActivas,
                            ...$arenaBioMaterialesActivos,
                            ...$arenaBioAromasActivos,
                            ...$arenerosTiposActivos,
                            ...$arenerosTamanosActivos,
                            ...$camasCuevaMaterialesActivos,
                            ...$camasCuevaFormasActivas,
                            ...$camasCuevaColoresActivos,
                            ...$camasAcolchadasEstilosActivos,
                            ...$camasAcolchadasTamanosActivos,
                            ...$camasAcolchadasColoresActivos,
                            ...$hamacasSujecionActivos,
                            ...$hamacasDisenoActivos,
                            ...$hamacasPesoActivos,
                            ...$mantasTiposActivos,
                            ...$mantasTamanosActivos,
                            ...$mantasColoresActivos,
                            ...$cepillosTiposActivos,
                            ...$cepillosPeloActivos,
                            ...$shampooTiposActivos,
                            ...$shampooBeneficiosActivos,
                            ...$cortaunasTiposActivos,
                            ...$dentalFormatosActivos,
                            ...$dentalSaboresActivos,
                            ...$canasTiposActivos,
                            ...$canasCaracteristicasActivas,
                            ...$pelotasTiposActivos,
                            ...$pelotasCaracteristicasActivas,
                            ...$ratonesTiposActivos,
                            ...$ratonesCaracteristicasActivas,
                            ...$tunelesDisenoActivos,
                            ...$tunelesMaterialActivos,
                            $tipoComederoActivo,
                            $rascadorMaterialActivo,
                            ...$rascadorColoresActivos,
                            ...$rascadorTiposActivos,
                            $ropaSexoActivo,
                            ...$ropaTiposActivos,
                            $ropaTallaActiva,
                            $treatsSaborActivo,
                            ...$marcasActivasParaBuscar,
                        ])));
                    @endphp
                    @if(!empty($terminoBusquedaActual))
                        <input type="hidden" name="buscar" id="inputBuscarCombinado" value="{{ $terminoBusquedaActual }}">
                    @endif
                    <input type="hidden" name="orden" id="inputOrdenHidden" value="{{ $filtros['orden'] ?? 'nombre' }}">

                    <!-- BLOQUES EXCLUSIVOS DE ALIMENTO SECO: MARCAS (FLECHITA) + POR EDAD ARRIBA DE PRECIO -->
                    @if($esSeccionAlimentoSeco)
                        @php
                            $marcasSecoAbierto = !empty($marcasSeleccionadas);
                        @endphp
                        <div class="alimentos-brands-section">
                            <button type="button"
                                    class="rascador-brands-toggle {{ $marcasSecoAbierto ? 'is-open' : '' }}"
                                    id="btnToggleSecoMarcas"
                                    aria-expanded="{{ $marcasSecoAbierto ? 'true' : 'false' }}">
                                <span>Marcas</span>
                                <span class="toggle-arrow" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </button>

                            <div class="rascador-brands-body {{ $marcasSecoAbierto ? '' : 'is-collapsed' }}" id="panelSecoMarcas">
                                <div class="brands-list">
                                    @foreach($marcasOpciones as $marca)
                                        @php
                                            $mLower = mb_strtolower($marca['nombre']);
                                            $estaMarcada = in_array($mLower, $marcasSeleccionadas, true);
                                        @endphp
                                        <label class="brand-option-row">
                                            <span class="brand-left-check">
                                                <input type="checkbox"
                                                       name="marcas[]"
                                                       value="{{ $marca['nombre'] }}"
                                                       data-search-term="{{ $marca['buscar'] ?? $marca['nombre'] }}"
                                                       class="brand-checkbox"
                                                       @checked($estaMarcada)>
                                                <span class="brand-name-text">{{ $marca['nombre'] }}</span>
                                            </span>

                                            <span class="brand-logo-slot" title="Logo {{ $marca['nombre'] }}">
                                                <img src="{{ asset($marca['logo']) }}"
                                                     alt="{{ $marca['nombre'] }}"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                                <span class="brand-logo-placeholder" style="display:none;">{{ $marca['sigla'] }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- POR EDAD -->
                        <div class="alimentos-edad-section last-before-price">
                            <span class="alimentos-edad-title">Por edad</span>
                            <div class="filtrar-por-list">
                                @foreach($alimentosEdadesOpciones as $edadOpc)
                                    <label class="alimentos-edad-row">
                                        <input type="radio"
                                               name="alimento_edad"
                                               value="{{ $edadOpc }}"
                                               class="alimento-edad-radio"
                                               data-was-checked="{{ mb_strtolower($alimentoEdadActiva) === mb_strtolower($edadOpc) ? '1' : '0' }}"
                                               @checked(mb_strtolower($alimentoEdadActiva) === mb_strtolower($edadOpc))>
                                        <span>{{ $edadOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- BLOQUE EXCLUSIVO DE ALIMENTO HÚMEDO: SOLO MARCAS (DESPLEGABLE CON FLECHITA) ARRIBA DE PRECIO -->
                    @if($esSeccionAlimentoHumedo)
                        @php
                            $marcasHumedoAbierto = !empty($marcasSeleccionadas);
                        @endphp
                        <div class="alimentos-brands-section last-before-price">
                            <button type="button"
                                    class="rascador-brands-toggle {{ $marcasHumedoAbierto ? 'is-open' : '' }}"
                                    id="btnToggleHumedoMarcas"
                                    aria-expanded="{{ $marcasHumedoAbierto ? 'true' : 'false' }}">
                                <span>Marcas</span>
                                <span class="toggle-arrow" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </button>

                            <div class="rascador-brands-body {{ $marcasHumedoAbierto ? '' : 'is-collapsed' }}" id="panelHumedoMarcas">
                                <div class="brands-list">
                                    @foreach($marcasOpciones as $marca)
                                        @php
                                            $mLower = mb_strtolower($marca['nombre']);
                                            $estaMarcada = in_array($mLower, $marcasSeleccionadas, true);
                                        @endphp
                                        <label class="brand-option-row">
                                            <span class="brand-left-check">
                                                <input type="checkbox"
                                                       name="marcas[]"
                                                       value="{{ $marca['nombre'] }}"
                                                       data-search-term="{{ $marca['buscar'] ?? $marca['nombre'] }}"
                                                       class="brand-checkbox"
                                                       @checked($estaMarcada)>
                                                <span class="brand-name-text">{{ $marca['nombre'] }}</span>
                                            </span>

                                            <span class="brand-logo-slot" title="Logo {{ $marca['nombre'] }}">
                                                <img src="{{ asset($marca['logo']) }}"
                                                     alt="{{ $marca['nombre'] }}"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                                <span class="brand-logo-placeholder" style="display:none;">{{ $marca['sigla'] }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- BLOQUES EXCLUSIVOS DE SNACKS: MARCAS + POR EDAD + SABOR + TEXTURA ARRIBA DE PRECIO -->
                    @if($esSeccionSnacks)
                        @php
                            $marcasSnacksAbierto = !empty($marcasSeleccionadas);
                            $saborSnacksAbierto = !empty($snacksSaboresActivos);
                            $texturaSnacksAbierto = !empty($snacksTexturasActivas);
                        @endphp

                        <!-- MARCAS (DESPLEGABLE CON FLECHITA) -->
                        <div class="alimentos-brands-section">
                            <button type="button"
                                    class="rascador-brands-toggle {{ $marcasSnacksAbierto ? 'is-open' : '' }}"
                                    id="btnToggleSnacksMarcas"
                                    aria-expanded="{{ $marcasSnacksAbierto ? 'true' : 'false' }}">
                                <span>Marcas</span>
                                <span class="toggle-arrow" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </button>

                            <div class="rascador-brands-body {{ $marcasSnacksAbierto ? '' : 'is-collapsed' }}" id="panelSnacksMarcas">
                                <div class="brands-list">
                                    @foreach($marcasOpciones as $marca)
                                        @php
                                            $mLower = mb_strtolower($marca['nombre']);
                                            $estaMarcada = in_array($mLower, $marcasSeleccionadas, true);
                                        @endphp
                                        <label class="brand-option-row">
                                            <span class="brand-left-check">
                                                <input type="checkbox"
                                                       name="marcas[]"
                                                       value="{{ $marca['nombre'] }}"
                                                       data-search-term="{{ $marca['buscar'] ?? $marca['nombre'] }}"
                                                       class="brand-checkbox"
                                                       @checked($estaMarcada)>
                                                <span class="brand-name-text">{{ $marca['nombre'] }}</span>
                                            </span>

                                            <span class="brand-logo-slot" title="Logo {{ $marca['nombre'] }}">
                                                <img src="{{ asset($marca['logo']) }}"
                                                     alt="{{ $marca['nombre'] }}"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                                <span class="brand-logo-placeholder" style="display:none;">{{ $marca['sigla'] }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- POR EDAD -->
                        <div class="alimentos-edad-section">
                            <span class="alimentos-edad-title">Por edad</span>
                            <div class="filtrar-por-list">
                                @foreach($alimentosEdadesOpciones as $edadOpc)
                                    <label class="alimentos-edad-row">
                                        <input type="radio"
                                               name="alimento_edad"
                                               value="{{ $edadOpc }}"
                                               class="alimento-edad-radio"
                                               data-was-checked="{{ mb_strtolower($alimentoEdadActiva) === mb_strtolower($edadOpc) ? '1' : '0' }}"
                                               @checked(mb_strtolower($alimentoEdadActiva) === mb_strtolower($edadOpc))>
                                        <span>{{ $edadOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- SABOR (DESPLEGABLE CON FLECHITA) -->
                        <div class="alimentos-accordion-section">
                            <button type="button"
                                    class="rascador-brands-toggle {{ $saborSnacksAbierto ? 'is-open' : '' }}"
                                    id="btnToggleSnacksSabor"
                                    aria-expanded="{{ $saborSnacksAbierto ? 'true' : 'false' }}">
                                <span>Sabor</span>
                                <span class="toggle-arrow" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </button>

                            <div class="rascador-brands-body {{ $saborSnacksAbierto ? '' : 'is-collapsed' }}" id="panelSnacksSabor">
                                <div class="humedo-check-list">
                                    @foreach($snacksSaboresOpciones as $saborSnack)
                                        @php
                                            $saborChecked = in_array(mb_strtolower($saborSnack), $snacksSaboresActivos, true);
                                        @endphp
                                        <label class="humedo-check-row">
                                            <input type="checkbox"
                                                   name="snacks_sabores[]"
                                                   value="{{ $saborSnack }}"
                                                   class="snacks-sabor-check"
                                                   @checked($saborChecked)>
                                            <span>{{ $saborSnack }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- TEXTURA (DESPLEGABLE CON FLECHITA) -->
                        <div class="alimentos-accordion-section last-before-price">
                            <button type="button"
                                    class="rascador-brands-toggle {{ $texturaSnacksAbierto ? 'is-open' : '' }}"
                                    id="btnToggleSnacksTextura"
                                    aria-expanded="{{ $texturaSnacksAbierto ? 'true' : 'false' }}">
                                <span>Textura</span>
                                <span class="toggle-arrow" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </button>

                            <div class="rascador-brands-body {{ $texturaSnacksAbierto ? '' : 'is-collapsed' }}" id="panelSnacksTextura">
                                <div class="humedo-check-list">
                                    @foreach($snacksTexturasOpciones as $texturaSnack)
                                        @php
                                            $texturaChecked = in_array(mb_strtolower($texturaSnack), $snacksTexturasActivas, true);
                                        @endphp
                                        <label class="humedo-check-row">
                                            <input type="checkbox"
                                                   name="snacks_texturas[]"
                                                   value="{{ $texturaSnack }}"
                                                   class="snacks-textura-check"
                                                   @checked($texturaChecked)>
                                            <span>{{ $texturaSnack }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- BLOQUES EXCLUSIVOS DE LECHES Y FÓRMULAS ARRIBA DE PRECIO -->
                    @if($esSeccionLeches)
                        @php
                            $marcasLechesAbierto = !empty($marcasSeleccionadas);
                        @endphp

                        <!-- MARCAS (DESPLEGABLE CON FLECHITA) -->
                        <div class="alimentos-brands-section">
                            <button type="button"
                                    class="rascador-brands-toggle {{ $marcasLechesAbierto ? 'is-open' : '' }}"
                                    id="btnToggleLechesMarcas"
                                    aria-expanded="{{ $marcasLechesAbierto ? 'true' : 'false' }}">
                                <span>Marcas</span>
                                <span class="toggle-arrow" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </button>

                            <div class="rascador-brands-body {{ $marcasLechesAbierto ? '' : 'is-collapsed' }}" id="panelLechesMarcas">
                                <div class="brands-list">
                                    @foreach($marcasOpciones as $marca)
                                        @php
                                            $mLower = mb_strtolower($marca['nombre']);
                                            $estaMarcada = in_array($mLower, $marcasSeleccionadas, true);
                                        @endphp
                                        <label class="brand-option-row">
                                            <span class="brand-left-check">
                                                <input type="checkbox"
                                                       name="marcas[]"
                                                       value="{{ $marca['nombre'] }}"
                                                       data-search-term="{{ $marca['buscar'] ?? $marca['nombre'] }}"
                                                       class="brand-checkbox"
                                                       @checked($estaMarcada)>
                                                <span class="brand-name-text">{{ $marca['nombre'] }}</span>
                                            </span>

                                            <span class="brand-logo-slot" title="Logo {{ $marca['nombre'] }}">
                                                <img src="{{ asset($marca['logo']) }}"
                                                     alt="{{ $marca['nombre'] }}"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                                <span class="brand-logo-placeholder" style="display:none;">{{ $marca['sigla'] }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- TIPO DE PRODUCTO -->
                        <div class="alimentos-accordion-section">
                            <span class="alimentos-edad-title">Tipo de producto</span>
                            <div class="humedo-check-list">
                                @foreach($lechesTiposProductoOpciones as $tipoLeche)
                                    @php
                                        $tipoLecheChecked = in_array(mb_strtolower($tipoLeche), $lechesTiposActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="leches_tipos[]"
                                               value="{{ $tipoLeche }}"
                                               class="leches-tipo-check"
                                               @checked($tipoLecheChecked)>
                                        <span>{{ $tipoLeche }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- ETAPAS DE USO -->
                        <div class="alimentos-accordion-section">
                            <span class="alimentos-edad-title">Etapas de uso</span>
                            <div class="humedo-check-list">
                                @foreach($lechesEtapasUsoOpciones as $etapaLeche)
                                    @php
                                        $etapaLecheChecked = in_array(mb_strtolower($etapaLeche), $lechesEtapasActivas, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="leches_etapas[]"
                                               value="{{ $etapaLeche }}"
                                               class="leches-etapa-check"
                                               @checked($etapaLecheChecked)>
                                        <span>{{ $etapaLeche }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- PRESENTACIÓN -->
                        <div class="alimentos-accordion-section last-before-price">
                            <span class="alimentos-edad-title">Presentación</span>
                            <div class="humedo-check-list">
                                @foreach($lechesPresentacionesOpciones as $presLeche)
                                    @php
                                        $presLecheChecked = in_array(mb_strtolower($presLeche), $lechesPresentacionesActivas, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="leches_presentaciones[]"
                                               value="{{ $presLeche }}"
                                               class="leches-presentacion-check"
                                               @checked($presLecheChecked)>
                                        <span>{{ $presLeche }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- ========================================================= -->
                    <!-- BLOQUES EXCLUSIVOS DE ARENAS SANITARIAS (4 SUBCATEGORÍAS) -->
                    <!-- ========================================================= -->

                    <!-- 1. ARENA AGLOMERANTE: MARCAS + AROMA + PESO + TIPO DE GRANO -->
                    @if($esSeccionArenaAglomerante)
                        @php
                            $marcasArenaAglomAbierto = !empty($marcasSeleccionadas);
                        @endphp

                        <div class="alimentos-brands-section">
                            <button type="button"
                                    class="rascador-brands-toggle {{ $marcasArenaAglomAbierto ? 'is-open' : '' }}"
                                    id="btnToggleArenaAglomMarcas"
                                    aria-expanded="{{ $marcasArenaAglomAbierto ? 'true' : 'false' }}">
                                <span>Marcas</span>
                                <span class="toggle-arrow" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </button>

                            <div class="rascador-brands-body {{ $marcasArenaAglomAbierto ? '' : 'is-collapsed' }}" id="panelArenaAglomMarcas">
                                <div class="brands-list">
                                    @foreach($marcasOpciones as $marca)
                                        @php
                                            $mLower = mb_strtolower($marca['nombre']);
                                            $estaMarcada = in_array($mLower, $marcasSeleccionadas, true);
                                        @endphp
                                        <label class="brand-option-row">
                                            <span class="brand-left-check">
                                                <input type="checkbox"
                                                       name="marcas[]"
                                                       value="{{ $marca['nombre'] }}"
                                                       data-search-term="{{ $marca['buscar'] ?? $marca['nombre'] }}"
                                                       class="brand-checkbox"
                                                       @checked($estaMarcada)>
                                                <span class="brand-name-text">{{ $marca['nombre'] }}</span>
                                            </span>

                                            <span class="brand-logo-slot" title="Logo {{ $marca['nombre'] }}">
                                                <img src="{{ asset($marca['logo']) }}"
                                                     alt="{{ $marca['nombre'] }}"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                                <span class="brand-logo-placeholder" style="display:none;">{{ $marca['sigla'] }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="alimentos-accordion-section">
                            <span class="alimentos-edad-title">Aroma</span>
                            <div class="humedo-check-list">
                                @foreach($arenaAglomeranteAromasOpciones as $aromaOpc)
                                    @php
                                        $aromaChecked = in_array(mb_strtolower($aromaOpc), $arenaAglomeranteAromasActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="arena_aglom_aromas[]"
                                               value="{{ $aromaOpc }}"
                                               class="arena-aglom-aroma-check"
                                               @checked($aromaChecked)>
                                        <span>{{ $aromaOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="alimentos-accordion-section">
                            <span class="alimentos-edad-title">Peso</span>
                            <div class="humedo-check-list">
                                @foreach($arenaAglomerantePesosOpciones as $pesoOpc)
                                    @php
                                        $pesoChecked = in_array(mb_strtolower($pesoOpc), $arenaAglomerantePesosActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="arena_aglom_pesos[]"
                                               value="{{ $pesoOpc }}"
                                               class="arena-aglom-peso-check"
                                               @checked($pesoChecked)>
                                        <span>{{ $pesoOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="alimentos-accordion-section last-before-price">
                            <span class="alimentos-edad-title">Tipo de grano</span>
                            <div class="humedo-check-list">
                                @foreach($arenaAglomeranteGranosOpciones as $granoOpc)
                                    @php
                                        $granoChecked = in_array(mb_strtolower($granoOpc), $arenaAglomeranteGranosActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="arena_aglom_granos[]"
                                               value="{{ $granoOpc }}"
                                               class="arena-aglom-grano-check"
                                               @checked($granoChecked)>
                                        <span>{{ $granoOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- 2. ARENA DE SÍLICE: MARCAS + AROMA + PRESENTACIÓN -->
                    @if($esSeccionArenaSilice)
                        @php
                            $marcasArenaSiliceAbierto = !empty($marcasSeleccionadas);
                        @endphp

                        <div class="alimentos-brands-section">
                            <button type="button"
                                    class="rascador-brands-toggle {{ $marcasArenaSiliceAbierto ? 'is-open' : '' }}"
                                    id="btnToggleArenaSiliceMarcas"
                                    aria-expanded="{{ $marcasArenaSiliceAbierto ? 'true' : 'false' }}">
                                <span>Marcas</span>
                                <span class="toggle-arrow" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </button>

                            <div class="rascador-brands-body {{ $marcasArenaSiliceAbierto ? '' : 'is-collapsed' }}" id="panelArenaSiliceMarcas">
                                <div class="brands-list">
                                    @foreach($marcasOpciones as $marca)
                                        @php
                                            $mLower = mb_strtolower($marca['nombre']);
                                            $estaMarcada = in_array($mLower, $marcasSeleccionadas, true);
                                        @endphp
                                        <label class="brand-option-row">
                                            <span class="brand-left-check">
                                                <input type="checkbox"
                                                       name="marcas[]"
                                                       value="{{ $marca['nombre'] }}"
                                                       data-search-term="{{ $marca['buscar'] ?? $marca['nombre'] }}"
                                                       class="brand-checkbox"
                                                       @checked($estaMarcada)>
                                                <span class="brand-name-text">{{ $marca['nombre'] }}</span>
                                            </span>

                                            <span class="brand-logo-slot" title="Logo {{ $marca['nombre'] }}">
                                                <img src="{{ asset($marca['logo']) }}"
                                                     alt="{{ $marca['nombre'] }}"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                                <span class="brand-logo-placeholder" style="display:none;">{{ $marca['sigla'] }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="alimentos-accordion-section">
                            <span class="alimentos-edad-title">Aroma</span>
                            <div class="humedo-check-list">
                                @foreach($arenaSiliceAromasOpciones as $aromaSiliceOpc)
                                    @php
                                        $aromaSiliceChecked = in_array(mb_strtolower($aromaSiliceOpc), $arenaSiliceAromasActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="arena_silice_aromas[]"
                                               value="{{ $aromaSiliceOpc }}"
                                               class="arena-silice-aroma-check"
                                               @checked($aromaSiliceChecked)>
                                        <span>{{ $aromaSiliceOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="alimentos-accordion-section last-before-price">
                            <span class="alimentos-edad-title">Presentación</span>
                            <div class="humedo-check-list">
                                @foreach($arenaSilicePresentacionesOpciones as $presSiliceOpc)
                                    @php
                                        $presSiliceChecked = in_array(mb_strtolower($presSiliceOpc), $arenaSilicePresentacionesActivas, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="arena_silice_presentaciones[]"
                                               value="{{ $presSiliceOpc }}"
                                               class="arena-silice-pres-check"
                                               @checked($presSiliceChecked)>
                                        <span>{{ $presSiliceOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- 3. ARENA BIODEGRADABLE: MARCAS + MATERIAL BASE + AROMA -->
                    @if($esSeccionArenaBiodegradable)
                        @php
                            $marcasArenaBioAbierto = !empty($marcasSeleccionadas);
                        @endphp

                        <div class="alimentos-brands-section">
                            <button type="button"
                                    class="rascador-brands-toggle {{ $marcasArenaBioAbierto ? 'is-open' : '' }}"
                                    id="btnToggleArenaBioMarcas"
                                    aria-expanded="{{ $marcasArenaBioAbierto ? 'true' : 'false' }}">
                                <span>Marcas</span>
                                <span class="toggle-arrow" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </button>

                            <div class="rascador-brands-body {{ $marcasArenaBioAbierto ? '' : 'is-collapsed' }}" id="panelArenaBioMarcas">
                                <div class="brands-list">
                                    @foreach($marcasOpciones as $marca)
                                        @php
                                            $mLower = mb_strtolower($marca['nombre']);
                                            $estaMarcada = in_array($mLower, $marcasSeleccionadas, true);
                                        @endphp
                                        <label class="brand-option-row">
                                            <span class="brand-left-check">
                                                <input type="checkbox"
                                                       name="marcas[]"
                                                       value="{{ $marca['nombre'] }}"
                                                       data-search-term="{{ $marca['buscar'] ?? $marca['nombre'] }}"
                                                       class="brand-checkbox"
                                                       @checked($estaMarcada)>
                                                <span class="brand-name-text">{{ $marca['nombre'] }}</span>
                                            </span>

                                            <span class="brand-logo-slot" title="Logo {{ $marca['nombre'] }}">
                                                <img src="{{ asset($marca['logo']) }}"
                                                     alt="{{ $marca['nombre'] }}"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                                <span class="brand-logo-placeholder" style="display:none;">{{ $marca['sigla'] }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="alimentos-accordion-section">
                            <span class="alimentos-edad-title">Material base</span>
                            <div class="humedo-check-list">
                                @foreach($arenaBiodegradableMaterialesOpciones as $matBioOpc)
                                    @php
                                        $matBioChecked = in_array(mb_strtolower($matBioOpc), $arenaBioMaterialesActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="arena_bio_materiales[]"
                                               value="{{ $matBioOpc }}"
                                               class="arena-bio-material-check"
                                               @checked($matBioChecked)>
                                        <span>{{ $matBioOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="alimentos-accordion-section last-before-price">
                            <span class="alimentos-edad-title">Aroma</span>
                            <div class="humedo-check-list">
                                @foreach($arenaBiodegradableAromasOpciones as $aromaBioOpc)
                                    @php
                                        $aromaBioChecked = in_array(mb_strtolower($aromaBioOpc), $arenaBioAromasActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="arena_bio_aromas[]"
                                               value="{{ $aromaBioOpc }}"
                                               class="arena-bio-aroma-check"
                                               @checked($aromaBioChecked)>
                                        <span>{{ $aromaBioOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- 4. ARENEROS Y PALAS: MARCAS + TIPO DE PRODUCTO + TAMAÑO -->
                    @if($esSeccionAreneros)
                        @php
                            $marcasArenerosAbierto = !empty($marcasSeleccionadas);
                        @endphp

                        <div class="alimentos-brands-section">
                            <button type="button"
                                    class="rascador-brands-toggle {{ $marcasArenerosAbierto ? 'is-open' : '' }}"
                                    id="btnToggleArenerosMarcas"
                                    aria-expanded="{{ $marcasArenerosAbierto ? 'true' : 'false' }}">
                                <span>Marcas</span>
                                <span class="toggle-arrow" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </button>

                            <div class="rascador-brands-body {{ $marcasArenerosAbierto ? '' : 'is-collapsed' }}" id="panelArenerosMarcas">
                                <div class="brands-list">
                                    @foreach($marcasOpciones as $marca)
                                        @php
                                            $mLower = mb_strtolower($marca['nombre']);
                                            $estaMarcada = in_array($mLower, $marcasSeleccionadas, true);
                                        @endphp
                                        <label class="brand-option-row">
                                            <span class="brand-left-check">
                                                <input type="checkbox"
                                                       name="marcas[]"
                                                       value="{{ $marca['nombre'] }}"
                                                       data-search-term="{{ $marca['buscar'] ?? $marca['nombre'] }}"
                                                       class="brand-checkbox"
                                                       @checked($estaMarcada)>
                                                <span class="brand-name-text">{{ $marca['nombre'] }}</span>
                                            </span>

                                            <span class="brand-logo-slot" title="Logo {{ $marca['nombre'] }}">
                                                <img src="{{ asset($marca['logo']) }}"
                                                     alt="{{ $marca['nombre'] }}"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                                <span class="brand-logo-placeholder" style="display:none;">{{ $marca['sigla'] }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="alimentos-accordion-section">
                            <span class="alimentos-edad-title">Tipo de producto</span>
                            <div class="humedo-check-list">
                                @foreach($arenerosTiposProductoOpciones as $tipoAreneroOpc)
                                    @php
                                        $tipoAreneroChecked = in_array(mb_strtolower($tipoAreneroOpc), $arenerosTiposActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="areneros_tipos[]"
                                               value="{{ $tipoAreneroOpc }}"
                                               class="areneros-tipo-check"
                                               @checked($tipoAreneroChecked)>
                                        <span>{{ $tipoAreneroOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="alimentos-accordion-section last-before-price">
                            <span class="alimentos-edad-title">Tamaño</span>
                            <div class="humedo-check-list">
                                @foreach($arenerosTamanosOpciones as $tamanoAreneroOpc)
                                    @php
                                        $tamanoAreneroChecked = in_array(mb_strtolower($tamanoAreneroOpc), $arenerosTamanosActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="areneros_tamanos[]"
                                               value="{{ $tamanoAreneroOpc }}"
                                               class="areneros-tamano-check"
                                               @checked($tamanoAreneroChecked)>
                                        <span>{{ $tamanoAreneroOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- ========================================================= -->
                    <!-- BLOQUES EXCLUSIVOS DE CAMAS (4 SUBCATEGORÍAS)             -->
                    <!-- ========================================================= -->

                    <!-- 1. CAMAS CUEVA: MARCAS + MATERIAL + FORMA + COLOR -->
                    @if($esSeccionCamasCueva)
                        @php
                            $marcasCamasCuevaAbierto = !empty($marcasSeleccionadas);
                        @endphp

                        <div class="alimentos-brands-section">
                            <button type="button"
                                    class="rascador-brands-toggle {{ $marcasCamasCuevaAbierto ? 'is-open' : '' }}"
                                    id="btnToggleCamasCuevaMarcas"
                                    aria-expanded="{{ $marcasCamasCuevaAbierto ? 'true' : 'false' }}">
                                <span>Marcas</span>
                                <span class="toggle-arrow" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </button>

                            <div class="rascador-brands-body {{ $marcasCamasCuevaAbierto ? '' : 'is-collapsed' }}" id="panelCamasCuevaMarcas">
                                <div class="brands-list">
                                    @foreach($marcasOpciones as $marca)
                                        @php
                                            $mLower = mb_strtolower($marca['nombre']);
                                            $estaMarcada = in_array($mLower, $marcasSeleccionadas, true);
                                        @endphp
                                        <label class="brand-option-row">
                                            <span class="brand-left-check">
                                                <input type="checkbox"
                                                       name="marcas[]"
                                                       value="{{ $marca['nombre'] }}"
                                                       data-search-term="{{ $marca['buscar'] ?? $marca['nombre'] }}"
                                                       class="brand-checkbox"
                                                       @checked($estaMarcada)>
                                                <span class="brand-name-text">{{ $marca['nombre'] }}</span>
                                            </span>

                                            <span class="brand-logo-slot" title="Logo {{ $marca['nombre'] }}">
                                                <img src="{{ asset($marca['logo']) }}"
                                                     alt="{{ $marca['nombre'] }}"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                                <span class="brand-logo-placeholder" style="display:none;">{{ $marca['sigla'] }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="alimentos-accordion-section">
                            <span class="alimentos-edad-title">Material</span>
                            <div class="humedo-check-list">
                                @foreach($camasCuevaMaterialesOpciones as $matCuevaOpc)
                                    @php
                                        $matCuevaChecked = in_array(mb_strtolower($matCuevaOpc), $camasCuevaMaterialesActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="camas_cueva_materiales[]"
                                               value="{{ $matCuevaOpc }}"
                                               class="camas-cueva-material-check"
                                               @checked($matCuevaChecked)>
                                        <span>{{ $matCuevaOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="alimentos-accordion-section">
                            <span class="alimentos-edad-title">Forma</span>
                            <div class="humedo-check-list">
                                @foreach($camasCuevaFormasOpciones as $formaCuevaOpc)
                                    @php
                                        $formaCuevaChecked = in_array(mb_strtolower($formaCuevaOpc), $camasCuevaFormasActivas, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="camas_cueva_formas[]"
                                               value="{{ $formaCuevaOpc }}"
                                               class="camas-cueva-forma-check"
                                               @checked($formaCuevaChecked)>
                                        <span>{{ $formaCuevaOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="alimentos-accordion-section last-before-price">
                            <span class="alimentos-edad-title">Color</span>
                            <div class="color-swatches-grid">
                                @foreach($camasColoresOpciones as $colorCuevaOpc)
                                    @php
                                        $colorCuevaChecked = in_array(mb_strtolower($colorCuevaOpc['nombre']), $camasCuevaColoresActivos, true);
                                    @endphp
                                    <label class="color-swatch-label" title="{{ $colorCuevaOpc['nombre'] }}">
                                        <input type="checkbox"
                                               name="camas_cueva_colores[]"
                                               value="{{ $colorCuevaOpc['nombre'] }}"
                                               class="camas-cueva-color-check"
                                               @checked($colorCuevaChecked)>
                                        <span class="color-swatch-circle" style="background-color: {{ $colorCuevaOpc['hex'] }};"></span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- 2. CAMAS ACOLCHADAS: MARCAS + ESTILO + TAMAÑO + COLOR -->
                    @if($esSeccionCamasAcolchadas)
                        @php
                            $marcasCamasAcolchadasAbierto = !empty($marcasSeleccionadas);
                        @endphp

                        <div class="alimentos-brands-section">
                            <button type="button"
                                    class="rascador-brands-toggle {{ $marcasCamasAcolchadasAbierto ? 'is-open' : '' }}"
                                    id="btnToggleCamasAcolchadasMarcas"
                                    aria-expanded="{{ $marcasCamasAcolchadasAbierto ? 'true' : 'false' }}">
                                <span>Marcas</span>
                                <span class="toggle-arrow" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </button>

                            <div class="rascador-brands-body {{ $marcasCamasAcolchadasAbierto ? '' : 'is-collapsed' }}" id="panelCamasAcolchadasMarcas">
                                <div class="brands-list">
                                    @foreach($marcasOpciones as $marca)
                                        @php
                                            $mLower = mb_strtolower($marca['nombre']);
                                            $estaMarcada = in_array($mLower, $marcasSeleccionadas, true);
                                        @endphp
                                        <label class="brand-option-row">
                                            <span class="brand-left-check">
                                                <input type="checkbox"
                                                       name="marcas[]"
                                                       value="{{ $marca['nombre'] }}"
                                                       data-search-term="{{ $marca['buscar'] ?? $marca['nombre'] }}"
                                                       class="brand-checkbox"
                                                       @checked($estaMarcada)>
                                                <span class="brand-name-text">{{ $marca['nombre'] }}</span>
                                            </span>

                                            <span class="brand-logo-slot" title="Logo {{ $marca['nombre'] }}">
                                                <img src="{{ asset($marca['logo']) }}"
                                                     alt="{{ $marca['nombre'] }}"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                                <span class="brand-logo-placeholder" style="display:none;">{{ $marca['sigla'] }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="alimentos-accordion-section">
                            <span class="alimentos-edad-title">Estilo</span>
                            <div class="humedo-check-list">
                                @foreach($camasAcolchadasEstilosOpciones as $estiloAcolchOpc)
                                    @php
                                        $estiloAcolchChecked = in_array(mb_strtolower($estiloAcolchOpc), $camasAcolchadasEstilosActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="camas_acolchadas_estilos[]"
                                               value="{{ $estiloAcolchOpc }}"
                                               class="camas-acolchadas-estilo-check"
                                               @checked($estiloAcolchChecked)>
                                        <span>{{ $estiloAcolchOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="alimentos-accordion-section">
                            <span class="alimentos-edad-title">Tamaño</span>
                            <div class="humedo-check-list">
                                @foreach($camasAcolchadasTamanosOpciones as $tamanoAcolchOpc)
                                    @php
                                        $tamanoAcolchChecked = in_array(mb_strtolower($tamanoAcolchOpc), $camasAcolchadasTamanosActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="camas_acolchadas_tamanos[]"
                                               value="{{ $tamanoAcolchOpc }}"
                                               class="camas-acolchadas-tamano-check"
                                               @checked($tamanoAcolchChecked)>
                                        <span>{{ $tamanoAcolchOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="alimentos-accordion-section last-before-price">
                            <span class="alimentos-edad-title">Color</span>
                            <div class="color-swatches-grid">
                                @foreach($camasColoresOpciones as $colorAcolchOpc)
                                    @php
                                        $colorAcolchChecked = in_array(mb_strtolower($colorAcolchOpc['nombre']), $camasAcolchadasColoresActivos, true);
                                    @endphp
                                    <label class="color-swatch-label" title="{{ $colorAcolchOpc['nombre'] }}">
                                        <input type="checkbox"
                                               name="camas_acolchadas_colores[]"
                                               value="{{ $colorAcolchOpc['nombre'] }}"
                                               class="camas-acolchadas-color-check"
                                               @checked($colorAcolchChecked)>
                                        <span class="color-swatch-circle" style="background-color: {{ $colorAcolchOpc['hex'] }};"></span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- 3. HAMACAS DE VENTANA: MARCAS + TIPO DE SUJECIÓN + DISEÑO + SOPORTE DE PESO -->
                    @if($esSeccionHamacasVentana)
                        @php
                            $marcasHamacasAbierto = !empty($marcasSeleccionadas);
                        @endphp

                        <div class="alimentos-brands-section">
                            <button type="button"
                                    class="rascador-brands-toggle {{ $marcasHamacasAbierto ? 'is-open' : '' }}"
                                    id="btnToggleHamacasMarcas"
                                    aria-expanded="{{ $marcasHamacasAbierto ? 'true' : 'false' }}">
                                <span>Marcas</span>
                                <span class="toggle-arrow" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </button>

                            <div class="rascador-brands-body {{ $marcasHamacasAbierto ? '' : 'is-collapsed' }}" id="panelHamacasMarcas">
                                <div class="brands-list">
                                    @foreach($marcasOpciones as $marca)
                                        @php
                                            $mLower = mb_strtolower($marca['nombre']);
                                            $estaMarcada = in_array($mLower, $marcasSeleccionadas, true);
                                        @endphp
                                        <label class="brand-option-row">
                                            <span class="brand-left-check">
                                                <input type="checkbox"
                                                       name="marcas[]"
                                                       value="{{ $marca['nombre'] }}"
                                                       data-search-term="{{ $marca['buscar'] ?? $marca['nombre'] }}"
                                                       class="brand-checkbox"
                                                       @checked($estaMarcada)>
                                                <span class="brand-name-text">{{ $marca['nombre'] }}</span>
                                            </span>

                                            <span class="brand-logo-slot" title="Logo {{ $marca['nombre'] }}">
                                                <img src="{{ asset($marca['logo']) }}"
                                                     alt="{{ $marca['nombre'] }}"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                                <span class="brand-logo-placeholder" style="display:none;">{{ $marca['sigla'] }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="alimentos-accordion-section">
                            <span class="alimentos-edad-title">Tipo de sujeción</span>
                            <div class="humedo-check-list">
                                @foreach($hamacasSujecionOpciones as $sujecionOpc)
                                    @php
                                        $sujecionChecked = in_array(mb_strtolower($sujecionOpc), $hamacasSujecionActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="hamacas_sujecion[]"
                                               value="{{ $sujecionOpc }}"
                                               class="hamacas-sujecion-check"
                                               @checked($sujecionChecked)>
                                        <span>{{ $sujecionOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="alimentos-accordion-section">
                            <span class="alimentos-edad-title">Diseño</span>
                            <div class="humedo-check-list">
                                @foreach($hamacasDisenoOpciones as $disenoOpc)
                                    @php
                                        $disenoChecked = in_array(mb_strtolower($disenoOpc), $hamacasDisenoActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="hamacas_diseno[]"
                                               value="{{ $disenoOpc }}"
                                               class="hamacas-diseno-check"
                                               @checked($disenoChecked)>
                                        <span>{{ $disenoOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="alimentos-accordion-section last-before-price">
                            <span class="alimentos-edad-title">Soporte de peso</span>
                            <div class="humedo-check-list">
                                @foreach($hamacasPesoOpciones as $pesoHamacaOpc)
                                    @php
                                        $pesoHamacaChecked = in_array(mb_strtolower($pesoHamacaOpc), $hamacasPesoActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="hamacas_peso[]"
                                               value="{{ $pesoHamacaOpc }}"
                                               class="hamacas-peso-check"
                                               @checked($pesoHamacaChecked)>
                                        <span>{{ $pesoHamacaOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- 4. MANTAS: MARCAS + TIPO + TAMAÑO + COLOR -->
                    @if($esSeccionMantas)
                        @php
                            $marcasMantasAbierto = !empty($marcasSeleccionadas);
                        @endphp

                        <div class="alimentos-brands-section">
                            <button type="button"
                                    class="rascador-brands-toggle {{ $marcasMantasAbierto ? 'is-open' : '' }}"
                                    id="btnToggleMantasMarcas"
                                    aria-expanded="{{ $marcasMantasAbierto ? 'true' : 'false' }}">
                                <span>Marcas</span>
                                <span class="toggle-arrow" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </button>

                            <div class="rascador-brands-body {{ $marcasMantasAbierto ? '' : 'is-collapsed' }}" id="panelMantasMarcas">
                                <div class="brands-list">
                                    @foreach($marcasOpciones as $marca)
                                        @php
                                            $mLower = mb_strtolower($marca['nombre']);
                                            $estaMarcada = in_array($mLower, $marcasSeleccionadas, true);
                                        @endphp
                                        <label class="brand-option-row">
                                            <span class="brand-left-check">
                                                <input type="checkbox"
                                                       name="marcas[]"
                                                       value="{{ $marca['nombre'] }}"
                                                       data-search-term="{{ $marca['buscar'] ?? $marca['nombre'] }}"
                                                       class="brand-checkbox"
                                                       @checked($estaMarcada)>
                                                <span class="brand-name-text">{{ $marca['nombre'] }}</span>
                                            </span>

                                            <span class="brand-logo-slot" title="Logo {{ $marca['nombre'] }}">
                                                <img src="{{ asset($marca['logo']) }}"
                                                     alt="{{ $marca['nombre'] }}"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                                <span class="brand-logo-placeholder" style="display:none;">{{ $marca['sigla'] }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="alimentos-accordion-section">
                            <span class="alimentos-edad-title">Tipo</span>
                            <div class="humedo-check-list">
                                @foreach($mantasTiposOpciones as $tipoMantaOpc)
                                    @php
                                        $tipoMantaChecked = in_array(mb_strtolower($tipoMantaOpc), $mantasTiposActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="mantas_tipos[]"
                                               value="{{ $tipoMantaOpc }}"
                                               class="mantas-tipo-check"
                                               @checked($tipoMantaChecked)>
                                        <span>{{ $tipoMantaOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="alimentos-accordion-section">
                            <span class="alimentos-edad-title">Tamaño</span>
                            <div class="humedo-check-list">
                                @foreach($mantasTamanosOpciones as $tamanoMantaOpc)
                                    @php
                                        $tamanoMantaChecked = in_array(mb_strtolower($tamanoMantaOpc), $mantasTamanosActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="mantas_tamanos[]"
                                               value="{{ $tamanoMantaOpc }}"
                                               class="mantas-tamano-check"
                                               @checked($tamanoMantaChecked)>
                                        <span>{{ $tamanoMantaOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="alimentos-accordion-section last-before-price">
                            <span class="alimentos-edad-title">Color</span>
                            <div class="color-swatches-grid">
                                @foreach($camasColoresOpciones as $colorMantaOpc)
                                    @php
                                        $colorMantaChecked = in_array(mb_strtolower($colorMantaOpc['nombre']), $mantasColoresActivos, true);
                                    @endphp
                                    <label class="color-swatch-label" title="{{ $colorMantaOpc['nombre'] }}">
                                        <input type="checkbox"
                                               name="mantas_colores[]"
                                               value="{{ $colorMantaOpc['nombre'] }}"
                                               class="mantas-color-check"
                                               @checked($colorMantaChecked)>
                                        <span class="color-swatch-circle" style="background-color: {{ $colorMantaOpc['hex'] }};"></span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- ========================================================= -->
                    <!-- BLOQUES EXCLUSIVOS DE HIGIENE (4 SUBCATEGORÍAS)           -->
                    <!-- ========================================================= -->

                    <!-- 1. CEPILLOS Y PEINES: MARCAS + TIPO + TIPO DE PELO -->
                    @if($esSeccionCepillos)
                        @php
                            $marcasCepillosAbierto = !empty($marcasSeleccionadas);
                        @endphp

                        <!-- MARCAS -->
                        <div class="alimentos-brands-section">
                            <button type="button"
                                    class="rascador-brands-toggle {{ $marcasCepillosAbierto ? 'is-open' : '' }}"
                                    id="btnToggleCepillosMarcas"
                                    aria-expanded="{{ $marcasCepillosAbierto ? 'true' : 'false' }}">
                                <span>Marcas</span>
                                <span class="toggle-arrow" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </button>

                            <div class="rascador-brands-body {{ $marcasCepillosAbierto ? '' : 'is-collapsed' }}" id="panelCepillosMarcas">
                                <div class="brands-list">
                                    @foreach($marcasOpciones as $marca)
                                        @php
                                            $mLower = mb_strtolower($marca['nombre']);
                                            $estaMarcada = in_array($mLower, $marcasSeleccionadas, true);
                                        @endphp
                                        <label class="brand-option-row">
                                            <span class="brand-left-check">
                                                <input type="checkbox"
                                                       name="marcas[]"
                                                       value="{{ $marca['nombre'] }}"
                                                       data-search-term="{{ $marca['buscar'] ?? $marca['nombre'] }}"
                                                       class="brand-checkbox"
                                                       @checked($estaMarcada)>
                                                <span class="brand-name-text">{{ $marca['nombre'] }}</span>
                                            </span>

                                            <span class="brand-logo-slot" title="Logo {{ $marca['nombre'] }}">
                                                <img src="{{ asset($marca['logo']) }}"
                                                     alt="{{ $marca['nombre'] }}"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                                <span class="brand-logo-placeholder" style="display:none;">{{ $marca['sigla'] }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- TIPO (CARDA, DESLANADOR, PEINE ANTIPULGAS, GUANTE) -->
                        <div class="alimentos-accordion-section">
                            <span class="alimentos-edad-title">Tipo</span>
                            <div class="humedo-check-list">
                                @foreach($cepillosTiposOpciones as $tipoCepilloOpc)
                                    @php
                                        $tipoCepilloChecked = in_array(mb_strtolower($tipoCepilloOpc), $cepillosTiposActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="cepillos_tipos[]"
                                               value="{{ $tipoCepilloOpc }}"
                                               class="cepillos-tipo-check"
                                               @checked($tipoCepilloChecked)>
                                        <span>{{ $tipoCepilloOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- TIPO DE PELO (CORTO, LARGO) -->
                        <div class="alimentos-accordion-section last-before-price">
                            <span class="alimentos-edad-title">Tipo de pelo</span>
                            <div class="humedo-check-list">
                                @foreach($cepillosPeloOpciones as $peloCepilloOpc)
                                    @php
                                        $peloCepilloChecked = in_array(mb_strtolower($peloCepilloOpc), $cepillosPeloActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="cepillos_pelo[]"
                                               value="{{ $peloCepilloOpc }}"
                                               class="cepillos-pelo-check"
                                               @checked($peloCepilloChecked)>
                                        <span>{{ $peloCepilloOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- 2. SHAMPOO Y LIMPIEZA: MARCAS + TIPO DE PRODUCTO + BENEFICIO -->
                    @if($esSeccionShampoo)
                        @php
                            $marcasShampooAbierto = !empty($marcasSeleccionadas);
                        @endphp

                        <!-- MARCAS -->
                        <div class="alimentos-brands-section">
                            <button type="button"
                                    class="rascador-brands-toggle {{ $marcasShampooAbierto ? 'is-open' : '' }}"
                                    id="btnToggleShampooMarcas"
                                    aria-expanded="{{ $marcasShampooAbierto ? 'true' : 'false' }}">
                                <span>Marcas</span>
                                <span class="toggle-arrow" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </button>

                            <div class="rascador-brands-body {{ $marcasShampooAbierto ? '' : 'is-collapsed' }}" id="panelShampooMarcas">
                                <div class="brands-list">
                                    @foreach($marcasOpciones as $marca)
                                        @php
                                            $mLower = mb_strtolower($marca['nombre']);
                                            $estaMarcada = in_array($mLower, $marcasSeleccionadas, true);
                                        @endphp
                                        <label class="brand-option-row">
                                            <span class="brand-left-check">
                                                <input type="checkbox"
                                                       name="marcas[]"
                                                       value="{{ $marca['nombre'] }}"
                                                       data-search-term="{{ $marca['buscar'] ?? $marca['nombre'] }}"
                                                       class="brand-checkbox"
                                                       @checked($estaMarcada)>
                                                <span class="brand-name-text">{{ $marca['nombre'] }}</span>
                                            </span>

                                            <span class="brand-logo-slot" title="Logo {{ $marca['nombre'] }}">
                                                <img src="{{ asset($marca['logo']) }}"
                                                     alt="{{ $marca['nombre'] }}"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                                <span class="brand-logo-placeholder" style="display:none;">{{ $marca['sigla'] }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- TIPO DE PRODUCTO -->
                        <div class="alimentos-accordion-section">
                            <span class="alimentos-edad-title">Tipo de producto</span>
                            <div class="humedo-check-list">
                                @foreach($shampooTiposOpciones as $tipoShampooOpc)
                                    @php
                                        $tipoShampooChecked = in_array(mb_strtolower($tipoShampooOpc), $shampooTiposActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="shampoo_tipos[]"
                                               value="{{ $tipoShampooOpc }}"
                                               class="shampoo-tipo-check"
                                               @checked($tipoShampooChecked)>
                                        <span>{{ $tipoShampooOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- BENEFICIO -->
                        <div class="alimentos-accordion-section last-before-price">
                            <span class="alimentos-edad-title">Beneficio</span>
                            <div class="humedo-check-list">
                                @foreach($shampooBeneficiosOpciones as $beneficioShampooOpc)
                                    @php
                                        $beneficioShampooChecked = in_array(mb_strtolower($beneficioShampooOpc), $shampooBeneficiosActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="shampoo_beneficios[]"
                                               value="{{ $beneficioShampooOpc }}"
                                               class="shampoo-beneficio-check"
                                               @checked($beneficioShampooChecked)>
                                        <span>{{ $beneficioShampooOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- 3. CORTAÚÑAS: MARCAS + TIPO -->
                    @if($esSeccionCortaunas)
                        @php
                            $marcasCortaunasAbierto = !empty($marcasSeleccionadas);
                        @endphp

                        <!-- MARCAS -->
                        <div class="alimentos-brands-section">
                            <button type="button"
                                    class="rascador-brands-toggle {{ $marcasCortaunasAbierto ? 'is-open' : '' }}"
                                    id="btnToggleCortaunasMarcas"
                                    aria-expanded="{{ $marcasCortaunasAbierto ? 'true' : 'false' }}">
                                <span>Marcas</span>
                                <span class="toggle-arrow" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </button>

                            <div class="rascador-brands-body {{ $marcasCortaunasAbierto ? '' : 'is-collapsed' }}" id="panelCortaunasMarcas">
                                <div class="brands-list">
                                    @foreach($marcasOpciones as $marca)
                                        @php
                                            $mLower = mb_strtolower($marca['nombre']);
                                            $estaMarcada = in_array($mLower, $marcasSeleccionadas, true);
                                        @endphp
                                        <label class="brand-option-row">
                                            <span class="brand-left-check">
                                                <input type="checkbox"
                                                       name="marcas[]"
                                                       value="{{ $marca['nombre'] }}"
                                                       data-search-term="{{ $marca['buscar'] ?? $marca['nombre'] }}"
                                                       class="brand-checkbox"
                                                       @checked($estaMarcada)>
                                                <span class="brand-name-text">{{ $marca['nombre'] }}</span>
                                            </span>

                                            <span class="brand-logo-slot" title="Logo {{ $marca['nombre'] }}">
                                                <img src="{{ asset($marca['logo']) }}"
                                                     alt="{{ $marca['nombre'] }}"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                                <span class="brand-logo-placeholder" style="display:none;">{{ $marca['sigla'] }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- TIPO (TIJERA, ALICATE/GUILLOTINA, LIMA ELÉCTRICA, CON TOPE DE SEGURIDAD) -->
                        <div class="alimentos-accordion-section last-before-price">
                            <span class="alimentos-edad-title">Tipo</span>
                            <div class="humedo-check-list">
                                @foreach($cortaunasTiposOpciones as $tipoCortaunasOpc)
                                    @php
                                        $tipoCortaunasChecked = in_array(mb_strtolower($tipoCortaunasOpc), $cortaunasTiposActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="cortaunas_tipos[]"
                                               value="{{ $tipoCortaunasOpc }}"
                                               class="cortaunas-tipo-check"
                                               @checked($tipoCortaunasChecked)>
                                        <span>{{ $tipoCortaunasOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- 4. CUIDADO DENTAL: MARCAS + FORMATO + SABOR -->
                    @if($esSeccionDental)
                        @php
                            $marcasDentalAbierto = !empty($marcasSeleccionadas);
                        @endphp

                        <!-- MARCAS -->
                        <div class="alimentos-brands-section">
                            <button type="button"
                                    class="rascador-brands-toggle {{ $marcasDentalAbierto ? 'is-open' : '' }}"
                                    id="btnToggleDentalMarcas"
                                    aria-expanded="{{ $marcasDentalAbierto ? 'true' : 'false' }}">
                                <span>Marcas</span>
                                <span class="toggle-arrow" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </button>

                            <div class="rascador-brands-body {{ $marcasDentalAbierto ? '' : 'is-collapsed' }}" id="panelDentalMarcas">
                                <div class="brands-list">
                                    @foreach($marcasOpciones as $marca)
                                        @php
                                            $mLower = mb_strtolower($marca['nombre']);
                                            $estaMarcada = in_array($mLower, $marcasSeleccionadas, true);
                                        @endphp
                                        <label class="brand-option-row">
                                            <span class="brand-left-check">
                                                <input type="checkbox"
                                                       name="marcas[]"
                                                       value="{{ $marca['nombre'] }}"
                                                       data-search-term="{{ $marca['buscar'] ?? $marca['nombre'] }}"
                                                       class="brand-checkbox"
                                                       @checked($estaMarcada)>
                                                <span class="brand-name-text">{{ $marca['nombre'] }}</span>
                                            </span>

                                            <span class="brand-logo-slot" title="Logo {{ $marca['nombre'] }}">
                                                <img src="{{ asset($marca['logo']) }}"
                                                     alt="{{ $marca['nombre'] }}"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                                <span class="brand-logo-placeholder" style="display:none;">{{ $marca['sigla'] }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- FORMATO -->
                        <div class="alimentos-accordion-section">
                            <span class="alimentos-edad-title">Formato</span>
                            <div class="humedo-check-list">
                                @foreach($dentalFormatosOpciones as $formatoDentalOpc)
                                    @php
                                        $formatoDentalChecked = in_array(mb_strtolower($formatoDentalOpc), $dentalFormatosActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="dental_formatos[]"
                                               value="{{ $formatoDentalOpc }}"
                                               class="dental-formato-check"
                                               @checked($formatoDentalChecked)>
                                        <span>{{ $formatoDentalOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- SABOR -->
                        <div class="alimentos-accordion-section last-before-price">
                            <span class="alimentos-edad-title">Sabor</span>
                            <div class="humedo-check-list">
                                @foreach($dentalSaboresOpciones as $saborDentalOpc)
                                    @php
                                        $saborDentalChecked = in_array(mb_strtolower($saborDentalOpc), $dentalSaboresActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="dental_sabores[]"
                                               value="{{ $saborDentalOpc }}"
                                               class="dental-sabor-check"
                                               @checked($saborDentalChecked)>
                                        <span>{{ $saborDentalOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- ========================================================= -->
                    <!-- BLOQUES EXCLUSIVOS DE JUGUETES (4 SUBCATEGORÍAS)          -->
                    <!-- ========================================================= -->

                    <!-- 1. CAÑAS Y PLUMAS: MARCAS + TIPO + CARACTERÍSTICAS -->
                    @if($esSeccionCanas)
                        @php
                            $marcasCanasAbierto = !empty($marcasSeleccionadas);
                        @endphp

                        <!-- MARCAS -->
                        <div class="alimentos-brands-section">
                            <button type="button"
                                    class="rascador-brands-toggle {{ $marcasCanasAbierto ? 'is-open' : '' }}"
                                    id="btnToggleCanasMarcas"
                                    aria-expanded="{{ $marcasCanasAbierto ? 'true' : 'false' }}">
                                <span>Marcas</span>
                                <span class="toggle-arrow" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </button>

                            <div class="rascador-brands-body {{ $marcasCanasAbierto ? '' : 'is-collapsed' }}" id="panelCanasMarcas">
                                <div class="brands-list">
                                    @foreach($marcasOpciones as $marca)
                                        @php
                                            $mLower = mb_strtolower($marca['nombre']);
                                            $estaMarcada = in_array($mLower, $marcasSeleccionadas, true);
                                        @endphp
                                        <label class="brand-option-row">
                                            <span class="brand-left-check">
                                                <input type="checkbox"
                                                       name="marcas[]"
                                                       value="{{ $marca['nombre'] }}"
                                                       data-search-term="{{ $marca['buscar'] ?? $marca['nombre'] }}"
                                                       class="brand-checkbox"
                                                       @checked($estaMarcada)>
                                                <span class="brand-name-text">{{ $marca['nombre'] }}</span>
                                            </span>

                                            <span class="brand-logo-slot" title="Logo {{ $marca['nombre'] }}">
                                                <img src="{{ asset($marca['logo']) }}"
                                                     alt="{{ $marca['nombre'] }}"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                                <span class="brand-logo-placeholder" style="display:none;">{{ $marca['sigla'] }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- TIPO -->
                        <div class="alimentos-accordion-section">
                            <span class="alimentos-edad-title">Tipo</span>
                            <div class="humedo-check-list">
                                @foreach($canasTiposOpciones as $tipoCanaOpc)
                                    @php
                                        $tipoCanaChecked = in_array(mb_strtolower($tipoCanaOpc), $canasTiposActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="canas_tipos[]"
                                               value="{{ $tipoCanaOpc }}"
                                               class="canas-tipo-check"
                                               @checked($tipoCanaChecked)>
                                        <span>{{ $tipoCanaOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- CARACTERÍSTICAS -->
                        <div class="alimentos-accordion-section last-before-price">
                            <span class="alimentos-edad-title">Características</span>
                            <div class="humedo-check-list">
                                @foreach($canasCaracteristicasOpciones as $caracCanaOpc)
                                    @php
                                        $caracCanaChecked = in_array(mb_strtolower($caracCanaOpc), $canasCaracteristicasActivas, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="canas_caracteristicas[]"
                                               value="{{ $caracCanaOpc }}"
                                               class="canas-caracteristica-check"
                                               @checked($caracCanaChecked)>
                                        <span>{{ $caracCanaOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- 2. PELOTAS INTERACTIVAS: MARCAS + TIPO + CARACTERÍSTICAS -->
                    @if($esSeccionPelotas)
                        @php
                            $marcasPelotasAbierto = !empty($marcasSeleccionadas);
                        @endphp

                        <!-- MARCAS -->
                        <div class="alimentos-brands-section">
                            <button type="button"
                                    class="rascador-brands-toggle {{ $marcasPelotasAbierto ? 'is-open' : '' }}"
                                    id="btnTogglePelotasMarcas"
                                    aria-expanded="{{ $marcasPelotasAbierto ? 'true' : 'false' }}">
                                <span>Marcas</span>
                                <span class="toggle-arrow" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </button>

                            <div class="rascador-brands-body {{ $marcasPelotasAbierto ? '' : 'is-collapsed' }}" id="panelPelotasMarcas">
                                <div class="brands-list">
                                    @foreach($marcasOpciones as $marca)
                                        @php
                                            $mLower = mb_strtolower($marca['nombre']);
                                            $estaMarcada = in_array($mLower, $marcasSeleccionadas, true);
                                        @endphp
                                        <label class="brand-option-row">
                                            <span class="brand-left-check">
                                                <input type="checkbox"
                                                       name="marcas[]"
                                                       value="{{ $marca['nombre'] }}"
                                                       data-search-term="{{ $marca['buscar'] ?? $marca['nombre'] }}"
                                                       class="brand-checkbox"
                                                       @checked($estaMarcada)>
                                                <span class="brand-name-text">{{ $marca['nombre'] }}</span>
                                            </span>

                                            <span class="brand-logo-slot" title="Logo {{ $marca['nombre'] }}">
                                                <img src="{{ asset($marca['logo']) }}"
                                                     alt="{{ $marca['nombre'] }}"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                                <span class="brand-logo-placeholder" style="display:none;">{{ $marca['sigla'] }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- TIPO -->
                        <div class="alimentos-accordion-section">
                            <span class="alimentos-edad-title">Tipo</span>
                            <div class="humedo-check-list">
                                @foreach($pelotasTiposOpciones as $tipoPelotaOpc)
                                    @php
                                        $tipoPelotaChecked = in_array(mb_strtolower($tipoPelotaOpc), $pelotasTiposActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="pelotas_tipos[]"
                                               value="{{ $tipoPelotaOpc }}"
                                               class="pelotas-tipo-check"
                                               @checked($tipoPelotaChecked)>
                                        <span>{{ $tipoPelotaOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- CARACTERÍSTICAS -->
                        <div class="alimentos-accordion-section last-before-price">
                            <span class="alimentos-edad-title">Características</span>
                            <div class="humedo-check-list">
                                @foreach($pelotasCaracteristicasOpciones as $caracPelotaOpc)
                                    @php
                                        $caracPelotaChecked = in_array(mb_strtolower($caracPelotaOpc), $pelotasCaracteristicasActivas, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="pelotas_caracteristicas[]"
                                               value="{{ $caracPelotaOpc }}"
                                               class="pelotas-caracteristica-check"
                                               @checked($caracPelotaChecked)>
                                        <span>{{ $caracPelotaOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- 3. RATONES Y PELUCHES: MARCAS + TIPO + CARACTERÍSTICAS -->
                    @if($esSeccionRatones)
                        @php
                            $marcasRatonesAbierto = !empty($marcasSeleccionadas);
                        @endphp

                        <!-- MARCAS -->
                        <div class="alimentos-brands-section">
                            <button type="button"
                                    class="rascador-brands-toggle {{ $marcasRatonesAbierto ? 'is-open' : '' }}"
                                    id="btnToggleRatonesMarcas"
                                    aria-expanded="{{ $marcasRatonesAbierto ? 'true' : 'false' }}">
                                <span>Marcas</span>
                                <span class="toggle-arrow" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </button>

                            <div class="rascador-brands-body {{ $marcasRatonesAbierto ? '' : 'is-collapsed' }}" id="panelRatonesMarcas">
                                <div class="brands-list">
                                    @foreach($marcasOpciones as $marca)
                                        @php
                                            $mLower = mb_strtolower($marca['nombre']);
                                            $estaMarcada = in_array($mLower, $marcasSeleccionadas, true);
                                        @endphp
                                        <label class="brand-option-row">
                                            <span class="brand-left-check">
                                                <input type="checkbox"
                                                       name="marcas[]"
                                                       value="{{ $marca['nombre'] }}"
                                                       data-search-term="{{ $marca['buscar'] ?? $marca['nombre'] }}"
                                                       class="brand-checkbox"
                                                       @checked($estaMarcada)>
                                                <span class="brand-name-text">{{ $marca['nombre'] }}</span>
                                            </span>

                                            <span class="brand-logo-slot" title="Logo {{ $marca['nombre'] }}">
                                                <img src="{{ asset($marca['logo']) }}"
                                                     alt="{{ $marca['nombre'] }}"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                                <span class="brand-logo-placeholder" style="display:none;">{{ $marca['sigla'] }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- TIPO -->
                        <div class="alimentos-accordion-section">
                            <span class="alimentos-edad-title">Tipo</span>
                            <div class="humedo-check-list">
                                @foreach($ratonesTiposOpciones as $tipoRatonOpc)
                                    @php
                                        $tipoRatonChecked = in_array(mb_strtolower($tipoRatonOpc), $ratonesTiposActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="ratones_tipos[]"
                                               value="{{ $tipoRatonOpc }}"
                                               class="ratones-tipo-check"
                                               @checked($tipoRatonChecked)>
                                        <span>{{ $tipoRatonOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- CARACTERÍSTICAS -->
                        <div class="alimentos-accordion-section last-before-price">
                            <span class="alimentos-edad-title">Características</span>
                            <div class="humedo-check-list">
                                @foreach($ratonesCaracteristicasOpciones as $caracRatonOpc)
                                    @php
                                        $caracRatonChecked = in_array(mb_strtolower($caracRatonOpc), $ratonesCaracteristicasActivas, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="ratones_caracteristicas[]"
                                               value="{{ $caracRatonOpc }}"
                                               class="ratones-caracteristica-check"
                                               @checked($caracRatonChecked)>
                                        <span>{{ $caracRatonOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- 4. TÚNELES: MARCAS + DISEÑO + MATERIAL -->
                    @if($esSeccionTuneles)
                        @php
                            $marcasTunelesAbierto = !empty($marcasSeleccionadas);
                        @endphp

                        <!-- MARCAS -->
                        <div class="alimentos-brands-section">
                            <button type="button"
                                    class="rascador-brands-toggle {{ $marcasTunelesAbierto ? 'is-open' : '' }}"
                                    id="btnToggleTunelesMarcas"
                                    aria-expanded="{{ $marcasTunelesAbierto ? 'true' : 'false' }}">
                                <span>Marcas</span>
                                <span class="toggle-arrow" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </button>

                            <div class="rascador-brands-body {{ $marcasTunelesAbierto ? '' : 'is-collapsed' }}" id="panelTunelesMarcas">
                                <div class="brands-list">
                                    @foreach($marcasOpciones as $marca)
                                        @php
                                            $mLower = mb_strtolower($marca['nombre']);
                                            $estaMarcada = in_array($mLower, $marcasSeleccionadas, true);
                                        @endphp
                                        <label class="brand-option-row">
                                            <span class="brand-left-check">
                                                <input type="checkbox"
                                                       name="marcas[]"
                                                       value="{{ $marca['nombre'] }}"
                                                       data-search-term="{{ $marca['buscar'] ?? $marca['nombre'] }}"
                                                       class="brand-checkbox"
                                                       @checked($estaMarcada)>
                                                <span class="brand-name-text">{{ $marca['nombre'] }}</span>
                                            </span>

                                            <span class="brand-logo-slot" title="Logo {{ $marca['nombre'] }}">
                                                <img src="{{ asset($marca['logo']) }}"
                                                     alt="{{ $marca['nombre'] }}"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                                <span class="brand-logo-placeholder" style="display:none;">{{ $marca['sigla'] }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- DISEÑO -->
                        <div class="alimentos-accordion-section">
                            <span class="alimentos-edad-title">Diseño</span>
                            <div class="humedo-check-list">
                                @foreach($tunelesDisenoOpciones as $disenoTunelOpc)
                                    @php
                                        $disenoTunelChecked = in_array(mb_strtolower($disenoTunelOpc), $tunelesDisenoActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="tuneles_diseno[]"
                                               value="{{ $disenoTunelOpc }}"
                                               class="tuneles-diseno-check"
                                               @checked($disenoTunelChecked)>
                                        <span>{{ $disenoTunelOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- MATERIAL -->
                        <div class="alimentos-accordion-section last-before-price">
                            <span class="alimentos-edad-title">Material</span>
                            <div class="humedo-check-list">
                                @foreach($tunelesMaterialOpciones as $matTunelOpc)
                                    @php
                                        $matTunelChecked = in_array(mb_strtolower($matTunelOpc), $tunelesMaterialActivos, true);
                                    @endphp
                                    <label class="humedo-check-row">
                                        <input type="checkbox"
                                               name="tuneles_material[]"
                                               value="{{ $matTunelOpc }}"
                                               class="tuneles-material-check"
                                               @checked($matTunelChecked)>
                                        <span>{{ $matTunelOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- BLOQUES EXCLUSIVOS DE TREATS PARA GATOS: UBICADOS ARRIBA DE PRECIO -->
                    @if($esSeccionTreats)
                        <span class="treats-top-heading">Filtrar...</span>

                        <div class="treats-can-divider" aria-hidden="true">
                            <span class="treats-can-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <ellipse cx="12" cy="5.5" rx="7" ry="2.5"></ellipse>
                                    <path d="M5 5.5v13c0 1.38 3.13 2.5 7 2.5s7-1.12 7-2.5v-13"></path>
                                    <path d="M5 9.5c0 1.38 3.13 2.5 7 2.5s7-1.12 7-2.5"></path>
                                    <path d="M9.5 15.2c1.5-1.1 3.3-1.1 4.8 0l1.4-.9v2.4l-1.4-.9c-1.5 1.1-3.3 1.1-4.8 0z"></path>
                                </svg>
                            </span>
                        </div>

                        <!-- POR MARCA (CON LOGO FUTURO A LA IZQUIERDA) -->
                        <div class="treats-brands-section">
                            <span class="rascador-sub-title">Por marca</span>
                            <div class="treats-brands-list">
                                @foreach($marcasOpciones as $marca)
                                    @php
                                        $mLower = mb_strtolower($marca['nombre']);
                                        $estaMarcada = in_array($mLower, $marcasSeleccionadas, true);
                                    @endphp
                                    <label class="treats-brand-row">
                                        <input type="checkbox"
                                               name="marcas[]"
                                               value="{{ $marca['nombre'] }}"
                                               data-search-term="{{ $marca['buscar'] ?? $marca['nombre'] }}"
                                               class="brand-checkbox"
                                               @checked($estaMarcada)>

                                        <span class="treats-brand-logo-box" title="Logo {{ $marca['nombre'] }}">
                                            <img src="{{ asset($marca['logo']) }}"
                                                 alt="{{ $marca['nombre'] }}"
                                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                            <span class="treats-brand-logo-sigla" style="display:none;">{{ $marca['sigla'] }}</span>
                                        </span>

                                        <span class="treats-brand-name">{{ $marca['nombre'] }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- POR SABOR -->
                        <div class="treats-sabor-section">
                            <span class="rascador-sub-title">Por sabor</span>
                            <div class="filtrar-por-list">
                                @foreach($treatsSaboresOpciones as $saborOpc)
                                    <label class="treats-sabor-row">
                                        <input type="radio"
                                               name="treats_sabor"
                                               value="{{ $saborOpc }}"
                                               class="treats-sabor-radio"
                                               data-was-checked="{{ mb_strtolower($treatsSaborActivo) === mb_strtolower($saborOpc) ? '1' : '0' }}"
                                               @checked(mb_strtolower($treatsSaborActivo) === mb_strtolower($saborOpc))>
                                        <span>{{ $saborOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- BLOQUES EXCLUSIVOS DE ROPA PARA GATOS: UBICADOS ARRIBA DE PRECIO -->
                    @if($esSeccionRopa)
                        <span class="ropa-top-heading">Filtrar...</span>

                        <!-- POR SEXO -->
                        <div class="ropa-filter-section">
                            <span class="rascador-sub-title">Por sexo</span>
                            <div class="filtrar-por-list">
                                @foreach($ropaSexosOpciones as $sexoOpc)
                                    <label class="filtrar-radio-row">
                                        <input type="radio"
                                               name="ropa_sexo"
                                               value="{{ $sexoOpc }}"
                                               class="ropa-sexo-radio"
                                               data-was-checked="{{ mb_strtolower($ropaSexoActivo) === mb_strtolower($sexoOpc) ? '1' : '0' }}"
                                               @checked(mb_strtolower($ropaSexoActivo) === mb_strtolower($sexoOpc))>
                                        <span>{{ $sexoOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- POR TIPO -->
                        <div class="ropa-filter-section">
                            <span class="rascador-sub-title">Por tipo</span>
                            <div class="ropa-tipos-list">
                                @php
                                    $ropaTodosMarcado = empty($ropaTiposActivos);
                                @endphp
                                <label class="ropa-tipo-row">
                                    <input type="checkbox"
                                           id="ropaTipoTodosCheck"
                                           @checked($ropaTodosMarcado)>
                                    <span class="ropa-tipo-label">Todos</span>
                                </label>

                                @foreach($ropaTiposOpciones as $tipoRopa)
                                    @php
                                        $tipoRopaChecked = in_array(mb_strtolower($tipoRopa['valor']), $ropaTiposActivos, true);
                                    @endphp
                                    <label class="ropa-tipo-row">
                                        <input type="checkbox"
                                               name="ropa_tipos[]"
                                               value="{{ $tipoRopa['valor'] }}"
                                               class="ropa-tipo-check"
                                               @checked($tipoRopaChecked)>
                                        <span class="ropa-tipo-label">
                                            {{ $tipoRopa['label'] }}@if($tipoRopa['extra'] === 'pe')<span class="ropa-badge-pe">PE</span>@elseif($tipoRopa['extra'] === 'tree')<span class="ropa-badge-emoji">🎄</span>@endif
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- POR TALLA -->
                        <div class="ropa-talla-section">
                            <span class="rascador-sub-title">Por talla</span>
                            <select name="ropa_talla" class="ropa-talla-select" id="ropaTallaSelect" aria-label="Filtrar por talla">
                                <option value="" @selected(empty($ropaTallaActiva))>Selecciona...</option>
                                @foreach($ropaTallasOpciones as $tallaOpc)
                                    <option value="{{ $tallaOpc }}" @selected(mb_strtolower($ropaTallaActiva) === mb_strtolower($tallaOpc))>
                                        {{ $tallaOpc }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <!-- BLOQUES EXCLUSIVOS DE RASCADORES: UBICADOS ARRIBA DE PRECIO -->
                    @if($esSeccionRascadores)
                        <!-- QUIERO... -->
                        <div class="rascador-filter-section">
                            <span class="rascador-sub-title">Quiero...</span>
                            <div class="filtrar-por-list">
                                @foreach($rascadorMaterialOpciones as $materialOpc)
                                    <label class="filtrar-radio-row">
                                        <input type="radio"
                                               name="rascador_material"
                                               value="{{ $materialOpc }}"
                                               class="rascador-material-radio"
                                               data-was-checked="{{ mb_strtolower($rascadorMaterialActivo) === mb_strtolower($materialOpc) ? '1' : '0' }}"
                                               @checked(mb_strtolower($rascadorMaterialActivo) === mb_strtolower($materialOpc))>
                                        <span>{{ $materialOpc }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- POR COLOR -->
                        <div class="rascador-filter-section">
                            <span class="rascador-sub-title">Por color</span>
                            <div class="color-swatches-grid">
                                @foreach($rascadorColoresOpciones as $colorOpc)
                                    @php
                                        $colorChecked = in_array(mb_strtolower($colorOpc['nombre']), $rascadorColoresActivos, true);
                                    @endphp
                                    <label class="color-swatch-label" title="{{ $colorOpc['nombre'] }}">
                                        <input type="checkbox"
                                               name="rascador_colores[]"
                                               value="{{ $colorOpc['nombre'] }}"
                                               class="rascador-color-check"
                                               @checked($colorChecked)>
                                        <span class="color-swatch-circle" style="background-color: {{ $colorOpc['hex'] }};"></span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- POR TIPO -->
                        <div class="rascador-filter-section">
                            <span class="rascador-sub-title">Por tipo</span>
                            <div class="rascador-tipos-list">
                                @foreach($rascadorTiposOpciones as $tipoRascador)
                                    @php
                                        $tipoRascadorChecked = in_array(mb_strtolower($tipoRascador), $rascadorTiposActivos, true);
                                    @endphp
                                    <label class="rascador-tipo-row">
                                        <input type="checkbox"
                                               name="rascador_tipos[]"
                                               value="{{ $tipoRascador }}"
                                               class="rascador-tipo-check"
                                               @checked($tipoRascadorChecked)>
                                        <span>{{ $tipoRascador }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- MARCAS DESPLEGABLE CON FLECHITA (ARRIBA DE PRECIO EN RASCADORES) -->
                        @php
                            $marcasRascadorAbierto = !empty($marcasSeleccionadas);
                        @endphp
                        <div class="rascador-filter-section">
                            <button type="button"
                                    class="rascador-brands-toggle {{ $marcasRascadorAbierto ? 'is-open' : '' }}"
                                    id="btnToggleRascadorMarcas"
                                    aria-expanded="{{ $marcasRascadorAbierto ? 'true' : 'false' }}">
                                <span>Marcas</span>
                                <span class="toggle-arrow" aria-hidden="true">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </span>
                            </button>

                            <div class="rascador-brands-body {{ $marcasRascadorAbierto ? '' : 'is-collapsed' }}" id="panelRascadorMarcas">
                                <div class="brands-list">
                                    @foreach($marcasOpciones as $marca)
                                        @php
                                            $mLower = mb_strtolower($marca['nombre']);
                                            $estaMarcada = in_array($mLower, $marcasSeleccionadas, true);
                                        @endphp
                                        <label class="brand-option-row">
                                            <span class="brand-left-check">
                                                <input type="checkbox"
                                                       name="marcas[]"
                                                       value="{{ $marca['nombre'] }}"
                                                       data-search-term="{{ $marca['buscar'] ?? $marca['nombre'] }}"
                                                       class="brand-checkbox"
                                                       @checked($estaMarcada)>
                                                <span class="brand-name-text">{{ $marca['nombre'] }}</span>
                                            </span>

                                            <span class="brand-logo-slot" title="Logo {{ $marca['nombre'] }}">
                                                <img src="{{ asset($marca['logo']) }}"
                                                     alt="{{ $marca['nombre'] }}"
                                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                                <span class="brand-logo-placeholder" style="display:none;">{{ $marca['sigla'] }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- RANGO DE PRECIO CON 2 CÍRCULOS + REMOVER FILTROS -->
                    <div class="price-filter-box">
                        <span class="filter-block-title">Precio</span>

                        <div class="dual-range-wrap">
                            <div class="dual-range-track"></div>
                            <div class="dual-range-fill" id="rangeFill"></div>
                            <input type="range" class="dual-range-input" id="sliderMin"
                                   min="5" max="100" step="1" value="{{ max(5, min(100, (int) $minActual)) }}"
                                   aria-label="Precio mínimo">
                            <input type="range" class="dual-range-input" id="sliderMax"
                                   min="5" max="100" step="1" value="{{ max(5, min(100, (int) $maxActual)) }}"
                                   aria-label="Precio máximo">
                        </div>

                        <input type="hidden" name="minimo" id="inputMinimo"
                               value="{{ ($minActual > $minDefault) ? $minActual : '' }}">
                        <input type="hidden" name="maximo" id="inputMaximo"
                               value="{{ ($maxActual < $maxDefault) ? $maxActual : '' }}">

                        <div class="price-range-readout" id="priceReadout">
                            s/ {{ (int) $minActual }} — s/ {{ (int) $maxActual }}
                        </div>

                        @if($hayFiltrosActivos)
                            <a href="{{ $urlRemoverFiltros }}" class="btn-remove-filters" id="btnRemoverFiltros">
                                Remover filtros
                            </a>
                        @endif
                    </div>

                    <!-- SOLO CON STOCK -->
                    <label class="stock-auto-check">
                        <input type="checkbox" name="disponibles" value="1" id="checkDisponibles" @checked(!empty($filtros['disponibles']))>
                        <span>Solo con stock</span>
                    </label>

                    <!-- FILTRAR POR (EXCLUSIVO PARA COMEDEROS) -->
                    @if($esSeccionComederos)
                        <div class="filtrar-por-box">
                            <span class="filter-block-title">Filtrar por</span>
                            <div class="filtrar-por-list">
                                <label class="filtrar-radio-row">
                                    <input type="radio"
                                           name="tipo_comedero"
                                           value=""
                                           class="tipo-comedero-radio"
                                           @checked(empty($tipoComederoActivo))>
                                    <span>Todos</span>
                                </label>

                                @foreach($tiposComederoOpciones as $tipoComedero)
                                    <label class="filtrar-radio-row">
                                        <input type="radio"
                                               name="tipo_comedero"
                                               value="{{ $tipoComedero }}"
                                               class="tipo-comedero-radio"
                                               @checked(mb_strtolower($tipoComederoActivo) === mb_strtolower($tipoComedero))>
                                        <span>{{ $tipoComedero }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- MARCAS: SE MUESTRA EN COLLARES, CATNIP Y COMEDEROS -->
                    @php
                        $seccionUsaMarcasArriba = $esSeccionAlimentoSeco
                            || $esSeccionAlimentoHumedo
                            || $esSeccionSnacks
                            || $esSeccionLeches
                            || $esSeccionArenaAglomerante
                            || $esSeccionArenaSilice
                            || $esSeccionArenaBiodegradable
                            || $esSeccionAreneros
                            || $esSeccionCamasCueva
                            || $esSeccionCamasAcolchadas
                            || $esSeccionHamacasVentana
                            || $esSeccionMantas
                            || $esSeccionCepillos
                            || $esSeccionShampoo
                            || $esSeccionCortaunas
                            || $esSeccionDental
                            || $esSeccionCanas
                            || $esSeccionPelotas
                            || $esSeccionRatones
                            || $esSeccionTuneles
                            || $esSeccionRascadores
                            || $esSeccionTreats;
                    @endphp
                    @if($tieneMarcasDisponibles && !$seccionUsaMarcasArriba)
                        <div class="brands-filter-box">
                            <span class="filter-block-title">Marcas</span>
                            <div class="brands-list">
                                @foreach($marcasOpciones as $marca)
                                    @php
                                        $mLower = mb_strtolower($marca['nombre']);
                                        $estaMarcada = in_array($mLower, $marcasSeleccionadas, true);
                                        $mostrarContador = $esSeccionComederos && !empty($tipoComederoActivo);
                                        $cantidadMarca = $mostrarContador ? ($conteoProductosPorMarca[$mLower] ?? 0) : null;
                                    @endphp
                                    <label class="brand-option-row {{ ($mostrarContador && $cantidadMarca === 0) ? 'brand-zero-count' : '' }}">
                                        <span class="brand-left-check">
                                            <input type="checkbox"
                                                   name="marcas[]"
                                                   value="{{ $marca['nombre'] }}"
                                                   data-search-term="{{ $marca['buscar'] ?? $marca['nombre'] }}"
                                                   class="brand-checkbox"
                                                   @checked($estaMarcada)>
                                            <span class="brand-name-text">{{ $marca['nombre'] }}</span>
                                            @if($mostrarContador)
                                                <span class="brand-count-badge">({{ $cantidadMarca }})</span>
                                            @endif
                                        </span>

                                        <span class="brand-logo-slot" title="Logo {{ $marca['nombre'] }}">
                                            <img src="{{ asset($marca['logo']) }}"
                                                 alt="{{ $marca['nombre'] }}"
                                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                                            <span class="brand-logo-placeholder" style="display:none;">{{ $marca['sigla'] }}</span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </form>

                <!-- SUBCATEGORÍAS DE LA CATEGORÍA ACTUAL -->
                <ul class="sidebar-subcat-list">
                    @php
                        $paramsTodos = array_filter([
                            'categoria' => $filtros['categoria'] ?? null,
                            'minimo' => ($minActual > $minDefault) ? $minActual : null,
                            'maximo' => ($maxActual < $maxDefault) ? $maxActual : null,
                            'orden' => (!empty($filtros['orden']) && $filtros['orden'] !== 'nombre') ? $filtros['orden'] : null,
                            'disponibles' => !empty($filtros['disponibles']) ? 1 : null,
                        ]);
                    @endphp
                    <li>
                        <a href="{{ route('productos.index', $paramsTodos) }}"
                           class="{{ empty($subcategoriaActiva) ? 'active' : '' }}">
                            {{ $textoTodosCategoria }}
                        </a>
                    </li>

                    @foreach($subcategoriasOpciones as $subcat)
                        @php
                            $esSubcatActiva = mb_strtolower($subcategoriaActiva) === mb_strtolower($subcat);
                            $nuevaSubcat = $esSubcatActiva ? null : $subcat;

                            $paramsSubcat = array_filter([
                                'categoria' => $filtros['categoria'] ?? null,
                                'subcategoria' => $nuevaSubcat,
                                'buscar' => $nuevaSubcat,
                                'minimo' => ($minActual > $minDefault) ? $minActual : null,
                                'maximo' => ($maxActual < $maxDefault) ? $maxActual : null,
                                'orden' => (!empty($filtros['orden']) && $filtros['orden'] !== 'nombre') ? $filtros['orden'] : null,
                                'disponibles' => !empty($filtros['disponibles']) ? 1 : null,
                            ]);
                        @endphp
                        <li>
                            <a href="{{ route('productos.index', $paramsSubcat) }}"
                               class="{{ $esSubcatActiva ? 'active' : '' }}">
                                {{ $subcat }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </aside>

            <!-- COLUMNA DERECHA: ORDENAMIENTO A LA DERECHA + CUADROS DE PRODUCTO BLANCOS -->
            <section>
                <div class="catalog-top-toolbar">
                    <p class="results-count">{{ $productos->total() }} productos encontrados</p>

                    <div class="top-sort-wrap">
                        <select class="top-sort-select" id="ordenTopSelect" aria-label="Ordenar productos">
                            @foreach(['nombre'=>'Orden predeterminado','menor'=>'Ordenar por precio: bajo a alto','mayor'=>'Ordenar por precio: alto a bajo','nuevos'=>'Ordenar por más recientes'] as $valor => $texto)
                                <option value="{{ $valor }}" @selected(($filtros['orden'] ?? 'nombre') === $valor)>
                                    {{ $texto }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mimishi-products-grid">
                    @forelse($productos as $producto)
                        @php
                            $tieneOferta = ($producto->precio < $producto->precio_normal) && $producto->precio_normal > 0;
                            $porcentajeDescuento = $tieneOferta
                                ? round((($producto->precio_normal - $producto->precio) / $producto->precio_normal) * 100)
                                : 0;
                        @endphp

                        <article class="mimishi-product-card">
                            @if($tieneOferta && $porcentajeDescuento > 0)
                                <span class="discount-circle-badge">Ahorras {{ $porcentajeDescuento }}%</span>
                            @endif

                            <a class="mimishi-product-img" href="{{ route('productos.show', $producto->id) }}">
                                @if($producto->imagen)
                                    <img src="{{ asset('storage/' . $producto->imagen) }}"
                                         alt="{{ $producto->nombre }}"
                                         loading="lazy"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <span class="fallback" style="display:none;">🐾</span>
                                @else
                                    <span class="fallback">🐾</span>
                                @endif

                                @if($producto->stock_actual <= 0)
                                    <span class="sold-out-strip">Agotado</span>
                                @endif
                            </a>

                            <div class="mimishi-product-body">
                                <h3>{{ $producto->nombre }}</h3>
                                @if(!empty($producto->presentacion))
                                    <span class="prod-presentation">{{ $producto->presentacion }}</span>
                                @endif

                                <div class="prod-price-row">
                                    @if($tieneOferta)
                                        <span class="prod-old-price">S/{{ number_format($producto->precio_normal, 2) }}</span>
                                    @endif
                                    <span class="prod-current-price">S/{{ number_format($producto->precio, 2) }}</span>
                                </div>

                                <a class="btn-view-product" href="{{ route('productos.show', $producto->id) }}">
                                    {{ $producto->stock_actual > 0 ? 'Ver producto' : 'Leer más' }}
                                </a>
                            </div>
                        </article>
                    @empty
                        <div style="grid-column: 1 / -1; text-align:center; padding:55px 24px; background:#ffffff; border-radius:4px;">
                            <h2 style="font-size:20px; color:#3c2417; margin-bottom:8px;">No encontramos productos en esta selección</h2>
                            <p style="color:#7d7570; font-size:14px; margin-bottom:20px;">Prueba moviendo el rango de precio, cambiando las opciones o quitando los filtros aplicados.</p>
                            <a class="btn-remove-filters" style="max-width:220px; margin:0 auto;" href="{{ $urlRemoverFiltros }}">
                                Remover filtros
                            </a>
                        </div>
                    @endforelse
                </div>

                @include('partials.tienda-pagination', ['paginador' => $productos])
            </section>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('autoFilterForm');
        const sliderMin = document.getElementById('sliderMin');
        const sliderMax = document.getElementById('sliderMax');
        const rangeFill = document.getElementById('rangeFill');
        const priceReadout = document.getElementById('priceReadout');
        const inputMinimo = document.getElementById('inputMinimo');
        const inputMaximo = document.getElementById('inputMaximo');
        const ordenTopSelect = document.getElementById('ordenTopSelect');
        const inputOrdenHidden = document.getElementById('inputOrdenHidden');
        const stockCheck = document.getElementById('checkDisponibles');
        const brandCheckboxes = document.querySelectorAll('.brand-checkbox');
        const alimentoEdadRadios = document.querySelectorAll('.alimento-edad-radio');
        const snacksSaborChecks = document.querySelectorAll('.snacks-sabor-check');
        const snacksTexturaChecks = document.querySelectorAll('.snacks-textura-check');
        const lechesTipoChecks = document.querySelectorAll('.leches-tipo-check');
        const lechesEtapaChecks = document.querySelectorAll('.leches-etapa-check');
        const lechesPresentacionChecks = document.querySelectorAll('.leches-presentacion-check');
        const arenaAglomAromaChecks = document.querySelectorAll('.arena-aglom-aroma-check');
        const arenaAglomPesoChecks = document.querySelectorAll('.arena-aglom-peso-check');
        const arenaAglomGranoChecks = document.querySelectorAll('.arena-aglom-grano-check');
        const arenaSiliceAromaChecks = document.querySelectorAll('.arena-silice-aroma-check');
        const arenaSilicePresChecks = document.querySelectorAll('.arena-silice-pres-check');
        const arenaBioMaterialChecks = document.querySelectorAll('.arena-bio-material-check');
        const arenaBioAromaChecks = document.querySelectorAll('.arena-bio-aroma-check');
        const arenerosTipoChecks = document.querySelectorAll('.areneros-tipo-check');
        const arenerosTamanoChecks = document.querySelectorAll('.areneros-tamano-check');
        const camasCuevaMaterialChecks = document.querySelectorAll('.camas-cueva-material-check');
        const camasCuevaFormaChecks = document.querySelectorAll('.camas-cueva-forma-check');
        const camasCuevaColorChecks = document.querySelectorAll('.camas-cueva-color-check');
        const camasAcolchadasEstiloChecks = document.querySelectorAll('.camas-acolchadas-estilo-check');
        const camasAcolchadasTamanoChecks = document.querySelectorAll('.camas-acolchadas-tamano-check');
        const camasAcolchadasColorChecks = document.querySelectorAll('.camas-acolchadas-color-check');
        const hamacasSujecionChecks = document.querySelectorAll('.hamacas-sujecion-check');
        const hamacasDisenoChecks = document.querySelectorAll('.hamacas-diseno-check');
        const hamacasPesoChecks = document.querySelectorAll('.hamacas-peso-check');
        const mantasTipoChecks = document.querySelectorAll('.mantas-tipo-check');
        const mantasTamanoChecks = document.querySelectorAll('.mantas-tamano-check');
        const mantasColorChecks = document.querySelectorAll('.mantas-color-check');
        const cepillosTipoChecks = document.querySelectorAll('.cepillos-tipo-check');
        const cepillosPeloChecks = document.querySelectorAll('.cepillos-pelo-check');
        const shampooTipoChecks = document.querySelectorAll('.shampoo-tipo-check');
        const shampooBeneficioChecks = document.querySelectorAll('.shampoo-beneficio-check');
        const cortaunasTipoChecks = document.querySelectorAll('.cortaunas-tipo-check');
        const dentalFormatoChecks = document.querySelectorAll('.dental-formato-check');
        const dentalSaborChecks = document.querySelectorAll('.dental-sabor-check');
        const canasTipoChecks = document.querySelectorAll('.canas-tipo-check');
        const canasCaracteristicaChecks = document.querySelectorAll('.canas-caracteristica-check');
        const pelotasTipoChecks = document.querySelectorAll('.pelotas-tipo-check');
        const pelotasCaracteristicaChecks = document.querySelectorAll('.pelotas-caracteristica-check');
        const ratonesTipoChecks = document.querySelectorAll('.ratones-tipo-check');
        const ratonesCaracteristicaChecks = document.querySelectorAll('.ratones-caracteristica-check');
        const tunelesDisenoChecks = document.querySelectorAll('.tuneles-diseno-check');
        const tunelesMaterialChecks = document.querySelectorAll('.tuneles-material-check');
        const tipoComederoRadios = document.querySelectorAll('.tipo-comedero-radio');
        const rascadorMaterialRadios = document.querySelectorAll('.rascador-material-radio');
        const rascadorColorChecks = document.querySelectorAll('.rascador-color-check');
        const rascadorTipoChecks = document.querySelectorAll('.rascador-tipo-check');
        const ropaSexoRadios = document.querySelectorAll('.ropa-sexo-radio');
        const ropaTipoTodosCheck = document.getElementById('ropaTipoTodosCheck');
        const ropaTipoChecks = document.querySelectorAll('.ropa-tipo-check');
        const ropaTallaSelect = document.getElementById('ropaTallaSelect');
        const treatsSaborRadios = document.querySelectorAll('.treats-sabor-radio');

        const setupCollapsiblePanel = (btnId, panelId) => {
            const btn = document.getElementById(btnId);
            const panel = document.getElementById(panelId);
            if (btn && panel) {
                btn.addEventListener('click', () => {
                    const isCollapsed = panel.classList.toggle('is-collapsed');
                    btn.classList.toggle('is-open', !isCollapsed);
                    btn.setAttribute('aria-expanded', String(!isCollapsed));
                });
            }
        };

        setupCollapsiblePanel('btnToggleRascadorMarcas', 'panelRascadorMarcas');
        setupCollapsiblePanel('btnToggleSecoMarcas', 'panelSecoMarcas');
        setupCollapsiblePanel('btnToggleHumedoMarcas', 'panelHumedoMarcas');
        setupCollapsiblePanel('btnToggleSnacksMarcas', 'panelSnacksMarcas');
        setupCollapsiblePanel('btnToggleSnacksSabor', 'panelSnacksSabor');
        setupCollapsiblePanel('btnToggleSnacksTextura', 'panelSnacksTextura');
        setupCollapsiblePanel('btnToggleLechesMarcas', 'panelLechesMarcas');
        setupCollapsiblePanel('btnToggleArenaAglomMarcas', 'panelArenaAglomMarcas');
        setupCollapsiblePanel('btnToggleArenaSiliceMarcas', 'panelArenaSiliceMarcas');
        setupCollapsiblePanel('btnToggleArenaBioMarcas', 'panelArenaBioMarcas');
        setupCollapsiblePanel('btnToggleArenerosMarcas', 'panelArenerosMarcas');
        setupCollapsiblePanel('btnToggleCamasCuevaMarcas', 'panelCamasCuevaMarcas');
        setupCollapsiblePanel('btnToggleCamasAcolchadasMarcas', 'panelCamasAcolchadasMarcas');
        setupCollapsiblePanel('btnToggleHamacasMarcas', 'panelHamacasMarcas');
        setupCollapsiblePanel('btnToggleMantasMarcas', 'panelMantasMarcas');
        setupCollapsiblePanel('btnToggleCepillosMarcas', 'panelCepillosMarcas');
        setupCollapsiblePanel('btnToggleShampooMarcas', 'panelShampooMarcas');
        setupCollapsiblePanel('btnToggleCortaunasMarcas', 'panelCortaunasMarcas');
        setupCollapsiblePanel('btnToggleDentalMarcas', 'panelDentalMarcas');
        setupCollapsiblePanel('btnToggleCanasMarcas', 'panelCanasMarcas');
        setupCollapsiblePanel('btnTogglePelotasMarcas', 'panelPelotasMarcas');
        setupCollapsiblePanel('btnToggleRatonesMarcas', 'panelRatonesMarcas');
        setupCollapsiblePanel('btnToggleTunelesMarcas', 'panelTunelesMarcas');

        const minLimit = parseInt(sliderMin.min, 10);
        const maxLimit = parseInt(sliderMax.max, 10);

        const updateSliderUI = (activeThumb) => {
            let valMin = parseInt(sliderMin.value, 10);
            let valMax = parseInt(sliderMax.value, 10);

            if (valMin > valMax) {
                if (activeThumb === 'min') {
                    valMin = valMax;
                    sliderMin.value = valMin;
                } else {
                    valMax = valMin;
                    sliderMax.value = valMax;
                }
            }

            sliderMin.style.zIndex = (valMin > maxLimit - 10) ? '5' : '3';
            sliderMax.style.zIndex = '4';

            const percentMin = ((valMin - minLimit) / (maxLimit - minLimit)) * 100;
            const percentMax = ((valMax - minLimit) / (maxLimit - minLimit)) * 100;

            rangeFill.style.left = percentMin + '%';
            rangeFill.style.width = (percentMax - percentMin) + '%';
            priceReadout.textContent = `s/ ${valMin} — s/ ${valMax}`;

            inputMinimo.value = valMin > minLimit ? valMin : '';
            inputMaximo.value = valMax < maxLimit ? valMax : '';
        };

        const getCheckedValues = (nodeList) => Array.from(nodeList)
            .filter(cb => cb.checked)
            .map(cb => cb.value.trim());

        const syncCombinedSearchAndSubmit = () => {
            const subcatInput = form.querySelector('input[name="subcategoria"]');
            const subcatVal = subcatInput ? subcatInput.value.trim() : '';

            const checkedAlimentoEdad = form.querySelector('.alimento-edad-radio:checked');
            const alimentoEdadVal = checkedAlimentoEdad ? checkedAlimentoEdad.value.trim() : '';

            const checkedTipoComedero = form.querySelector('.tipo-comedero-radio:checked');
            const tipoComederoVal = checkedTipoComedero ? checkedTipoComedero.value.trim() : '';

            const checkedRascadorMaterial = form.querySelector('.rascador-material-radio:checked');
            const rascadorMaterialVal = checkedRascadorMaterial ? checkedRascadorMaterial.value.trim() : '';

            const checkedRopaSexo = form.querySelector('.ropa-sexo-radio:checked');
            const ropaSexoVal = checkedRopaSexo ? checkedRopaSexo.value.trim() : '';

            const ropaTallaVal = ropaTallaSelect ? ropaTallaSelect.value.trim() : '';

            const checkedTreatsSabor = form.querySelector('.treats-sabor-radio:checked');
            const treatsSaborVal = checkedTreatsSabor ? checkedTreatsSabor.value.trim() : '';

            const selectedBrands = Array.from(brandCheckboxes)
                .filter(cb => cb.checked)
                .map(cb => (cb.dataset.searchTerm || cb.value).trim());

            const combined = [
                subcatVal,
                alimentoEdadVal,
                ...getCheckedValues(snacksSaborChecks),
                ...getCheckedValues(snacksTexturaChecks),
                ...getCheckedValues(lechesTipoChecks),
                ...getCheckedValues(lechesEtapaChecks),
                ...getCheckedValues(lechesPresentacionChecks),
                ...getCheckedValues(arenaAglomAromaChecks),
                ...getCheckedValues(arenaAglomPesoChecks),
                ...getCheckedValues(arenaAglomGranoChecks),
                ...getCheckedValues(arenaSiliceAromaChecks),
                ...getCheckedValues(arenaSilicePresChecks),
                ...getCheckedValues(arenaBioMaterialChecks),
                ...getCheckedValues(arenaBioAromaChecks),
                ...getCheckedValues(arenerosTipoChecks),
                ...getCheckedValues(arenerosTamanoChecks),
                ...getCheckedValues(camasCuevaMaterialChecks),
                ...getCheckedValues(camasCuevaFormaChecks),
                ...getCheckedValues(camasCuevaColorChecks),
                ...getCheckedValues(camasAcolchadasEstiloChecks),
                ...getCheckedValues(camasAcolchadasTamanoChecks),
                ...getCheckedValues(camasAcolchadasColorChecks),
                ...getCheckedValues(hamacasSujecionChecks),
                ...getCheckedValues(hamacasDisenoChecks),
                ...getCheckedValues(hamacasPesoChecks),
                ...getCheckedValues(mantasTipoChecks),
                ...getCheckedValues(mantasTamanoChecks),
                ...getCheckedValues(mantasColorChecks),
                ...getCheckedValues(cepillosTipoChecks),
                ...getCheckedValues(cepillosPeloChecks),
                ...getCheckedValues(shampooTipoChecks),
                ...getCheckedValues(shampooBeneficioChecks),
                ...getCheckedValues(cortaunasTipoChecks),
                ...getCheckedValues(dentalFormatoChecks),
                ...getCheckedValues(dentalSaborChecks),
                ...getCheckedValues(canasTipoChecks),
                ...getCheckedValues(canasCaracteristicaChecks),
                ...getCheckedValues(pelotasTipoChecks),
                ...getCheckedValues(pelotasCaracteristicaChecks),
                ...getCheckedValues(ratonesTipoChecks),
                ...getCheckedValues(ratonesCaracteristicaChecks),
                ...getCheckedValues(tunelesDisenoChecks),
                ...getCheckedValues(tunelesMaterialChecks),
                tipoComederoVal,
                rascadorMaterialVal,
                ...getCheckedValues(rascadorColorChecks),
                ...getCheckedValues(rascadorTipoChecks),
                ropaSexoVal,
                ...getCheckedValues(ropaTipoChecks),
                ropaTallaVal,
                treatsSaborVal,
                ...selectedBrands
            ].filter(Boolean).join(' ');

            let buscarInput = document.getElementById('inputBuscarCombinado');

            if (combined) {
                if (!buscarInput) {
                    buscarInput = document.createElement('input');
                    buscarInput.type = 'hidden';
                    buscarInput.name = 'buscar';
                    buscarInput.id = 'inputBuscarCombinado';
                    form.appendChild(buscarInput);
                }
                buscarInput.value = combined;
            } else if (buscarInput) {
                buscarInput.remove();
            }

            form.submit();
        };

        updateSliderUI();

        sliderMin.addEventListener('input', () => updateSliderUI('min'));
        sliderMax.addEventListener('input', () => updateSliderUI('max'));

        sliderMin.addEventListener('change', () => form.submit());
        sliderMax.addEventListener('change', () => form.submit());

        ordenTopSelect.addEventListener('change', () => {
            inputOrdenHidden.value = ordenTopSelect.value;
            form.submit();
        });

        stockCheck.addEventListener('change', () => form.submit());

        const allAutoSubmitCheckboxes = [
            ...brandCheckboxes,
            ...snacksSaborChecks,
            ...snacksTexturaChecks,
            ...lechesTipoChecks,
            ...lechesEtapaChecks,
            ...lechesPresentacionChecks,
            ...arenaAglomAromaChecks,
            ...arenaAglomPesoChecks,
            ...arenaAglomGranoChecks,
            ...arenaSiliceAromaChecks,
            ...arenaSilicePresChecks,
            ...arenaBioMaterialChecks,
            ...arenaBioAromaChecks,
            ...arenerosTipoChecks,
            ...arenerosTamanoChecks,
            ...camasCuevaMaterialChecks,
            ...camasCuevaFormaChecks,
            ...camasCuevaColorChecks,
            ...camasAcolchadasEstiloChecks,
            ...camasAcolchadasTamanoChecks,
            ...camasAcolchadasColorChecks,
            ...hamacasSujecionChecks,
            ...hamacasDisenoChecks,
            ...hamacasPesoChecks,
            ...mantasTipoChecks,
            ...mantasTamanoChecks,
            ...mantasColorChecks,
            ...cepillosTipoChecks,
            ...cepillosPeloChecks,
            ...shampooTipoChecks,
            ...shampooBeneficioChecks,
            ...cortaunasTipoChecks,
            ...dentalFormatoChecks,
            ...dentalSaborChecks,
            ...canasTipoChecks,
            ...canasCaracteristicaChecks,
            ...pelotasTipoChecks,
            ...pelotasCaracteristicaChecks,
            ...ratonesTipoChecks,
            ...ratonesCaracteristicaChecks,
            ...tunelesDisenoChecks,
            ...tunelesMaterialChecks,
            ...rascadorColorChecks,
            ...rascadorTipoChecks,
        ];

        allAutoSubmitCheckboxes.forEach(cb => {
            cb.addEventListener('change', syncCombinedSearchAndSubmit);
        });

        const setupToggleableRadios = (radios) => {
            radios.forEach(radio => {
                radio.addEventListener('click', () => {
                    if (radio.dataset.wasChecked === '1') {
                        radio.checked = false;
                        radio.dataset.wasChecked = '0';
                        syncCombinedSearchAndSubmit();
                    }
                });
                radio.addEventListener('change', syncCombinedSearchAndSubmit);
            });
        };

        setupToggleableRadios(alimentoEdadRadios);
        setupToggleableRadios(rascadorMaterialRadios);
        setupToggleableRadios(ropaSexoRadios);
        setupToggleableRadios(treatsSaborRadios);

        tipoComederoRadios.forEach(radio => {
            radio.addEventListener('change', syncCombinedSearchAndSubmit);
        });

        if (ropaTipoTodosCheck) {
            ropaTipoTodosCheck.addEventListener('change', () => {
                if (ropaTipoTodosCheck.checked) {
                    ropaTipoChecks.forEach(cb => { cb.checked = false; });
                    syncCombinedSearchAndSubmit();
                } else {
                    ropaTipoTodosCheck.checked = true;
                }
            });
        }

        ropaTipoChecks.forEach(cb => {
            cb.addEventListener('change', () => {
                if (ropaTipoTodosCheck) {
                    const anyChecked = Array.from(ropaTipoChecks).some(item => item.checked);
                    ropaTipoTodosCheck.checked = !anyChecked;
                }
                syncCombinedSearchAndSubmit();
            });
        });

        if (ropaTallaSelect) {
            ropaTallaSelect.addEventListener('change', syncCombinedSearchAndSubmit);
        }
    });
</script>
@endsection