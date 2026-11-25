<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CatalogoController extends Controller
{
    private function productos()
    {
        $oferta=\App\Support\PrecioPromocional::consulta();
        return DB::table('productos as p')
            ->join('categorias as c', 'c.id', '=', 'p.categoria_id')
            ->leftJoin('inventarios as i', 'i.producto_id', '=', 'p.id')
            ->where('p.estado', true)->where('c.estado', true)
            ->select('p.id','p.categoria_id','p.sku','p.nombre','p.descripcion','p.marca','p.presentacion','p.estado','p.precio as precio_normal', 'c.nombre as categoria_nombre')
            ->selectRaw(\App\Support\PrecioPromocional::expresion($oferta).' as precio', $oferta->getBindings())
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
        $filtros = $request->validate([
            'buscar' => 'nullable|string|max:100',
            'categoria' => 'nullable|integer|min:1',
            'minimo' => 'nullable|numeric|min:0|max:99999999.99',
            'maximo' => 'nullable|numeric|min:0|max:99999999.99',
            'orden' => 'nullable|in:nombre,menor,mayor,nuevos',
            'disponibles' => 'nullable|boolean',
        ]);
        if (isset($filtros['minimo'], $filtros['maximo']) && $filtros['minimo'] > $filtros['maximo']) {
            return redirect()->route('productos.index')->withErrors(['maximo' => 'El precio máximo debe ser mayor o igual al mínimo.']);
        }
        $consulta = $this->productos();
        if (!empty($filtros['buscar'])) {
            $texto = '%'.$filtros['buscar'].'%';
            $consulta->where(fn ($q) => $q->where('p.nombre', 'like', $texto)->orWhere('p.marca', 'like', $texto)->orWhere('p.descripcion', 'like', $texto)->orWhere('p.sku', 'like', $texto));
        }
        if (!empty($filtros['categoria'])) $consulta->where('p.categoria_id', $filtros['categoria']);
        $oferta=\App\Support\PrecioPromocional::consulta();
        $expr=\App\Support\PrecioPromocional::expresion($oferta);
        if (isset($filtros['minimo'])) $consulta->whereRaw($expr.' >= ?', [...$oferta->getBindings(),$filtros['minimo']]);
        if (isset($filtros['maximo'])) $consulta->whereRaw($expr.' <= ?', [...$oferta->getBindings(),$filtros['maximo']]);
        if (!empty($filtros['disponibles'])) $consulta->where('i.stock_actual', '>', 0);
        match ($filtros['orden'] ?? 'nombre') {
            'menor' => $consulta->orderBy('precio'),
            'mayor' => $consulta->orderByDesc('precio'),
            'nuevos' => $consulta->orderByDesc('p.id'),
            default => $consulta->orderBy('p.nombre'),
        };
        $productos = $consulta->orderBy('p.id')->paginate(12)->withQueryString();
        $categorias = Categoria::where('estado', true)->orderBy('nombre')->get();
        return view('productos.index', compact('productos', 'categorias', 'filtros'));
    }

    public function show(int $producto)
    {
        $producto = $this->productos()->where('p.id', $producto)->firstOrFail();
        return view('productos.show', compact('producto'));
    }
}
