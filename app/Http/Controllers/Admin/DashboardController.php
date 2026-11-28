<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class DashboardController extends Controller {
 public function index(){
 $productos=DB::table('productos')->where('estado',true)->count();$categorias=DB::table('categorias')->where('estado',true)->count();$pedidos=DB::table('pedidos')->count();
 $clientes=DB::table('users')->join('role_user','users.id','=','role_user.user_id')->join('roles','roles.id','=','role_user.role_id')->where('roles.nombre','Cliente')->where('roles.estado',true)->distinct()->count('users.id');
 $ventas=DB::table('pedidos')->whereNotNull('fecha_pago')->whereNull('fecha_cancelacion')->sum('total');
 $stockBajo=DB::table('productos as p')->leftJoin('inventarios as i','i.producto_id','=','p.id')->where('p.estado',true)->where(fn($q)=>$q->whereNull('i.id')->orWhereColumn('i.stock_actual','<=','i.stock_minimo'))->select('p.nombre','p.sku','i.stock_actual','i.stock_minimo')->orderBy('i.stock_actual')->limit(10)->get();
 $porPreparar=DB::table('pedidos')->whereIn('estado',['pagado','en_preparacion','listo_despacho'])->count();
 $enReparto=DB::table('envios')->whereIn('estado',['en_camino','cliente_ausente','reprogramado'])->count();
 $inicio=now('America/Lima')->startOfDay()->utc();$fin=$inicio->copy()->addDay();
 $entregasHoy=DB::table('envios')->where('fecha_programada','>=',$inicio)->where('fecha_programada','<',$fin)->whereNotIn('estado',['entregado','cancelado'])->count();
 $recientes=DB::table('pedidos')->latest()->limit(5)->get();return view('admin.dashboard',compact('productos','categorias','pedidos','clientes','ventas','stockBajo','recientes','porPreparar','enReparto','entregasHoy'));
 }
}
