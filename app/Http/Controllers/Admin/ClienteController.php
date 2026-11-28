<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
class ClienteController extends Controller {
    private function clientes() {
        return User::whereHas('roles',fn($q)=>$q->where('nombre','Cliente')->where('estado',true));
    }
    public function index(Request $request) {
        $f=$request->validate(['buscar'=>'nullable|string|max:100','estado'=>'nullable|in:0,1']);
        $buscar=$f['buscar']??'';
        $clientes=$this->clientes()->withCount('pedidos')->when($buscar,fn($q)=>$q->where(fn($q)=>$q->where('name','like','%'.$buscar.'%')->orWhere('email','like','%'.$buscar.'%')->orWhere('telefono','like','%'.$buscar.'%')))->when(isset($f['estado']),fn($q)=>$q->where('estado',$f['estado']))->orderBy('name')->paginate(15)->withQueryString();
        return view('admin.clientes',compact('clientes','buscar'));
    }
    public function estado(Request $request,int $cliente) {
        $d=$request->validate(['estado'=>'required|boolean']);
        DB::transaction(function() use($request,$cliente,$d) {
            $u=$this->clientes()->whereKey($cliente)->lockForUpdate()->firstOrFail();
            abort_if($u->id===$request->user()->id || $u->hasRole('Administrador'),403);
            $u->update(['estado'=>$d['estado']]);
            if (!$d['estado']) {
                $u->setRememberToken(null); $u->save();
                if (config('session.driver')==='database') DB::table(config('session.table','sessions'))->where('user_id',$u->id)->delete();
            }
        },3);
        return back()->with('success','Estado del cliente actualizado. Sus pedidos se conservan.');
    }
}
