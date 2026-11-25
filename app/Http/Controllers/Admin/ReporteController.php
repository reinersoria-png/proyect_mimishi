<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class ReporteController extends Controller {
 public function index(Request $request){
 $f=$request->validate(['desde'=>'nullable|date_format:Y-m-d','hasta'=>['nullable','date_format:Y-m-d', ...($request->filled('desde') ? ['after_or_equal:desde'] : [])]]);$desde=$f['desde']??null;$hasta=$f['hasta']??null;
 $base=DB::table('pedidos')->whereNotNull('fecha_pago')->whereNull('fecha_cancelacion')->when($desde,fn($q)=>$q->whereDate('fecha_pago','>=',$desde))->when($hasta,fn($q)=>$q->whereDate('fecha_pago','<=',$hasta));
 $total=(clone $base)->sum('total');$cantidad=(clone $base)->count();$meses=(clone $base)->selectRaw("DATE_FORMAT(fecha_pago, '%Y-%m') as mes, COUNT(*) as pedidos, SUM(total) as total")->groupByRaw("DATE_FORMAT(fecha_pago, '%Y-%m')")->orderBy('mes','desc')->get();
 $productos=DB::table('pedido_detalles as d')->joinSub((clone $base)->select('id'),'p','p.id','=','d.pedido_id')->select('d.producto_id','d.nombre_producto')->selectRaw('SUM(d.cantidad) as unidades, SUM(d.subtotal) as total')->groupBy('d.producto_id','d.nombre_producto')->orderByDesc('unidades')->get();
 return view('admin.reportes',compact('total','cantidad','meses','productos','desde','hasta'));
 }
}
