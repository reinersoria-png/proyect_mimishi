<?php

namespace Tests\Feature;

use App\Models\Filtro;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FiltroCatalogoTest extends TestCase
{
    use RefreshDatabase;

    public function test_filtro_se_registra_edita_y_aplica_en_catalogo(): void
    {
        $this->seed();
        $admin = User::where('email','admin@mimishi.pe')->firstOrFail();
        $cliente = User::where('email','cliente@mimishi.pe')->firstOrFail();
        $producto = Producto::where('sku','MIM-A01')->firstOrFail();
        $this->actingAs($cliente)->get(route('admin.filtros.index'))->assertForbidden();
        $this->actingAs($admin)->post(route('admin.filtros.store'), ['subcategoria'=>'arena aglomerante','grupo'=>'Aroma','valor'=>'Vainilla','activo'=>1])->assertRedirect(route('admin.filtros.index'));
        $filtro = Filtro::where('subcategoria','arena aglomerante')->where('grupo','Aroma')->where('valor','Vainilla')->firstOrFail();
        $producto->update(['filtros'=>['Aroma'=>['Vainilla']]]);
        $this->get(route('productos.index',['categoria'=>$producto->categoria_id,'subcategoria'=>'Arena aglomerante','arena_aglom_aromas'=>['Vainilla']]))->assertOk()->assertSee($producto->nombre);
        $this->put(route('admin.filtros.update',$filtro),['valor'=>'Vainilla suave','activo'=>1])->assertRedirect();
        $this->assertSame(['Vainilla suave'],$producto->fresh()->filtros['Aroma']);
        $this->put(route('admin.filtros.update',$filtro),['valor'=>'Vainilla suave','activo'=>0])->assertRedirect();
        $this->assertFalse($filtro->fresh()->activo);
        $this->get(route('productos.index',['categoria'=>$producto->categoria_id,'subcategoria'=>'Arena aglomerante','arena_aglom_aromas'=>['Vainilla suave']]))->assertRedirect();
    }
}
