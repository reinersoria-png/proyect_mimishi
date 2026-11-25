<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
class CancelacionController extends Controller
{
    private function error($mensaje): never { throw ValidationException::withMessages(['cancelacion'=>$mensaje]); }
    public function cancelar(Request $request,int $pedido)
    {
        $d=$request->validate(['motivo'=>'required|string|max:500']);
        DB::transaction(function() use($request,$pedido,$d){
            $actor=$request->user()->id;
            $orden=DB::table('pedidos')->where('id',$pedido)->where('user_id',$actor)->lockForUpdate()->firstOrFail();
            if($orden->fecha_cancelacion || !in_array($orden->estado,['pendiente_pago','pagado','en_preparacion','listo_despacho'],true)) $this->error('El pedido ya no puede cancelarse.');
            $envios=DB::table('envios')->where('pedido_id',$pedido)->lockForUpdate()->get();
            if($envios->contains(fn($e)=>$e->fecha_despacho || !in_array($e->estado,['pendiente','en_preparacion','listo_despacho'],true))) $this->error('El pedido ya fue despachado.');
            $ahora=now();
            if($orden->fecha_pago){
                $pago=DB::table('pagos')->where('pedido_id',$pedido)->where('estado','aprobado')->lockForUpdate()->first();
                if(!$pago || $pago->pasarela!=='simulador_local') $this->error('El pago requiere revisión administrativa.');
                foreach(DB::table('pedido_detalles')->where('pedido_id',$pedido)->orderBy('producto_id')->get() as $deta){
                    $inv=DB::table('inventarios')->where('producto_id',$deta->producto_id)->lockForUpdate()->first();
                    if(!$inv) $this->error('No se encontró el inventario del producto.');
                    $nuevo=$inv->stock_actual+$deta->cantidad;
                    DB::table('inventarios')->where('id',$inv->id)->update(['stock_actual'=>$nuevo,'ultima_actualizacion'=>$ahora,'updated_at'=>$ahora]);
                    DB::table('movimientos_inventario')->insert(['inventario_id'=>$inv->id,'user_id'=>$actor,'tipo_movimiento'=>'entrada','cantidad'=>$deta->cantidad,'stock_anterior'=>$inv->stock_actual,'stock_posterior'=>$nuevo,'tipo_referencia'=>'cancelacion','referencia_id'=>$pedido,'motivo'=>'Devolución de stock por cancelación','created_at'=>$ahora,'updated_at'=>$ahora]);
                }
                DB::table('reembolsos')->insert(['pago_id'=>$pago->id,'solicitado_por'=>$actor,'monto'=>$pago->monto,'motivo'=>$d['motivo'],'estado'=>'pendiente','created_at'=>$ahora,'updated_at'=>$ahora]);
                DB::table('comprobantes')->where('pedido_id',$pedido)->update(['estado'=>'anulado','updated_at'=>$ahora]);
            }
            foreach($envios as $e){
                $horarios=DB::table('reservas_entrega')->where('envio_id',$e->id)->where('estado','reservada')->pluck('horario_entrega_id');
                DB::table('horarios_entrega')->whereIn('id',$horarios)->orderBy('id')->lockForUpdate()->get();
                DB::table('reservas_entrega')->where('envio_id',$e->id)->where('estado','reservada')->update(['estado'=>'cancelada','fecha_cancelacion'=>$ahora,'updated_at'=>$ahora]);
                DB::table('asignaciones_delivery')->where('envio_id',$e->id)->where('estado','asignado')->update(['estado'=>'cancelado','fecha_finalizacion'=>$ahora,'updated_at'=>$ahora]);
                DB::table('envios')->where('id',$e->id)->update(['estado'=>'cancelado','updated_at'=>$ahora]);
                DB::table('seguimiento_envios')->insert(['envio_id'=>$e->id,'registrado_por'=>$actor,'estado'=>'cancelado','descripcion'=>'Entrega cancelada por el cliente.','fecha_evento'=>$ahora,'visible_cliente'=>true,'created_at'=>$ahora,'updated_at'=>$ahora]);
            }
            DB::table('pedidos')->where('id',$pedido)->update(['estado'=>'cancelado','fecha_cancelacion'=>$ahora,'updated_at'=>$ahora]);
            DB::table('pedido_estados')->insert(['pedido_id'=>$pedido,'estado_anterior'=>$orden->estado,'estado_nuevo'=>'cancelado','cambiado_por'=>$actor,'observacion'=>$d['motivo'],'created_at'=>$ahora,'updated_at'=>$ahora]);
            $this->notificar($orden,$orden->fecha_pago?'Pedido cancelado. Reembolso pendiente de aprobación.':'Pedido pendiente de pago cancelado.');
        },3);
        return back()->with('success','Pedido cancelado.');
    }
    public function reembolsar(Request $request,int $pedido)
    {
        abort_unless(app()->environment('local','testing'),403);
        DB::transaction(function() use($request,$pedido){
            $orden=DB::table('pedidos')->where('id',$pedido)->lockForUpdate()->firstOrFail();
            if(!$orden->fecha_cancelacion || !$orden->fecha_pago) $this->error('No corresponde un reembolso.');
            $pago=DB::table('pagos')->where('pedido_id',$pedido)->where('estado','aprobado')->where('pasarela','simulador_local')->lockForUpdate()->first();
            if(!$pago) $this->error('No hay un pago pendiente de devolución.');
            $r=DB::table('reembolsos')->where('pago_id',$pago->id)->where('estado','pendiente')->lockForUpdate()->first();
            if(!$r) $this->error('No existe una solicitud de reembolso pendiente.');
            $ahora=now();
            DB::table('reembolsos')->where('id',$r->id)->update(['estado'=>'reembolsado','autorizado_por'=>$request->user()->id,'referencia_reembolso'=>'REF-DEMO-'.Str::upper(Str::random(20)),'fecha_autorizacion'=>$ahora,'fecha_reembolso'=>$ahora,'updated_at'=>$ahora]);
            DB::table('pagos')->where('id',$pago->id)->update(['estado'=>'reembolsado','updated_at'=>$ahora]);
            $this->notificar($orden,'Reembolso autorizado en entorno de pruebas; sin movimiento bancario.');
        },3);
        return back()->with('success','Reembolso confirmado en entorno de pruebas.');
    }
    private function notificar($orden,$mensaje): void
    {
        DB::table('notificaciones')->insert(['user_id'=>$orden->user_id,'tipo'=>'pedido','titulo'=>'Actualización del pedido','mensaje'=>$mensaje,'tipo_referencia'=>'pedido','referencia_id'=>$orden->id,'url_destino'=>route('pedidos.ver',$orden->id,false),'created_at'=>now(),'updated_at'=>now()]);
    }
}
