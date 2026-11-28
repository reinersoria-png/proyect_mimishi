<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
class ReporteController extends Controller {
 public function index(Request $request){
 $f=$request->validate(['desde'=>'nullable|date_format:Y-m-d','hasta'=>['nullable','date_format:Y-m-d', ...($request->filled('desde') ? ['after_or_equal:desde'] : [])],'exportar'=>'nullable|in:csv']);
 $desde=$f['desde']??null;$hasta=$f['hasta']??null;
 $base=DB::table('pedidos')->whereNotNull('fecha_pago')->whereNull('fecha_cancelacion')
 ->when($desde,fn($q)=>$q->where('fecha_pago','>=',Carbon::parse($desde,'America/Lima')->utc()))
 ->when($hasta,fn($q)=>$q->where('fecha_pago','<',Carbon::parse($hasta,'America/Lima')->addDay()->utc()));
 $total=(clone $base)->sum('total');$cantidad=(clone $base)->count();
 $mes="DATE_FORMAT(DATE_SUB(fecha_pago, INTERVAL 5 HOUR), '%Y-%m')";
 $meses=(clone $base)->selectRaw("$mes as mes, COUNT(*) as pedidos, SUM(total) as total")->groupByRaw($mes)->orderBy('mes','desc')->get();
 $productos=DB::table('pedido_detalles as d')->joinSub((clone $base)->select('id'),'p','p.id','=','d.pedido_id')->select('d.producto_id','d.nombre_producto')->selectRaw('SUM(d.cantidad) as unidades, SUM(d.subtotal) as total')->groupBy('d.producto_id','d.nombre_producto')->orderByDesc('unidades')->get();
 if (($f['exportar']??null)==='csv') {
     return response()->streamDownload(function() use($total,$cantidad,$meses,$productos,$desde,$hasta){
         $out=fopen('php://output','w');fwrite($out,"\xEF\xBB\xBF");
         $fila=fn(array $r)=>fputcsv($out,$r,';','"','');
         $fila(['Reporte MIMISHI - hora de Perú']);$fila(['Desde',$desde??'Sin límite','Hasta',$hasta??'Sin límite']);
         $fila(['Pedidos pagados',$cantidad,'Total bruto PEN',$total]);$fila([]);
         $fila(['Mes','Pedidos','Total PEN']);foreach($meses as $m) $fila([$m->mes,$m->pedidos,$m->total]);$fila([]);
         $fila(['Producto','Unidades','Subtotal PEN']);foreach($productos as $p) {
             $nombre=$p->nombre_producto;
             if (preg_match('/^[\s\x00-\x1f]*[=+@-]/u',$nombre)) $nombre="'".$nombre;
             $fila([$nombre,$p->unidades,$p->total]);
         }fclose($out);
     },'ventas-mimishi-'.now('America/Lima')->format('Y-m-d').'.csv',['Content-Type'=>'text/csv; charset=UTF-8']);
 }
 return view('admin.reportes',compact('total','cantidad','meses','productos','desde','hasta'));
 }
}
