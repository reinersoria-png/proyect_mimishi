<?php
namespace Database\Seeders;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Inventario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class ProductoSeeder extends Seeder {
 public function run():void {
 if(!app()->environment('local','testing'))return;
 $datos=[
 ['MIM-A01','Arenas sanitarias','Arena aglomerante MIMISHI 5 kg','MIMISHI','5 kg',24.90,50],
 ['MIM-A02','Arenas sanitarias','Arena aglomerante MIMISHI 10 kg','MIMISHI','10 kg',44.90,35],
 ['MIM-F01','Alimentos','Alimento seco para gato adulto','Felino','1.5 kg',36.90,30],
 ['MIM-F02','Alimentos','Snack de pollo para gatos','Felino','60 g',8.90,60],
 ['MIM-J01','Juguetes','Caña con plumas',null,'Unidad',12.90,25],
 ['MIM-J02','Juguetes','Pelotas interactivas',null,'Pack x 3',9.90,20],
 ['MIM-X01','Accesorios','Bebedero para gato',null,'Unidad',32.90,15],
 ['MIM-X02','Accesorios','Comedero de acero',null,'Unidad',19.90,4],
 ['MIM-H01','Higiene','Pala para arena',null,'Unidad',7.90,30],
 ['MIM-C01','Camas','Cama cueva suave',null,'Unidad',59.90,12],
 ['MIM-J03','Juguetes','Rascador de cartón',null,'Unidad',29.90,18],
 ['MIM-H02','Higiene','Cepillo para gatos',null,'Unidad',16.90,0],
 ];
 DB::transaction(function() use($datos){foreach($datos as [$sku,$categoria,$nombre,$marca,$presentacion,$precio,$stock]){$cat=Categoria::where('nombre',$categoria)->firstOrFail();$p=Producto::firstOrCreate(['sku'=>$sku],['categoria_id'=>$cat->id,'subcategoria'=>\App\Support\ClasificacionProducto::sugerir($categoria,$nombre),'filtros'=>match($sku){'MIM-A01'=>['Peso'=>['4 kg - 5 kg']],'MIM-A02'=>['Peso'=>['8 kg - 10 kg']],'MIM-F01'=>['Por edad'=>['Adultos']],'MIM-F02'=>['Sabor'=>['Pollo']],default=>[]},'nombre'=>$nombre,'descripcion'=>'Producto de demostración para el catálogo MIMISHI.','marca'=>$marca,'presentacion'=>$presentacion,'precio'=>$precio,'estado'=>true]);if($p->wasRecentlyCreated){$i=Inventario::create(['producto_id'=>$p->id,'stock_actual'=>$stock,'stock_minimo'=>5,'ultima_actualizacion'=>now()]);if($stock>0)DB::table('movimientos_inventario')->insert(['inventario_id'=>$i->id,'tipo_movimiento'=>'entrada','cantidad'=>$stock,'stock_anterior'=>0,'stock_posterior'=>$stock,'motivo'=>'Stock inicial de prueba','created_at'=>now(),'updated_at'=>now()]);}}});
 }
}
