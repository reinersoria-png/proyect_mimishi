<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CategoriaController extends Controller
{
    public function index(Request $request)
    {
        $f=$request->validate(['buscar'=>'nullable|string|max:100','estado'=>'nullable|in:0,1']);
        $categorias = Categoria::when(!empty($f['buscar']),fn($q)=>$q->where('nombre','like','%'.$f['buscar'].'%'))
            ->when(isset($f['estado']),fn($q)=>$q->where('estado',$f['estado']))->orderBy('nombre')->paginate(10)->withQueryString();

        return view('admin.categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('admin.categorias.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100|unique:categorias,nombre',
            'descripcion' => 'nullable|string|max:10000',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'estado' => 'required|boolean',
        ]);

        $datos['slug'] = $this->generarSlug($datos['nombre']);

        if ($request->hasFile('imagen')) {
            $datos['imagen'] = $request->file('imagen')
                ->store('categorias', 'public');
        }

        try {
            Categoria::create($datos);
        } catch (\Throwable $e) {
            if ($request->hasFile('imagen') && !empty($datos['imagen'])) Storage::disk('public')->delete($datos['imagen']);
            if ($e instanceof \Illuminate\Database\UniqueConstraintViolationException) throw ValidationException::withMessages(['nombre'=>'La categoría o su identificador ya existe.']);
            throw $e;
        }

        return redirect()
            ->route('admin.categorias.index')
            ->with('success', 'Categoría registrada correctamente.');
    }

    public function edit(Categoria $categoria)
    {
        return view('admin.categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100|unique:categorias,nombre,' . $categoria->id,
            'descripcion' => 'nullable|string|max:10000',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'estado' => 'required|boolean',
        ]);

        $ruta = $request->hasFile('imagen') ? $request->file('imagen')->store('categorias','public') : null;
        try {
            $imagenAnterior = DB::transaction(function () use ($categoria,$datos,$ruta) {
                $actual = Categoria::whereKey($categoria->id)->lockForUpdate()->firstOrFail();
                $origen = mb_strtolower(trim($actual->nombre));
                $destino = mb_strtolower(trim($datos['nombre']));
                $familias = array_keys(\App\Support\CatalogoConfig::opciones()['subcategoriasPorCategoria']);
                $familias = array_merge($familias,['arena','arenas']);
                if ($origen !== $destino && (in_array($origen,$familias,true) || in_array($destino,$familias,true))) {
                    throw ValidationException::withMessages(['nombre'=>'Las familias principales del catálogo conservan su nombre para mantener sus subcategorías y filtros. Puedes crear otra categoría o editar su descripción.']);
                }
                $anterior = $actual->imagen;
                if ($actual->nombre !== $datos['nombre']) $datos['slug'] = $this->generarSlug($datos['nombre'],$actual->id);
                if ($ruta) $datos['imagen']=$ruta;
                $actual->update($datos);
                return $anterior;
            },3);
        } catch (\Throwable $e) {
            if ($ruta) Storage::disk('public')->delete($ruta);
            if ($e instanceof \Illuminate\Database\UniqueConstraintViolationException) throw ValidationException::withMessages(['nombre'=>'La categoría o su identificador ya existe.']);
            throw $e;
        }
        if ($ruta && $imagenAnterior && str_starts_with($imagenAnterior,'categorias/')) Storage::disk('public')->delete($imagenAnterior);

        return redirect()
            ->route('admin.categorias.index')
            ->with('success', 'Categoría actualizada correctamente.');
    }

    private function generarSlug(
        string $nombre,
        ?int $exceptoId = null
    ): string {
        $base = Str::slug($nombre) ?: 'categoria';
        $slug = $base;
        $contador = 2;

        while (
            Categoria::where('slug', $slug)
                ->when($exceptoId, function ($query) use ($exceptoId) {
                    $query->where('id', '!=', $exceptoId);
                })
                ->exists()
        ) {
            $slug = $base . '-' . $contador;
            $contador++;
        }

        return $slug;
    }
}
