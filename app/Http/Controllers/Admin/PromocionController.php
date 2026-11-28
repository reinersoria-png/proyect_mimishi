<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Promocion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
class PromocionController extends Controller
{
    public function index(Request $request)
    {
        $f=$request->validate(['buscar'=>'nullable|string|max:150','estado'=>'nullable|in:0,1']);
        $promociones=Promocion::with('productos.categoria')->when(!empty($f['buscar']),fn($q)=>$q->where('nombre','like','%'.$f['buscar'].'%'))->when(isset($f['estado']),fn($q)=>$q->where('estado',$f['estado']))->latest()->paginate(15)->withQueryString();
        return view('admin.promociones.index',compact('promociones'));
    }
    public function create() { return $this->form(new Promocion); }
    public function edit(Promocion $promocion) { return $this->form($promocion); }
    private function form(Promocion $promocion)
    {
        $productos=DB::table('productos')->where('estado',true)->orderBy('nombre')->get();
        $precios=$promocion->exists ? $promocion->productos()->pluck('promocion_productos.precio_promocional','productos.id') : collect();
        return view('admin.promociones.form',compact('promocion','productos','precios'));
    }
    public function store(Request $request) { return $this->guardar($request,new Promocion); }
    public function update(Request $request,Promocion $promocion) { return $this->guardar($request,$promocion); }
    private function guardar(Request $request,Promocion $promocion)
    {
        $d=$request->validate(['nombre'=>'required|string|max:150','descripcion'=>'nullable|string|max:1000','fecha_inicio'=>'required|date_format:Y-m-d\TH:i','fecha_fin'=>'required|date_format:Y-m-d\TH:i|after:fecha_inicio','estado'=>'required|boolean','precios'=>'required|array|max:1000','precios.*'=>'nullable|numeric|min:0.01|max:99999999.99|decimal:0,2']);
        DB::transaction(function() use($d,$promocion){
            $items=[];
            foreach($d['precios'] as $id=>$precio){
                if($precio===null || $precio==='') continue;
                if(!ctype_digit((string)$id) || (int)$id<1) throw ValidationException::withMessages(['precios'=>'Producto inválido.']);
                $p=DB::table('productos')->where('id',$id)->where('estado',true)->first();
                if(!$p || $precio >= $p->precio) throw ValidationException::withMessages(['precios'=>'Cada precio de oferta debe ser menor al precio normal de un producto activo.']);
                $items[$id]=['precio_promocional'=>$precio];
            }
            if(!$items) throw ValidationException::withMessages(['precios'=>'Ingresa al menos un precio promocional.']);
            $promocion->fill(['nombre'=>$d['nombre'],'descripcion'=>$d['descripcion']??null,'fecha_inicio'=>Carbon::parse($d['fecha_inicio'],'America/Lima')->setTimezone(config('app.timezone')),'fecha_fin'=>Carbon::parse($d['fecha_fin'],'America/Lima')->setTimezone(config('app.timezone')),'estado'=>$d['estado']])->save();
            $promocion->productos()->sync($items);
        });
        return redirect()->route('admin.promociones.index')->with('success','Promoción guardada.');
    }
    public function destroy(Promocion $promocion)
    {
        $promocion->update(['estado'=>false]);
        return back()->with('success','Promoción desactivada.');
    }
}
