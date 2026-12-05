<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Filtro;
use App\Models\Producto;
use App\Support\CatalogoConfig;
use Illuminate\Http\Request;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class FiltroController extends Controller
{
    private function grupos(): array
    {
        return array_map('array_keys', CatalogoConfig::predeterminadas()['filtrosPorSubcategoria']);
    }

    public function index(Request $request)
    {
        $grupos = $this->grupos();
        $datos = $request->validate(['buscar'=>'nullable|string|max:100',
            'subcategoria'=>['nullable', Rule::in(array_keys($grupos))], 'activo'=>'nullable|in:0,1']);
        $filtros = Filtro::query()
            ->when($datos['buscar'] ?? null, fn($q,$texto) => $q->where(fn($q) => $q->where('valor','like','%'.$texto.'%')->orWhere('grupo','like','%'.$texto.'%')))
            ->when($datos['subcategoria'] ?? null, fn($q,$sub) => $q->where('subcategoria',$sub))
            ->when(isset($datos['activo']), fn($q) => $q->where('activo',$datos['activo']))
            ->orderBy('subcategoria')->orderBy('grupo')->orderBy('valor')->paginate(20)->withQueryString();
        return view('admin.filtros.index', compact('filtros','grupos'));
    }

    public function create()
    {
        return view('admin.filtros.form', ['filtro'=>new Filtro(['activo'=>true]), 'grupos'=>$this->grupos()]);
    }

    public function edit(Filtro $filtro)
    {
        return view('admin.filtros.form', ['filtro'=>$filtro, 'grupos'=>$this->grupos()]);
    }

    private function datos(Request $request, ?Filtro $filtro = null): array
    {
        $grupos = $this->grupos();
        $sub = $request->input('subcategoria');
        $grupo = $request->input('grupo');
        if (!is_string($sub) || !is_string($grupo) || !in_array($grupo, $grupos[$sub] ?? [], true)) {
            throw ValidationException::withMessages(['grupo'=>'Selecciona una subcategoría y un grupo válidos.']);
        }
        $request->merge(['subcategoria'=>$sub,'grupo'=>$grupo]);
        $unico = Rule::unique('filtros','valor')->where(fn($q) => $q->where('subcategoria',$sub)->where('grupo',$grupo));
        if ($filtro) $unico->ignore($filtro->id);
        return $request->validate(['subcategoria'=>'required|string|max:100','grupo'=>'required|string|max:60',
            'valor'=>['required','string','max:100',$unico], 'activo'=>'required|boolean']);
    }

    public function store(Request $request)
    {
        $datos = $this->datos($request);
        try {
            Filtro::create($datos);
        } catch (UniqueConstraintViolationException $e) {
            throw ValidationException::withMessages(['valor'=>'Esta opción ya existe en la subcategoría y grupo seleccionados.']);
        }
        return redirect()->route('admin.filtros.index')->with('success','Filtro registrado correctamente.');
    }

    public function update(Request $request, Filtro $filtro)
    {
        $datos = $this->datos($request,$filtro);
        try {
            DB::transaction(function () use ($filtro, $datos) {
                $actual = Filtro::whereKey($filtro->id)->lockForUpdate()->firstOrFail();
                $cambiaUbicacion = $actual->subcategoria !== $datos['subcategoria'] || $actual->grupo !== $datos['grupo'];
                $cambiaValor = $actual->valor !== $datos['valor'];

                if ($cambiaUbicacion || $cambiaValor) {
                    Producto::whereRaw('LOWER(TRIM(subcategoria)) = ?', [$actual->subcategoria])
                        ->chunkById(100, function ($productos) use ($actual, $datos, $cambiaUbicacion) {
                            foreach ($productos as $producto) {
                                $producto = Producto::whereKey($producto->id)->lockForUpdate()->firstOrFail();
                                if (mb_strtolower(trim($producto->subcategoria ?? '')) !== $actual->subcategoria) continue;
                                $atributos = $producto->filtros ?? [];
                                $valores = $atributos[$actual->grupo] ?? [];
                                if (!is_array($valores) || !in_array($actual->valor, $valores, true)) continue;

                                // No cambiar la clasificación de productos que ya usan la opción.
                                if ($cambiaUbicacion) {
                                    throw ValidationException::withMessages([
                                        'grupo' => 'Este filtro ya está asignado a productos. Puedes editar su valor o estado. Para cambiar su subcategoría o grupo, retíralo primero de los productos o crea una nueva opción.',
                                    ]);
                                }
                                $atributos[$actual->grupo] = array_values(array_unique(array_map(
                                    fn ($v) => $v === $actual->valor ? $datos['valor'] : $v, $valores
                                )));
                                $producto->update(['filtros' => $atributos]);
                            }
                        });
                }
                $actual->update($datos);
            }, 3);
        } catch (UniqueConstraintViolationException $e) {
            throw ValidationException::withMessages(['valor'=>'Esta opción ya existe en la subcategoría y grupo seleccionados.']);
        }
        return redirect()->route('admin.filtros.index')->with('success','Filtro actualizado correctamente.');
    }
}
