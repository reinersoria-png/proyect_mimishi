<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class PagoController extends Controller
{
    private function pedido(Request $request, int $id, bool $bloquear = false)
    {
        $consulta = DB::table('pedidos')->where('id', $id)->where('user_id', $request->user()->id);
        return ($bloquear ? $consulta->lockForUpdate() : $consulta)->firstOrFail();
    }

    private function zona($pedido)
    {
        return DB::table('zonas_entrega')->where('activo', true)
            ->where('departamento', $pedido->departamento_entrega)
            ->where('provincia', $pedido->provincia_entrega)->whereNull('distrito')
            ->orderBy('id')->first();
    }

    private function horarios($zona)
    {
        $desde = now('America/Lima')->addDays(max(1, (int) $zona->tiempo_estimado_dias))->toDateString();
        return DB::table('horarios_entrega')->where('zona_entrega_id', $zona->id)
            ->where('activo', true)->where('fecha', '>=', $desde);
    }

    private function total($pedido, $zona): int
    {
        return (int) round($pedido->subtotal * 100) - (int) round($pedido->descuento * 100)
            + (int) round($zona->costo_envio * 100);
    }

    private function error(string $mensaje): never
    {
        throw ValidationException::withMessages(['pago' => $mensaje]);
    }

    public function show(Request $request, int $pedido)
    {
        $orden = $this->pedido($request, $pedido);
        if ($orden->estado !== 'pendiente_pago') return redirect()->route('pedidos.ver', $pedido);
        abort_unless(app()->environment('local', 'testing'), 403, 'El entorno de pagos aún no está habilitado.');
        $zona = $this->zona($orden);
        $horarios = collect();
        $total = null;
        if ($zona) {
            $total = $this->total($orden, $zona);
            $horarios = $this->horarios($zona)->select('horarios_entrega.*')->selectSub(
                DB::table('reservas_entrega')->whereColumn('horario_entrega_id', 'horarios_entrega.id')->whereIn('estado', ['reservada','completada'])->selectRaw('COUNT(*)'), 'ocupados'
            )->orderBy('fecha')->orderBy('hora_inicio')->get()->filter(fn ($h) => $h->ocupados < $h->capacidad_maxima);
        }
        return view('compra.pago', compact('orden', 'zona', 'horarios', 'total'));
    }

    public function store(Request $request, int $pedido)
    {
        abort_unless(app()->environment('local', 'testing'), 403, 'El pago simulado solo está disponible en pruebas.');
        $datos = $request->validate([
            'horario_id' => 'required|integer', 'total_centimos' => 'required|integer|min:0',
            'medio' => 'required|in:tarjeta,yape',
            'credencial' => 'required|string|in:card_ok,card_fail,yape_ok,yape_fail',
            'tipo_comprobante' => 'required|in:boleta,factura',
            'numero_documento' => ['required', 'regex:/^\d{8}$|^\d{11}$/'],
            'nombre_razon_social' => 'required|string|max:200',
            'direccion_fiscal' => 'nullable|string|max:255',
        ]);
        $credenciales = [
            'card_ok' => ['tarjeta', 'aprobado'],
            'card_fail' => ['tarjeta', 'rechazado'],
            'yape_ok' => ['yape', 'aprobado'],
            'yape_fail' => ['yape', 'rechazado'],
        ];
        [$medio, $estadoPago] = $credenciales[$datos['credencial']];
        if ($medio !== $datos['medio']) $this->error('El medio de pago no coincide con la credencial.');
        $factura = $datos['tipo_comprobante'] === 'factura';
        if (strlen($datos['numero_documento']) !== ($factura ? 11 : 8)) $this->error($factura ? 'Ingresa un RUC de 11 dígitos.' : 'Ingresa un DNI de 8 dígitos.');
        if ($factura && empty($datos['direccion_fiscal'])) $this->error('Ingresa la dirección fiscal.');
        $resultado = DB::transaction(function () use ($request, $pedido, $datos, $medio, $estadoPago) {
            $orden = $this->pedido($request, $pedido, true);
            if ($orden->estado !== 'pendiente_pago' || $orden->fecha_pago) return 'existente';
            $zona = $this->zona($orden);
            if (!$zona) $this->error('La zona de entrega no está disponible.');
            $total = $this->total($orden, $zona);
            if ($total !== (int) $datos['total_centimos']) $this->error('El total cambió. Revisa el nuevo importe.');
            if ($total <= 0 || $total > 9999999999) $this->error('El importe no es válido.');
            $horario = $this->horarios($zona)->where('id', $datos['horario_id'])->lockForUpdate()->first();
            if (!$horario) $this->error('Selecciona un horario vigente.');
            $ocupados = DB::table('reservas_entrega')->where('horario_entrega_id', $horario->id)->whereIn('estado', ['reservada','completada'])->lockForUpdate()->get(['id'])->count();
            if ($ocupados >= $horario->capacidad_maxima) $this->error('El horario se llenó. Elige otro.');
            $ahora = now();
            $referencia = 'DEMO-' . Str::upper(Str::random(24));
            $pago = [
                'pedido_id' => $pedido, 'metodo_pago' => $medio, 'pasarela' => 'simulador_local',
                'referencia_transaccion' => $referencia, 'monto' => $total / 100, 'moneda' => 'PEN',
                'estado' => $estadoPago, 'created_at' => $ahora, 'updated_at' => $ahora,
            ];
            if ($estadoPago === 'rechazado') {
                DB::table('pagos')->insert($pago + ['mensaje_respuesta' => 'Rechazo simulado, sin cargo.']);
                return 'rechazado';
            }
            $detalles = DB::table('pedido_detalles')->where('pedido_id', $pedido)->orderBy('producto_id')->get();
            if ($detalles->isEmpty()) $this->error('El pedido no contiene productos.');
            foreach ($detalles as $detalle) {
                $producto = DB::table('productos')->where('id', $detalle->producto_id)->lockForUpdate()->first();
                $inventario = DB::table('inventarios')->where('producto_id', $detalle->producto_id)->lockForUpdate()->first();
                if (!$producto || !$producto->estado || !DB::table('categorias')->where('id', $producto->categoria_id)->where('estado', true)->exists() || !$inventario || $inventario->stock_actual < $detalle->cantidad) {
                    $this->error('No hay stock disponible para ' . $detalle->nombre_producto . '. No se realizó el pago.');
                }
                $nuevo = $inventario->stock_actual - $detalle->cantidad;
                DB::table('inventarios')->where('id', $inventario->id)->update(['stock_actual'=>$nuevo,'ultima_actualizacion'=>$ahora,'updated_at'=>$ahora]);
                DB::table('movimientos_inventario')->insert([
                    'inventario_id'=>$inventario->id,'user_id'=>$request->user()->id,'tipo_movimiento'=>'salida',
                    'cantidad'=>$detalle->cantidad,'stock_anterior'=>$inventario->stock_actual,'stock_posterior'=>$nuevo,
                    'tipo_referencia'=>'pedido','referencia_id'=>$pedido,'motivo'=>'Compra pagada',
                    'created_at'=>$ahora,'updated_at'=>$ahora,
                ]);
            }
            DB::table('pagos')->insert($pago + ['mensaje_respuesta'=>'Aprobación simulada, sin cargo real.','fecha_pago'=>$ahora]);
            DB::table('pedidos')->where('id', $pedido)->update([
                'estado'=>'pagado','fecha_pago'=>$ahora,'costo_envio'=>$zona->costo_envio,'total'=>$total/100,'updated_at'=>$ahora,
            ]);
            DB::table('pedido_estados')->insert([
                'pedido_id'=>$pedido,'estado_anterior'=>'pendiente_pago','estado_nuevo'=>'pagado','cambiado_por'=>$request->user()->id,
                'observacion'=>'Pago confirmado.','created_at'=>$ahora,'updated_at'=>$ahora,
            ]);
            $codigo = 'SEG-' . Str::upper(Str::random(16));
            $fechaProgramada = Carbon::parse($horario->fecha.' '.$horario->hora_inicio, 'America/Lima')->setTimezone(config('app.timezone'))->format('Y-m-d H:i:s');
            $envio = DB::table('envios')->insertGetId([
                'numero_envio'=>'ENV-'.Str::upper(Str::random(16)),'pedido_id'=>$pedido,'zona_entrega_id'=>$zona->id,
                'tipo_envio'=>$zona->tipo_entrega,'estado'=>'pendiente','codigo_seguimiento'=>$codigo,'costo_envio'=>$zona->costo_envio,
                'fecha_programada'=>$fechaProgramada,'created_at'=>$ahora,'updated_at'=>$ahora,
            ]);
            DB::table('reservas_entrega')->insert([
                'envio_id'=>$envio,'horario_entrega_id'=>$horario->id,'programado_por'=>$request->user()->id,
                'estado'=>'reservada','fecha_reserva'=>$ahora,'created_at'=>$ahora,'updated_at'=>$ahora,
            ]);
            DB::table('seguimiento_envios')->insert([
                'envio_id'=>$envio,'registrado_por'=>$request->user()->id,'estado'=>'pendiente',
                'descripcion'=>'Pago confirmado. Entrega programada; pendiente de preparación.',
                'fecha_evento'=>$ahora,'visible_cliente'=>true,'created_at'=>$ahora,'updated_at'=>$ahora,
            ]);
            $factura = $datos['tipo_comprobante'] === 'factura';
            $base = (int) round($total / 1.18);
            DB::table('comprobantes')->insert([
                'pedido_id'=>$pedido,'tipo_comprobante'=>$datos['tipo_comprobante'],'serie'=>$factura?'DF01':'DB01','correlativo'=>$pedido,
                'tipo_documento'=>$factura?'RUC':'DNI','numero_documento'=>$datos['numero_documento'],
                'nombre_razon_social'=>$datos['nombre_razon_social'], 'direccion_fiscal'=>$factura?$datos['direccion_fiscal']:null,
                'subtotal'=>$base/100,'igv'=>($total-$base)/100,'total'=>$total/100,'moneda'=>'PEN',
                'estado'=>'demostracion','fecha_emision'=>$ahora,'created_at'=>$ahora,'updated_at'=>$ahora,
            ]);
            DB::table('notificaciones')->insert([
                'user_id'=>$request->user()->id,'tipo'=>'pago','titulo'=>'Pago confirmado','mensaje'=>'Tu pedido '.$orden->numero_pedido.' tiene una entrega programada.',
                'tipo_referencia'=>'pedido','referencia_id'=>$pedido,'url_destino'=>route('pedidos.ver',$pedido,false),'created_at'=>$ahora,'updated_at'=>$ahora,
            ]);
            return 'aprobado';
        }, 3);
        if ($resultado === 'rechazado') return redirect()->route('compra.pago', $pedido)->withInput($request->only('horario_id','tipo_comprobante','medio','numero_documento','nombre_razon_social','direccion_fiscal'))->withErrors(['pago'=>'El pago fue rechazado. No se descontó stock ni se reservó el horario. Verifica los datos o utiliza otro medio de pago.']);
        if ($resultado === 'existente') return redirect()->route('pedidos.ver', $pedido);
        return redirect()->route('compra.confirmacion', $pedido);
    }

    public function confirmacion(Request $request, int $pedido)
    {
        $orden = $this->pedido($request, $pedido);
        if (!$orden->fecha_pago || $orden->fecha_cancelacion) return redirect()->route('pedidos.ver', $pedido);
        $envio = DB::table('envios')->where('pedido_id',$pedido)->firstOrFail();
        $reserva = DB::table('reservas_entrega as r')->join('horarios_entrega as h','h.id','=','r.horario_entrega_id')->where('r.envio_id',$envio->id)->whereIn('r.estado',['reservada','completada'])->select('h.fecha','h.hora_inicio','h.hora_fin')->latest('r.id')->first();
        $pago = DB::table('pagos')->where('pedido_id',$pedido)->where('estado','aprobado')->latest('id')->first();
        return view('compra.confirmacion', compact('orden','envio','reserva','pago'));
    }

    public function comprobante(Request $request, int $pedido)
    {
        $orden = $this->pedido($request, $pedido);
        $comprobante = DB::table('comprobantes')->where('pedido_id',$pedido)->firstOrFail();
        $detalles = DB::table('pedido_detalles')->where('pedido_id',$pedido)->get();
        return view('cliente.comprobante', compact('orden','comprobante','detalles'));
    }
}
