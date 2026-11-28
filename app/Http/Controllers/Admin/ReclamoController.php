<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class ReclamoController extends Controller
{
    public function index(Request $request)
    {
        $f=$request->validate(['estado'=>'nullable|in:pendiente,en_revision,resuelto','buscar'=>'nullable|string|max:100']);
        $reclamos=DB::table('reclamos as r')->leftJoin('pedidos as p','p.id','=','r.pedido_id')->select('r.*','p.numero_pedido')->when(isset($f['estado']),fn($q)=>$q->where('r.estado',$f['estado']))->when(!empty($f['buscar']),fn($q)=>$q->where(fn($x)=>$x->where('r.numero_reclamo','like','%'.$f['buscar'].'%')->orWhere('r.nombre_cliente','like','%'.$f['buscar'].'%')))->latest('r.id')->paginate(15)->withQueryString();
        return view('admin.reclamos',compact('reclamos'));
    }
    public function update(Request $request,int $reclamo)
    {
        $d=$request->validate(['estado'=>'required|in:en_revision,resuelto','respuesta'=>'required|string|max:2000']);
        DB::transaction(function() use($request,$reclamo,$d){
            $r=DB::table('reclamos')->where('id',$reclamo)->lockForUpdate()->firstOrFail();
            if($r->estado==='resuelto') throw ValidationException::withMessages(['estado'=>'La solicitud ya fue resuelta.']);
            DB::table('reclamos')->where('id',$reclamo)->update($d+['atendido_por'=>$request->user()->id,'fecha_respuesta'=>now(),'updated_at'=>now()]);
            DB::table('reclamo_seguimientos')->insert(['reclamo_id'=>$reclamo,'registrado_por'=>$request->user()->id,'estado_anterior'=>$r->estado,'estado_nuevo'=>$d['estado'],'descripcion'=>$d['respuesta'],'visible_cliente'=>true,'created_at'=>now(),'updated_at'=>now()]);
            if($r->user_id) DB::table('notificaciones')->insert(['user_id'=>$r->user_id,'tipo'=>'reclamo','titulo'=>'Actualización de tu reclamo','mensaje'=>$r->numero_reclamo.': '.$d['estado'],'tipo_referencia'=>'reclamo','referencia_id'=>$reclamo,'url_destino'=>route('reclamos.index',[],false),'created_at'=>now(),'updated_at'=>now()]);
        });
        return back()->with('success','Respuesta registrada.');
    }
}
