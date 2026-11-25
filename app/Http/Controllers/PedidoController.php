<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PedidoController extends Controller
{
    public function index(Request $request)
    {
        $pedidos = DB::table('pedidos')->where('user_id', $request->user()->id)->orderByDesc('id')->paginate(10);
        return view('cliente.pedidos', compact('pedidos'));
    }

    public function seguimiento(Request $request, int $pedido)
    {
        $orden = DB::table('pedidos')->where('id',$pedido)->where('user_id',$request->user()->id)->firstOrFail();
        $envio = DB::table('envios as e')->leftJoin('transportistas as t','t.id','=','e.transportista_id')->join('zonas_entrega as z','z.id','=','e.zona_entrega_id')->where('e.pedido_id',$pedido)->select('e.*','t.nombre as transportista','z.nombre as zona')->first();
        if (!$envio) return redirect()->route('pedidos.ver',$pedido)->withErrors(['seguimiento'=>'El seguimiento estará disponible después de confirmar el pago.']);
        $reserva = DB::table('reservas_entrega as r')->join('horarios_entrega as h','h.id','=','r.horario_entrega_id')->where('r.envio_id',$envio->id)->whereIn('r.estado',['reservada','completada'])->select('h.fecha','h.hora_inicio','h.hora_fin')->latest('r.id')->first();
        $eventos = DB::table('seguimiento_envios')->where('envio_id',$envio->id)->where('visible_cliente',true)->orderByDesc('fecha_evento')->orderByDesc('id')->get();
        $detalles = DB::table('pedido_detalles')->where('pedido_id',$pedido)->get();
        return view('cliente.seguimiento',compact('orden','envio','reserva','eventos','detalles'));
    }

    public function notificaciones(Request $request)
    {
        $notificaciones=DB::table('notificaciones')->where('user_id',$request->user()->id)->orderByDesc('id')->paginate(15);
        return view('cliente.notificaciones',compact('notificaciones'));
    }

    public function leerNotificaciones(Request $request)
    {
        DB::table('notificaciones')->where('user_id',$request->user()->id)->where('leida',false)->update(['leida'=>true,'fecha_lectura'=>now(),'updated_at'=>now()]);
        return back()->with('success','Notificaciones marcadas como leídas.');
    }
}
