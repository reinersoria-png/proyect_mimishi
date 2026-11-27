<?php
namespace App\Support;

class ClasificacionProducto
{
    public static function sugerir(string $categoria, string $nombre): string
    {
        $cat = mb_strtolower(trim($categoria));
        $nombre = mb_strtolower($nombre);
        $reglas = [
            'arena aglomerante' => ['aglomerante'], 'arena de sílice' => ['sílice','silice'],
            'arena biodegradable' => ['biodegradable','tofu'], 'areneros y palas' => ['pala','arenero'],
            'alimento seco' => ['alimento seco','croqueta'], 'alimento húmedo' => ['alimento húmedo','alimento humedo'],
            'snacks' => ['snack'], 'cañas y plumas' => ['caña','pluma'], 'pelotas interactivas' => ['pelota'],
            'ratones y peluches' => ['ratón','raton','peluche'], 'túneles' => ['túnel','tunel'],
            'bebederos' => ['bebedero','fuente'], 'comederos' => ['comedero'], 'rascadores' => ['rascador'],
            'camas cueva' => ['cama cueva','iglú'], 'camas acolchadas' => ['cama acolchada'],
            'cepillos y peines' => ['cepillo','peine'], 'cortaúñas' => ['cortaúñas'],
        ];
        foreach (CatalogoConfig::subcategorias($cat) as $sub) {
            foreach ($reglas[mb_strtolower($sub)] ?? [mb_strtolower($sub)] as $termino) {
                if ($sub !== 'General' && str_contains($nombre, $termino)) return $sub;
            }
        }
        return 'General';
    }
}
