<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
class ReclamoController extends Controller
{
    public function index(Request $request)
    {
        $reclamos=DB::table('reclamos')->where('user_id',$request->user()->id)->latest('id')->paginate(10);
        $pedidos=DB::table('pedidos')->where('user_id',$request->user()->id)->latest('id')->get(['id','numero_pedido']);
        return view('cliente.reclamos',compact('reclamos','pedidos'));
    }
    public function store(Request $request)
    {
        $d=$request->validate(['pedido_id'=>'required|integer','tipo'=>'required|in:reclamo,queja','tipo_documento'=>'required|in:DNI,CE','numero_documento'=>['required','regex:/^[0-9A-Za-z]{8,20}$/'],'descripcion'=>'required|string|max:2000','pedido_cliente'=>'required|string|max:1000']);
        $u=$request->user();
        $pedido=DB::table('pedidos')->where('id',$d['pedido_id'])->where('user_id',$u->id)->firstOrFail();
        DB::transaction(function() use($d,$u,$pedido){
            $id=DB::table('reclamos')->insertGetId($d+['numero_reclamo'=>'REC-'.Str::upper(Str::random(16)),'user_id'=>$u->id,'nombre_cliente'=>$u->name,'email'=>$u->email,'telefono'=>$u->telefono,'direccion_cliente'=>$pedido->direccion_entrega,'bien_contratado'=>'producto','monto_reclamado'=>$pedido->total,'estado'=>'pendiente','created_at'=>now(),'updated_at'=>now()]);
            DB::table('reclamo_seguimientos')->insert(['reclamo_id'=>$id,'registrado_por'=>$u->id,'estado_nuevo'=>'pendiente','descripcion'=>'Solicitud registrada.','visible_cliente'=>true,'created_at'=>now(),'updated_at'=>now()]);
        });
        return back()->with('success','Tu solicitud fue registrada.');
    }
}
