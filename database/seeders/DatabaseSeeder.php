<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {
 public function run():void {$this->call([RoleSeeder::class,PermissionSeeder::class,RolePermissionSeeder::class,UsuarioSeeder::class,CategoriaSeeder::class,ProductoSeeder::class,ImagenProductoSeeder::class,DeliverySeeder::class]);}
}
