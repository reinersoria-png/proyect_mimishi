<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PerfilController extends Controller
{
    public function edit(Request $request)
    {
        $usuario=$request->user();
        $direccion=DB::table('direcciones')->where('user_id',$usuario->id)->first();
        return view('perfil.editar',compact('usuario','direccion'));
    }
    public function update(Request $request)
    {
        $usuario=$request->user();
        $datos=$request->validate(['name'=>'required|string|max:150','email'=>['required','email','max:150',Rule::unique('users','email')->ignore($usuario->id)],'telefono'=>['required','string','regex:/^9[0-9]{8}$/']], ['telefono.regex'=>'Ingresa un celular de 9 dígitos que empiece por 9.']);
        if ($usuario->email !== $datos['email']) $usuario->email_verified_at=null;
        $usuario->fill($datos)->save();
        return back()->with('success','Perfil actualizado.');
    }
    public function direccion(Request $request)
    {
        $datos=$request->validate(['departamento'=>'required|string|max:100','provincia'=>'required|string|max:100','distrito'=>'required|string|max:100','direccion'=>'required|string|max:255','referencia'=>'nullable|string|max:255']);
        $request->user()->direccion()->updateOrCreate([], $datos);
        return back()->with('success','Dirección guardada para futuras compras.');
    }
    public function contrasena(Request $request)
    {
        $datos=$request->validate(['current_password'=>'required|current_password','password'=>'required|string|min:8|max:72|confirmed']);
        $request->user()->update(['password'=>$datos['password']]);
        $request->session()->regenerate();
        return redirect()->route('perfil.edit')->with('success','Contraseña actualizada.');
    }
}
