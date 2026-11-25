<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
class ClienteController extends Controller {
 public function index(Request $request){$buscar=$request->validate(['buscar'=>'nullable|string|max:100'])['buscar']??'';$clientes=User::whereHas('roles',fn($q)=>$q->where('nombre','Cliente')->where('estado',true))->withCount('pedidos')->when($buscar,fn($q)=>$q->where(fn($q)=>$q->where('name','like','%'.$buscar.'%')->orWhere('email','like','%'.$buscar.'%')))->orderBy('name')->paginate(15)->withQueryString();return view('admin.clientes',compact('clientes','buscar'));}
}
