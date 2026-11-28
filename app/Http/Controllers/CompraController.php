<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CompraController extends Controller
{
    private function articulos(int $userId)
    {
        $oferta=\App\Support\PrecioPromocional::consulta();
        return DB::table('carrito_detalles as cd')
            ->join('carritos as c', 'c.id', '=', 'cd.carrito_id')
            ->join('productos as p', 'p.id', '=', 'cd.producto_id')
            ->join('categorias as cat', 'cat.id', '=', 'p.categoria_id')
            ->leftJoin('inventarios as i', 'i.producto_id', '=', 'p.id')
            ->where('c.user_id', $userId)
            ->select(
                'cd.id as detalle_id',
                'p.id as producto_id',
                'p.nombre',
                'p.sku',
                'p.precio as precio_normal',
                'p.estado',
                'cat.estado as categoria_activa',
                'cd.cantidad',
                'i.stock_actual'
            )
            ->selectRaw(\App\Support\PrecioPromocional::expresion($oferta).' as precio', $oferta->getBindings())
            ->addSelect(['imagen' => DB::table('producto_imagenes as pi')->select('pi.ruta_imagen')->whereColumn('pi.producto_id', 'p.id')->orderByDesc('pi.es_principal')->orderBy('pi.orden')->orderBy('pi.id')->limit(1)])
            ->orderBy('p.id')
            ->get();
    }

    private function subtotal($articulos): int
    {
        return $articulos->sum(
            fn ($a) => (int) round(((float) $a->precio) * 100)
                * (int) $a->cantidad
        );
    }

    public function agregar(Request $request)
    {
        $datos = $request->validate([
            'producto_id' => ['required', 'integer', 'exists:productos,id'],
            'cantidad' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        DB::transaction(function () use ($request, $datos) {
            $producto = DB::table('productos')
                ->where('id', $datos['producto_id'])
                ->where('estado', 1)
                ->first();

            if (!$producto || !DB::table('categorias')
                ->where('id', $producto->categoria_id)
                ->where('estado', 1)->exists()) {
                throw ValidationException::withMessages([
                    'producto_id' => 'El producto no está disponible.',
                ]);
            }

            DB::table('carritos')->insertOrIgnore([
                'user_id' => $request->user()->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $carrito = DB::table('carritos')
                ->where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->first();

            $detalle = DB::table('carrito_detalles')
                ->where('carrito_id', $carrito->id)
                ->where('producto_id', $producto->id)
                ->first();

            $cantidad = ($detalle?->cantidad ?? 0) + $datos['cantidad'];

            if ($cantidad > 100) {
                throw ValidationException::withMessages([
                    'cantidad' => 'Máximo 100 unidades por producto.',
                ]);
            }

            $inventario = DB::table('inventarios')
                ->where('producto_id', $producto->id)
                ->first();

            if (!$inventario || $inventario->stock_actual < $cantidad) {
                throw ValidationException::withMessages([
                    'cantidad' => 'No hay existencias suficientes.',
                ]);
            }

            if ($detalle) {
                DB::table('carrito_detalles')
                    ->where('id', $detalle->id)
                    ->update([
                        'cantidad' => $cantidad,
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('carrito_detalles')->insert([
                    'carrito_id' => $carrito->id,
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return redirect()->route('carrito.index')
            ->with('success', 'Producto agregado al carrito.');
    }

    public function carrito(Request $request)
    {
        $articulos = $this->articulos($request->user()->id);
        $subtotal = $this->subtotal($articulos) / 100;

        return view('compra.carrito', compact('articulos', 'subtotal'));
    }

    public function actualizar(Request $request, int $detalle)
    {
        $datos = $request->validate(['cantidad' => 'required|integer|min:1|max:100']);
        DB::transaction(function () use ($request, $detalle, $datos) {
            $carrito = DB::table('carritos')->where('user_id', $request->user()->id)->lockForUpdate()->first();
            abort_unless($carrito, 404);
            $item = DB::table('carrito_detalles')->where('carrito_id', $carrito->id)->where('id', $detalle)->firstOrFail();
            $producto = DB::table('productos')->where('id', $item->producto_id)->firstOrFail();
            $stock = DB::table('inventarios')->where('producto_id', $producto->id)->value('stock_actual') ?? 0;
            if (!$producto->estado || !DB::table('categorias')->where('id', $producto->categoria_id)->where('estado', true)->exists() || $datos['cantidad'] > $stock) {
                throw ValidationException::withMessages(['cantidad' => 'El producto no está disponible en la cantidad solicitada.']);
            }
            DB::table('carrito_detalles')->where('id', $item->id)->update(['cantidad' => $datos['cantidad'], 'updated_at' => now()]);
        });
        return redirect()->route('carrito.index')->with('success', 'Cantidad actualizada.');
    }

    public function quitar(Request $request, int $detalle)
    {
        DB::transaction(function () use ($request, $detalle) {
            $carrito = DB::table('carritos')->where('user_id', $request->user()->id)->lockForUpdate()->first();
            abort_unless($carrito, 404);
            $eliminados = DB::table('carrito_detalles')->where('carrito_id', $carrito->id)->where('id', $detalle)->delete();
            abort_unless($eliminados, 404);
        });
        return redirect()->route('carrito.index')->with('success', 'Producto retirado del carrito.');
    }

    public function checkout(Request $request)
    {
        $articulos = $this->articulos($request->user()->id);

        if ($articulos->isEmpty()) {
            return redirect()->route('carrito.index');
        }

        $subtotal = $this->subtotal($articulos) / 100;

        if ($articulos->contains(fn ($a) => !$a->estado || !$a->categoria_activa || ($a->stock_actual ?? 0) < $a->cantidad)) {
            return redirect()->route('carrito.index')->withErrors(['carrito' => 'Revisa la disponibilidad de los productos antes de continuar.']);
        }

        $zonas = DB::table('zonas_entrega')->where('activo', true)->whereNull('distrito')->orderBy('nombre')->get();
        $direccion = DB::table('direcciones')->where('user_id', $request->user()->id)->first();
        return view('compra.checkout', compact('articulos', 'subtotal', 'zonas', 'direccion'));
    }

    public function confirmar(Request $request)
    {
        $datos = $request->validate([
            'destinatario' => ['required', 'string', 'max:150'],
            'telefono_entrega' => ['required', 'string', 'regex:/^9[0-9]{8}$/'],
            'zona_id' => ['required', 'integer', 'exists:zonas_entrega,id'],
            'distrito_entrega' => ['required', 'string', 'max:100'],
            'direccion_entrega' => ['required', 'string', 'max:255'],
            'referencia_entrega' => ['nullable', 'string', 'max:255'],
            'observaciones' => ['nullable', 'string', 'max:1000'],
        ], ['telefono_entrega.regex' => 'Ingresa un celular de 9 dígitos que empiece por 9.']);

        $pedidoId = DB::transaction(function () use ($request, $datos) {
            $carrito = DB::table('carritos')
                ->where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->first();

            if (!$carrito) {
                throw ValidationException::withMessages([
                    'carrito' => 'El carrito está vacío.',
                ]);
            }

            $articulos = $this->articulos($request->user()->id);

            if ($articulos->isEmpty()) {
                throw ValidationException::withMessages([
                    'carrito' => 'El carrito está vacío.',
                ]);
            }

            foreach ($articulos as $articulo) {
                if (!$articulo->estado || !$articulo->categoria_activa) {
                    throw ValidationException::withMessages([
                        'carrito' => 'Hay productos no disponibles.',
                    ]);
                }

                $inventario = DB::table('inventarios')
                    ->where('producto_id', $articulo->producto_id)
                    ->lockForUpdate()
                    ->first();

                if (!$inventario ||
                    $inventario->stock_actual < $articulo->cantidad) {
                    throw ValidationException::withMessages([
                        'carrito' => 'Stock insuficiente para ' . $articulo->nombre,
                    ]);
                }
            }

            $zona = DB::table('zonas_entrega')->where('id', $datos['zona_id'])->where('activo', true)->whereNull('distrito')->first();
            if (!$zona) {
                throw ValidationException::withMessages(['zona_id' => 'Selecciona una zona de entrega disponible.']);
            }
            $centimos = $this->subtotal($articulos);
            $subtotal = number_format($centimos / 100, 2, '.', '');

            $pedidoId = DB::table('pedidos')->insertGetId([
                'numero_pedido' => 'MIM-' . Str::upper(Str::random(16)),
                'user_id' => $request->user()->id,
                'subtotal' => $subtotal,
                'descuento' => 0,
                'costo_envio' => $zona->costo_envio,
                'total' => ($centimos + (int) round($zona->costo_envio * 100)) / 100,
                'estado' => 'pendiente_pago',
                'destinatario' => $datos['destinatario'],
                'telefono_entrega' => $datos['telefono_entrega'],
                'departamento_entrega' => $zona->departamento,
                'provincia_entrega' => $zona->provincia,
                'distrito_entrega' => $datos['distrito_entrega'],
                'direccion_entrega' => $datos['direccion_entrega'],
                'referencia_entrega' => $datos['referencia_entrega'] ?? null,
                'observaciones' => $datos['observaciones'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($articulos as $articulo) {
                $precio = (int) round(((float) $articulo->precio) * 100);

                DB::table('pedido_detalles')->insert([
                    'pedido_id' => $pedidoId,
                    'producto_id' => $articulo->producto_id,
                    'sku' => $articulo->sku,
                    'nombre_producto' => $articulo->nombre,
                    'cantidad' => $articulo->cantidad,
                    'precio_unitario' => number_format($precio / 100, 2, '.', ''),
                    'descuento_unitario' => 0,
                    'subtotal' => number_format(
                        ($precio * $articulo->cantidad) / 100,
                        2, '.', ''
                    ),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('pedido_estados')->insert([
                'pedido_id' => $pedidoId,
                'estado_anterior' => null,
                'estado_nuevo' => 'pendiente_pago',
                'cambiado_por' => $request->user()->id,
                'observacion' => 'Pedido registrado, pago pendiente.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('direcciones')->updateOrInsert(['user_id' => $request->user()->id], [
                'departamento' => $zona->departamento, 'provincia' => $zona->provincia,
                'distrito' => $datos['distrito_entrega'], 'direccion' => $datos['direccion_entrega'],
                'referencia' => $datos['referencia_entrega'] ?? null, 'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('carrito_detalles')->where('carrito_id', $carrito->id)->delete();

            return $pedidoId;
        });

        return redirect()->route('compra.pago', $pedidoId);
    }

    public function verPedido(Request $request, int $pedido)
    {
        $datosPedido = DB::table('pedidos')
            ->where('id', $pedido)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $detalles = DB::table('pedido_detalles')
            ->where('pedido_id', $pedido)
            ->get();

        $envio = DB::table('envios')->where('pedido_id', $pedido)->first();
        $reserva = $envio ? DB::table('reservas_entrega as r')->join('horarios_entrega as h', 'h.id', '=', 'r.horario_entrega_id')->where('r.envio_id', $envio->id)->whereIn('r.estado', ['reservada', 'completada'])->select('h.fecha','h.hora_inicio','h.hora_fin')->latest('r.id')->first() : null;
        $comprobante = DB::table('comprobantes')->where('pedido_id', $pedido)->first();
        $historial = DB::table('pedido_estados')->where('pedido_id', $pedido)->orderBy('id')->get();
        $reembolso=DB::table('reembolsos as r')->join('pagos as p','p.id','=','r.pago_id')->where('p.pedido_id',$pedido)->select('r.*')->latest('r.id')->first();
        return view('compra.pedido', compact('datosPedido', 'detalles', 'envio', 'reserva', 'comprobante', 'historial','reembolso'));
    }
}
