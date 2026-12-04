<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use RuntimeException;

class EscenariosSustentacionSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment('local', 'testing')) return;
        $this->call([UsuarioSeeder::class, DeliverySeeder::class]);
        DB::transaction(function () {
            $cliente = DB::table('users')->where('email','cliente@mimishi.pe')->firstOrFail();
            $admin = DB::table('users')->where('email','admin@mimishi.pe')->firstOrFail();
            $zona = DB::table('zonas_entrega')->where('nombre','Lima Metropolitana')->where('activo',true)->firstOrFail();
            $transporte = DB::table('transportistas')->where('tipo','propio')->where('nombre','Delivery MIMISHI')->where('activo',true)->firstOrFail();
            $casos = [
                ['DEMO-ENTREGA-01', 'listo_despacho', 3, '09:00:00', '12:00:00'],
                ['DEMO-ENTREGA-02', 'en_camino', 0, '09:00:00', '12:00:00'],
                ['DEMO-ENTREGA-03', 'en_camino', 0, '14:00:00', '17:00:00'],
                ['DEMO-ENTREGA-04', 'entregado', -1, '09:00:00', '12:00:00'],
            ];
            $ahora = now();
            $pagoFecha = $ahora->copy()->subDays(3);
            foreach ($casos as [$numero,$estado,$dias,$inicio,$fin]) {
                if (DB::table('pedidos')->where('numero_pedido',$numero)->exists()) continue;
                $producto = DB::table('productos as p')->join('inventarios as i','i.producto_id','=','p.id')->join('categorias as c','c.id','=','p.categoria_id')->where('p.estado',true)->where('c.estado',true)->where('i.stock_actual','>',0)->select('p.*','i.id as inventario_id')->orderByDesc('i.stock_actual')->first();
                if (!$producto) throw new RuntimeException('Se necesita al menos un producto activo con stock.');
                $inventario = DB::table('inventarios')->where('id',$producto->inventario_id)->lockForUpdate()->firstOrFail();
                if ($inventario->stock_actual < 1) throw new RuntimeException('Stock insuficiente para el escenario.');
                $fecha = now('America/Lima')->addDays($dias)->toDateString();
                $horario = DB::table('horarios_entrega')->where('zona_entrega_id',$zona->id)->where('fecha',$fecha)->where('hora_inicio',$inicio)->lockForUpdate()->first();
                if (!$horario) {
                    $id = DB::table('horarios_entrega')->insertGetId(['zona_entrega_id'=>$zona->id,'fecha'=>$fecha,'hora_inicio'=>$inicio,'hora_fin'=>$fin,'capacidad_maxima'=>10,'activo'=>true,'created_at'=>$ahora,'updated_at'=>$ahora]);
                    $horario = DB::table('horarios_entrega')->where('id',$id)->firstOrFail();
                }
                $ocupados = DB::table('reservas_entrega')->where('horario_entrega_id',$horario->id)->whereIn('estado',['reservada','completada'])->count();
                if (!$horario->activo || $ocupados >= $horario->capacidad_maxima) throw new RuntimeException('Horario sin cupo para '.$numero.'.');
                $fechaProgramada = Carbon::parse($fecha.' '.$inicio,'America/Lima')->setTimezone(config('app.timezone'));
                $despacho = $estado === 'listo_despacho' ? null : ($fechaProgramada->lessThan($ahora) ? $fechaProgramada : $ahora);
                $entrega = $estado === 'entregado' ? $despacho->copy()->addHour() : null;
                $precio = (float)$producto->precio;
                $total = round($precio + (float)$zona->costo_envio,2);
                $pedido = DB::table('pedidos')->insertGetId(['numero_pedido'=>$numero,'user_id'=>$cliente->id,'subtotal'=>$precio,'descuento'=>0,'costo_envio'=>$zona->costo_envio,'total'=>$total,'estado'=>$estado,'destinatario'=>'Cliente de demostración','telefono_entrega'=>'999333444','departamento_entrega'=>'Lima','provincia_entrega'=>'Lima','distrito_entrega'=>'Santa Anita','direccion_entrega'=>'Dirección ficticia de demostración','fecha_pago'=>$pagoFecha,'created_at'=>$pagoFecha,'updated_at'=>$ahora]);
                DB::table('pedido_detalles')->insert(['pedido_id'=>$pedido,'producto_id'=>$producto->id,'sku'=>$producto->sku,'nombre_producto'=>$producto->nombre,'cantidad'=>1,'precio_unitario'=>$precio,'descuento_unitario'=>0,'subtotal'=>$precio,'created_at'=>$pagoFecha,'updated_at'=>$ahora]);
                DB::table('inventarios')->where('id',$inventario->id)->update(['stock_actual'=>$inventario->stock_actual-1,'ultima_actualizacion'=>$ahora,'updated_at'=>$ahora]);
                DB::table('movimientos_inventario')->insert(['inventario_id'=>$inventario->id,'user_id'=>$cliente->id,'tipo_movimiento'=>'salida','cantidad'=>1,'stock_anterior'=>$inventario->stock_actual,'stock_posterior'=>$inventario->stock_actual-1,'tipo_referencia'=>'pedido','referencia_id'=>$pedido,'motivo'=>'Compra de demostración','created_at'=>$ahora,'updated_at'=>$ahora]);
                DB::table('pagos')->insert(['pedido_id'=>$pedido,'metodo_pago'=>'yape','pasarela'=>'demostracion','referencia_transaccion'=>$numero,'monto'=>$total,'moneda'=>'PEN','estado'=>'aprobado','mensaje_respuesta'=>'Pago de prueba, sin cargo real.','fecha_pago'=>$pagoFecha,'created_at'=>$pagoFecha,'updated_at'=>$ahora]);
                $envio = DB::table('envios')->insertGetId(['numero_envio'=>'ENV-'.$numero,'pedido_id'=>$pedido,'zona_entrega_id'=>$zona->id,'transportista_id'=>$transporte->id,'tipo_envio'=>'propio','estado'=>$estado,'codigo_seguimiento'=>'SEG-'.$numero,'costo_envio'=>$zona->costo_envio,'fecha_programada'=>$fechaProgramada,'fecha_despacho'=>$despacho,'fecha_entrega'=>$entrega,'created_at'=>$pagoFecha,'updated_at'=>$ahora]);
                DB::table('reservas_entrega')->insert(['envio_id'=>$envio,'horario_entrega_id'=>$horario->id,'programado_por'=>$cliente->id,'estado'=>$estado==='entregado'?'completada':'reservada','fecha_reserva'=>$pagoFecha,'created_at'=>$pagoFecha,'updated_at'=>$ahora]);
                DB::table('asignaciones_delivery')->insert(['envio_id'=>$envio,'transportista_id'=>$transporte->id,'asignado_por'=>$admin->id,'fecha_asignacion'=>$pagoFecha,'estado'=>$estado==='entregado'?'finalizado':'asignado','fecha_finalizacion'=>$entrega,'created_at'=>$pagoFecha,'updated_at'=>$ahora]);
                $base = round($total/1.18,2);
                DB::table('comprobantes')->insert(['pedido_id'=>$pedido,'tipo_comprobante'=>'boleta','serie'=>'DB01','correlativo'=>$pedido,'tipo_documento'=>'DNI','numero_documento'=>'00000000','nombre_razon_social'=>'Cliente de demostración','subtotal'=>$base,'igv'=>round($total-$base,2),'total'=>$total,'moneda'=>'PEN','estado'=>'demostracion','fecha_emision'=>$pagoFecha,'created_at'=>$pagoFecha,'updated_at'=>$ahora]);
                $pasos = [['pagado','pendiente','Pago confirmado.',$pagoFecha],['en_preparacion','en_preparacion','Estamos preparando tus productos.',$pagoFecha],['listo_despacho','listo_despacho','Tu pedido está listo para salir.',$pagoFecha]];
                if ($despacho) $pasos[] = ['en_camino','en_camino','Tu pedido salió a reparto.',$despacho];
                if ($entrega) $pasos[] = ['entregado','entregado','Tu pedido fue entregado.',$entrega];
                $anterior = 'pendiente_pago';
                foreach ($pasos as [$estadoPedido,$estadoEnvio,$texto,$momento]) {
                    DB::table('pedido_estados')->insert(['pedido_id'=>$pedido,'estado_anterior'=>$anterior,'estado_nuevo'=>$estadoPedido,'cambiado_por'=>$admin->id,'observacion'=>$texto,'created_at'=>$momento,'updated_at'=>$momento]);
                    DB::table('seguimiento_envios')->insert(['envio_id'=>$envio,'registrado_por'=>$admin->id,'estado'=>$estadoEnvio,'descripcion'=>$texto,'fecha_evento'=>$momento,'visible_cliente'=>true,'created_at'=>$momento,'updated_at'=>$momento]);
                    $anterior = $estadoPedido;
                }
                DB::table('notificaciones')->insert(['user_id'=>$cliente->id,'tipo'=>'delivery','titulo'=>'Actualización de tu pedido','mensaje'=>$numero.': '.$texto,'tipo_referencia'=>'pedido','referencia_id'=>$pedido,'url_destino'=>route('pedidos.seguimiento',$pedido,false),'created_at'=>$ahora,'updated_at'=>$ahora]);
            }
        },3);
        $this->command?->info('Escenarios DEMO-ENTREGA-01 a DEMO-ENTREGA-04 disponibles. Los existentes no se duplican.');
    }
}
