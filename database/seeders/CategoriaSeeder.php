<?php
namespace Database\Seeders;
use App\Models\Categoria;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
class CategoriaSeeder extends Seeder {
 public function run():void {foreach(['Arenas sanitarias','Alimentos','Juguetes','Accesorios','Higiene','Camas'] as $nombre){Categoria::firstOrCreate(['nombre'=>$nombre],['slug'=>Str::slug($nombre),'descripcion'=>'Productos para gatos','estado'=>true]);}}
}
