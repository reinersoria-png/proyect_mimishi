<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pedido;
class PedidoController extends Controller {
 public function index(Request $request){
 $f=$request->validate(['buscar'=>'nullable|string|max:100','estado'=>'nullable|in:pendiente_pago,pagado,en_preparacion,listo_despacho,en_camino,cliente_ausente,reprogramado,entregado,cancelado','medio'=>'nullable|in:tarjeta,yape','desde'=>'nullable|date_format:Y-m-d','hasta'=>['nullable','date_format:Y-m-d',...($request->filled('desde')?['after_or_equal:desde']:[])]]);
 $buscar=$f['buscar']??'';
 $pedidos=Pedido::with('user','pagos')->when($buscar,fn($q)=>$q->where(fn($q)=>$q->where('numero_pedido','like','%'.$buscar.'%')->orWhereHas('user',fn($u)=>$u->where('name','like','%'.$buscar.'%')->orWhere('email','like','%'.$buscar.'%'))))
 ->when(isset($f['estado']),fn($q)=>$q->where('estado',$f['estado']))
 ->when(isset($f['medio']),fn($q)=>$q->whereHas('pagos',fn($p)=>$p->where('metodo_pago',$f['medio'])->whereIn('estado',['aprobado','reembolsado'])))
 ->when(isset($f['desde']),fn($q)=>$q->where('created_at','>=',\Illuminate\Support\Carbon::parse($f['desde'],'America/Lima')->utc()))
 ->when(isset($f['hasta']),fn($q)=>$q->where('created_at','<',\Illuminate\Support\Carbon::parse($f['hasta'],'America/Lima')->addDay()->utc()))
 ->latest()->paginate(15)->withQueryString();return view('admin.pedidos.index',compact('pedidos','buscar'));}
 public function show(Pedido $pedido){$pedido->load('user','detalles','pagos','estados','envios.seguimientos','envios.transportista');
 $envio=$pedido->envios->first();
 $transportistas=$envio ? DB::table('transportistas')->where('tipo',$envio->tipo_envio)->where('activo',true)->orderBy('nombre')->get() : collect();
 $reserva=$envio ? DB::table('reservas_entrega as r')->join('horarios_entrega as h','h.id','=','r.horario_entrega_id')->where('r.envio_id',$envio->id)->whereIn('r.estado',['reservada','completada'])->select('h.fecha','h.hora_inicio','h.hora_fin')->latest('r.id')->first() : null;
 $reembolso=DB::table('reembolsos as r')->join('pagos as p','p.id','=','r.pago_id')->where('p.pedido_id',$pedido->id)->select('r.*')->latest('r.id')->first();
 return view('admin.pedidos.show',compact('pedido','envio','transportistas','reserva','reembolso'));}
}
