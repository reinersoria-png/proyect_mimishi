<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class DeliveryController extends Controller
{
    public function index(Request $request)
    {
        $estado = $request->validate(['estado'=>'nullable|in:pendiente,en_preparacion,listo_despacho,en_camino,cliente_ausente,reprogramado,entregado,cancelado'])['estado'] ?? null;
        $envios = DB::table('envios as e')->join('pedidos as p','p.id','=','e.pedido_id')
            ->leftJoin('transportistas as t','t.id','=','e.transportista_id')
            ->join('zonas_entrega as z','z.id','=','e.zona_entrega_id')
            ->select('e.*','p.numero_pedido','p.destinatario','t.nombre as transportista','z.nombre as zona')
            ->when($estado,fn($q)=>$q->where('e.estado',$estado))->orderByDesc('e.id')->paginate(15)->withQueryString();
        return view('admin.delivery.index', compact('envios','estado'));
    }

    private function error(string $mensaje): never
    {
        throw ValidationException::withMessages(['delivery'=>$mensaje]);
    }

    public function actualizar(Request $request, int $pedido)
    {
        $datos = $request->validate([
            'accion'=>'required|in:asignar,avanzar,ausente,reprogramar',
            'transportista_id'=>'nullable|integer', 'estado_esperado'=>'required|string|max:30',
            'observacion'=>'nullable|string|max:500','ubicacion'=>'nullable|string|max:200',
        ]);
        $mensaje = DB::transaction(function () use ($request,$pedido,$datos) {
            $orden = DB::table('pedidos')->where('id',$pedido)->lockForUpdate()->firstOrFail();
            $envio = DB::table('envios')->where('pedido_id',$pedido)->lockForUpdate()->firstOrFail();
            if (!$orden->fecha_pago || $orden->fecha_cancelacion || in_array($envio->estado,['entregado','cancelado'],true)) $this->error('Este pedido no admite cambios de entrega.');
            if ($envio->estado !== $datos['estado_esperado']) $this->error('El estado cambió. Recarga el pedido antes de continuar.');
            $ahora = now();
            $actor = $request->user()->id;
            $observacion = trim($datos['observacion'] ?? '');
            $ubicacion = trim($datos['ubicacion'] ?? '');
            $accion = $datos['accion'];
            if ($accion === 'asignar') {
                if (!in_array($envio->estado,['pendiente','en_preparacion','listo_despacho','reprogramado','cliente_ausente'],true)) $this->error('No se puede reasignar un envío que ya está en camino.');
                $transporte = DB::table('transportistas')->where('id',$datos['transportista_id'] ?? 0)->where('tipo',$envio->tipo_envio)->where('activo',true)->first();
                if (!$transporte) $this->error('Selecciona un transportista activo de la modalidad correspondiente.');
                if ((int)$envio->transportista_id === (int)$transporte->id) return 'El transportista ya está asignado.';
                DB::table('asignaciones_delivery')->where('envio_id',$envio->id)->where('estado','asignado')->update(['estado'=>'reemplazado','fecha_finalizacion'=>$ahora,'updated_at'=>$ahora]);
                DB::table('asignaciones_delivery')->insert(['envio_id'=>$envio->id,'transportista_id'=>$transporte->id,'asignado_por'=>$actor,'fecha_asignacion'=>$ahora,'estado'=>'asignado','observaciones'=>$observacion ?: null,'created_at'=>$ahora,'updated_at'=>$ahora]);
                DB::table('envios')->where('id',$envio->id)->update(['transportista_id'=>$transporte->id,'updated_at'=>$ahora]);
                $this->evento($orden,$envio,$actor,$envio->estado,'Transporte asignado: '.$transporte->nombre,$observacion,$ubicacion);
                return 'Transporte asignado correctamente.';
            }
            if ($accion === 'ausente' || $accion === 'reprogramar') {
                if (($accion === 'ausente' && $envio->estado !== 'en_camino') || ($accion === 'reprogramar' && $envio->estado !== 'cliente_ausente')) $this->error('La incidencia no corresponde al estado actual.');
                if ($accion === 'ausente') {
                    DB::table('incidencias_entrega')->insert(['envio_id'=>$envio->id,'reportado_por'=>$actor,'tipo_incidencia'=>'cliente_ausente','descripcion'=>$observacion ?: 'No se encontró al destinatario.','estado'=>'pendiente','fecha_incidencia'=>$ahora,'created_at'=>$ahora,'updated_at'=>$ahora]);
                    $this->cambiar($orden,$envio,$actor,'cliente_ausente','Cliente ausente. Se intentará programar otra entrega.',$observacion,$ubicacion);
                    $orden->estado='cliente_ausente'; $envio->estado='cliente_ausente';
                }
                return $this->reprogramar($orden,$envio,$actor);
            }
            $siguientes = ['pendiente'=>'en_preparacion','en_preparacion'=>'listo_despacho','listo_despacho'=>'en_camino','reprogramado'=>'en_camino','en_camino'=>'entregado'];
            $nuevo = $siguientes[$envio->estado] ?? null;
            if (!$nuevo) $this->error('No existe un siguiente estado para este envío.');
            if ($nuevo === 'en_camino' && !$envio->transportista_id) $this->error('Asigna el transporte antes de despachar.');
            if ($nuevo === 'en_camino' && !DB::table('reservas_entrega')->where('envio_id',$envio->id)->where('estado','reservada')->exists()) $this->error('El envío necesita un horario reservado.');
            if ($nuevo === 'en_camino' && $envio->tipo_envio === 'propio' && (!$envio->fecha_programada || Carbon::parse($envio->fecha_programada,config('app.timezone'))->setTimezone('America/Lima')->toDateString() > now('America/Lima')->toDateString())) $this->error('El reparto propio solo puede comenzar en la fecha programada o después.');
            $textos = ['en_preparacion'=>'Estamos preparando tus productos.','listo_despacho'=>'Tu pedido está listo para salir.','en_camino'=>'Tu pedido salió a reparto.','entregado'=>'Tu pedido fue entregado.'];
            $this->cambiar($orden,$envio,$actor,$nuevo,$textos[$nuevo],$observacion,$ubicacion);
            if ($nuevo === 'entregado') {
                DB::table('reservas_entrega')->where('envio_id',$envio->id)->where('estado','reservada')->update(['estado'=>'completada','updated_at'=>$ahora]);
                DB::table('asignaciones_delivery')->where('envio_id',$envio->id)->where('estado','asignado')->update(['estado'=>'finalizado','fecha_finalizacion'=>$ahora,'updated_at'=>$ahora]);
            }
            return 'Estado de entrega actualizado.';
        },3);
        return redirect()->route('admin.pedidos.show',$pedido)->with('success',$mensaje);
    }

    private function cambiar($orden,$envio,int $actor,string $estado,string $texto,string $nota='',string $ubicacion=''): void
    {
        $ahora = now();
        $cambios = ['estado'=>$estado,'updated_at'=>$ahora];
        if ($estado==='en_camino') $cambios['fecha_despacho']=$envio->fecha_despacho ?? $ahora;
        if ($estado==='entregado') $cambios['fecha_entrega']=$ahora;
        DB::table('envios')->where('id',$envio->id)->update($cambios);
        DB::table('pedidos')->where('id',$orden->id)->update(['estado'=>$estado,'updated_at'=>$ahora]);
        DB::table('pedido_estados')->insert(['pedido_id'=>$orden->id,'estado_anterior'=>$orden->estado,'estado_nuevo'=>$estado,'cambiado_por'=>$actor,'observacion'=>$texto.($nota ? ' '.$nota : ''),'created_at'=>$ahora,'updated_at'=>$ahora]);
        $this->evento($orden,$envio,$actor,$estado,$texto,$nota,$ubicacion);
    }

    private function evento($orden,$envio,int $actor,string $estado,string $texto,string $nota='',string $ubicacion=''): void
    {
        $ahora=now();
        $mensaje=$texto.($nota ? ' '.$nota : '');
        DB::table('seguimiento_envios')->insert(['envio_id'=>$envio->id,'registrado_por'=>$actor,'estado'=>$estado,'descripcion'=>$mensaje,'ubicacion'=>$ubicacion ?: null,'fecha_evento'=>$ahora,'visible_cliente'=>true,'created_at'=>$ahora,'updated_at'=>$ahora]);
        DB::table('notificaciones')->insert(['user_id'=>$orden->user_id,'tipo'=>'delivery','titulo'=>'Actualización de tu pedido','mensaje'=>$orden->numero_pedido.': '.$mensaje,'tipo_referencia'=>'pedido','referencia_id'=>$orden->id,'url_destino'=>route('pedidos.seguimiento',$orden->id,false),'created_at'=>$ahora,'updated_at'=>$ahora]);
    }

    private function reprogramar($orden,$envio,int $actor): string
    {
        $ahora=now();
        $anterior=DB::table('reservas_entrega')->where('envio_id',$envio->id)->orderByDesc('id')->lockForUpdate()->first();
        $limite=now('America/Lima');
        if ($anterior) {
            $h=DB::table('horarios_entrega')->where('id',$anterior->horario_entrega_id)->lockForUpdate()->first();
            if ($h) {
                $fin=Carbon::parse($h->fecha.' '.$h->hora_fin,'America/Lima');
                if ($fin->greaterThan($limite)) $limite=$fin;
            }
            if ($anterior->estado==='reservada') DB::table('reservas_entrega')->where('id',$anterior->id)->update(['estado'=>'cancelada','fecha_cancelacion'=>$ahora,'motivo_reprogramacion'=>'Cliente ausente','updated_at'=>$ahora]);
        }
        $candidatos=DB::table('horarios_entrega')->where('zona_entrega_id',$envio->zona_entrega_id)->where('activo',true)
            ->where(fn($q)=>$q->where('fecha','>',$limite->toDateString())->orWhere(fn($q)=>$q->where('fecha',$limite->toDateString())->where('hora_inicio','>=',$limite->format('H:i:s'))))
            ->orderBy('fecha')->orderBy('hora_inicio')->pluck('id');
        foreach ($candidatos as $id) {
            $h=DB::table('horarios_entrega')->where('id',$id)->where('activo',true)->lockForUpdate()->first();
            if (!$h) continue;
            if (Carbon::parse($h->fecha.' '.$h->hora_inicio,'America/Lima')->lessThan($limite)) continue;
            $ocupados=DB::table('reservas_entrega')->where('horario_entrega_id',$id)->whereIn('estado',['reservada','completada'])->lockForUpdate()->get(['id'])->count();
            if ($ocupados >= $h->capacidad_maxima) continue;
            DB::table('reservas_entrega')->insert(['envio_id'=>$envio->id,'horario_entrega_id'=>$id,'programado_por'=>$actor,'reserva_anterior_id'=>$anterior?->id,'estado'=>'reservada','motivo_reprogramacion'=>'Cliente ausente','fecha_reserva'=>$ahora,'created_at'=>$ahora,'updated_at'=>$ahora]);
            $programada=Carbon::parse($h->fecha.' '.$h->hora_inicio,'America/Lima')->setTimezone(config('app.timezone'))->format('Y-m-d H:i:s');
            DB::table('envios')->where('id',$envio->id)->update(['fecha_programada'=>$programada,'updated_at'=>$ahora]);
            DB::table('incidencias_entrega')->where('envio_id',$envio->id)->where('estado','pendiente')->where('tipo_incidencia','cliente_ausente')->update(['estado'=>'resuelta','resuelto_por'=>$actor,'accion_tomada'=>'Reprogramación automática','fecha_resolucion'=>$ahora,'updated_at'=>$ahora]);
            $texto='Nueva entrega: '.Carbon::parse($h->fecha)->format('d/m/Y').' de '.substr($h->hora_inicio,0,5).' a '.substr($h->hora_fin,0,5).'.';
            $this->cambiar($orden,$envio,$actor,'reprogramado',$texto);
            return 'Incidencia registrada y '.$texto;
        }
        DB::table('envios')->where('id',$envio->id)->update(['fecha_programada'=>null,'updated_at'=>$ahora]);
        return 'Cliente ausente registrado. No hay cupos futuros; agrega horarios y pulsa Reprogramar.';
    }

    public function horarios()
    {
        $zonas=DB::table('zonas_entrega')->where('activo',true)->orderBy('nombre')->get();
        $horarios=DB::table('horarios_entrega as h')->join('zonas_entrega as z','z.id','=','h.zona_entrega_id')->select('h.*','z.nombre as zona')
            ->selectSub(DB::table('reservas_entrega')->whereColumn('horario_entrega_id','h.id')->whereIn('estado',['reservada','completada'])->selectRaw('COUNT(*)'),'ocupados')
            ->where('h.fecha','>=',now('America/Lima')->toDateString())->orderBy('h.fecha')->orderBy('h.hora_inicio')->paginate(20);
        return view('admin.delivery.horarios',compact('zonas','horarios'));
    }

    public function crearHorario(Request $request)
    {
        $d=$request->validate(['zona_entrega_id'=>'required|integer|exists:zonas_entrega,id','fecha'=>'required|date_format:Y-m-d','fecha_fin'=>'nullable|date_format:Y-m-d|after_or_equal:fecha','hora_inicio'=>'required|date_format:H:i','hora_fin'=>'required|date_format:H:i|after:hora_inicio','capacidad_maxima'=>'required|integer|min:1|max:1000']);
        $inicio=Carbon::parse($d['fecha'],'America/Lima');
        $fin=Carbon::parse($d['fecha_fin']??$d['fecha'],'America/Lima');
        if ($inicio->toDateString()<now('America/Lima')->toDateString() || Carbon::parse($d['fecha'].' '.$d['hora_inicio'],'America/Lima')->isPast()) $this->error('El primer horario debe estar en el futuro.');
        if ($inicio->diffInDays($fin)>30) $this->error('Puedes crear hasta 31 días de horarios por operación.');
        [$creados,$omitidos]=DB::transaction(function() use($d,$inicio,$fin){
            $zona=DB::table('zonas_entrega')->where('id',$d['zona_entrega_id'])->where('activo',true)->lockForUpdate()->first();
            if (!$zona) $this->error('La zona no está activa.');
            $creados=0;$omitidos=0;
            for($dia=$inicio->copy();$dia->lte($fin);$dia->addDay()) {
                $fecha=$dia->toDateString();
                if (DB::table('horarios_entrega')->where('zona_entrega_id',$zona->id)->where('fecha',$fecha)->where('hora_inicio','<',$d['hora_fin'].':00')->where('hora_fin','>',$d['hora_inicio'].':00')->exists()) {$omitidos++;continue;}
                DB::table('horarios_entrega')->insert(['zona_entrega_id'=>$zona->id,'fecha'=>$fecha,'hora_inicio'=>$d['hora_inicio'],'hora_fin'=>$d['hora_fin'],'capacidad_maxima'=>$d['capacidad_maxima'],'activo'=>true,'created_at'=>now(),'updated_at'=>now()]);$creados++;
            }
            return [$creados,$omitidos];
        },3);
        return back()->with('success',"Horarios creados: $creados. Omitidos por cruce: $omitidos.");
    }

    public function actualizarHorario(Request $request,int $horario)
    {
        $d=$request->validate(['capacidad_maxima'=>'required|integer|min:1|max:1000','activo'=>'required|boolean']);
        DB::transaction(function() use($d,$horario){
            $h=DB::table('horarios_entrega')->where('id',$horario)->lockForUpdate()->firstOrFail();
            $ocupados=DB::table('reservas_entrega')->where('horario_entrega_id',$horario)->whereIn('estado',['reservada','completada'])->lockForUpdate()->get(['id'])->count();
            if ($d['capacidad_maxima'] < $ocupados) $this->error('La capacidad no puede ser menor a los cupos ocupados.');
            DB::table('horarios_entrega')->where('id',$horario)->update($d+['updated_at'=>now()]);
        },3);
        return back()->with('success','Horario actualizado. Las reservas existentes se conservan.');
    }
}
