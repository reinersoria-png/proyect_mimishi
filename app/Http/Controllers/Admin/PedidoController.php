<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pedido;
class PedidoController extends Controller {
 public function index(Request $request){$buscar=$request->validate(['buscar'=>'nullable|string|max:100'])['buscar']??'';$pedidos=Pedido::with('user')->when($buscar,fn($q)=>$q->where('numero_pedido','like','%'.$buscar.'%'))->latest()->paginate(15)->withQueryString();return view('admin.pedidos.index',compact('pedidos','buscar'));}
 public function show(Pedido $pedido){$pedido->load('user','detalles','pagos','estados','envios.seguimientos','envios.transportista');
 $envio=$pedido->envios->first();
 $transportistas=$envio ? DB::table('transportistas')->where('tipo',$envio->tipo_envio)->where('activo',true)->orderBy('nombre')->get() : collect();
 $reserva=$envio ? DB::table('reservas_entrega as r')->join('horarios_entrega as h','h.id','=','r.horario_entrega_id')->where('r.envio_id',$envio->id)->whereIn('r.estado',['reservada','completada'])->select('h.fecha','h.hora_inicio','h.hora_fin')->latest('r.id')->first() : null;
 $reembolso=DB::table('reembolsos as r')->join('pagos as p','p.id','=','r.pago_id')->where('p.pedido_id',$pedido->id)->select('r.*')->latest('r.id')->first();
 return view('admin.pedidos.show',compact('pedido','envio','transportistas','reserva','reembolso'));}
}
