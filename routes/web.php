<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

/*
Página principal de MIMISHI
*/
Route::get('/', [\App\Http\Controllers\CatalogoController::class, 'home'])->name('home');
Route::get('/productos', [\App\Http\Controllers\CatalogoController::class, 'index'])->name('productos.index');
Route::get('/productos/{producto}', [\App\Http\Controllers\CatalogoController::class, 'show'])->whereNumber('producto')->name('productos.show');

Route::view('/nosotros', 'nosotros')->name('nosotros');
Route::view('/contacto', 'contacto')->name('contacto');
Route::view('/informacion', 'informacion')->name('informacion');
Route::get('/blog', [\App\Http\Controllers\BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{articulo}', [\App\Http\Controllers\BlogController::class, 'show'])->whereNumber('articulo')->name('blog.show');

/*Autenticación de usuarios*/


Route::middleware('guest')->group(function () {

    Route::get('/login', function () {
        return redirect()->route('home', ['auth' => 'login']);
    })->name('login.form');

    Route::get('/registro', function () {
        return redirect()->route('home', ['auth' => 'registro']);
    })->name('registro.form');

    Route::post('/registro', [AuthController::class, 'register'])
        ->middleware('throttle:8,1')->name('registro');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:8,1')->name('login');

});

/*
|--------------------------------------------------------------------------
| Cierre de sesión
|--------------------------------------------------------------------------
*/

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Prueba del sistema de permisos
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'permission:usuarios.administrar'])
    ->get('/prueba-permisos', function () {

        return response()->json([
            'success' => true,
            'message' => 'Acceso autorizado a MIMISHI',
        ]);

    });


Route::middleware(['auth', 'role:Administrador', 'permission:productos.gestionar'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::patch('/clientes/{cliente}/estado', [\App\Http\Controllers\Admin\ClienteController::class,'estado'])->whereNumber('cliente')->name('clientes.estado');
        Route::get('/inventario/movimientos', [\App\Http\Controllers\Admin\InventarioController::class,'index'])->name('inventario.index');
        Route::get('/clientes', [\App\Http\Controllers\Admin\ClienteController::class, 'index'])->name('clientes.index');
        Route::get('/pedidos', [\App\Http\Controllers\Admin\PedidoController::class, 'index'])->name('pedidos.index');
        Route::get('/pedidos/{pedido}', [\App\Http\Controllers\Admin\PedidoController::class, 'show'])->name('pedidos.show');
        Route::get('/delivery', [\App\Http\Controllers\Admin\DeliveryController::class, 'index'])->name('delivery.index');
        Route::get('/delivery/horarios', [\App\Http\Controllers\Admin\DeliveryController::class, 'horarios'])->name('delivery.horarios');
        Route::post('/delivery/horarios', [\App\Http\Controllers\Admin\DeliveryController::class, 'crearHorario'])->name('delivery.horarios.store');
        Route::patch('/delivery/horarios/{horario}', [\App\Http\Controllers\Admin\DeliveryController::class, 'actualizarHorario'])->whereNumber('horario')->name('delivery.horarios.update');
        Route::post('/pedidos/{pedido}/delivery', [\App\Http\Controllers\Admin\DeliveryController::class, 'actualizar'])->whereNumber('pedido')->name('delivery.actualizar');
        Route::resource('filtros', \App\Http\Controllers\Admin\FiltroController::class)->parameters(['filtros'=>'filtro'])->except(['show','destroy']);
        Route::resource('promociones', \App\Http\Controllers\Admin\PromocionController::class)->parameters(['promociones'=>'promocion'])->except(['show']);
        Route::get('/reclamos', [\App\Http\Controllers\Admin\ReclamoController::class,'index'])->name('reclamos.index');
        Route::patch('/reclamos/{reclamo}', [\App\Http\Controllers\Admin\ReclamoController::class,'update'])->whereNumber('reclamo')->name('reclamos.update');
        Route::post('/pedidos/{pedido}/reembolso', [\App\Http\Controllers\CancelacionController::class,'reembolsar'])->whereNumber('pedido')->name('pedidos.reembolso');
        Route::get('/reportes', [\App\Http\Controllers\Admin\ReporteController::class, 'index'])->name('reportes.index');

        Route::resource(
            'categorias',
            \App\Http\Controllers\Admin\CategoriaController::class
        )->except(['show', 'destroy']);

        Route::resource(
            'productos',
            \App\Http\Controllers\Admin\ProductoController::class
        )->except(['show', 'destroy']);

    });


Route::middleware(['auth', 'role:Cliente'])->group(function () {

    Route::get('/perfil', [\App\Http\Controllers\PerfilController::class,'edit'])->name('perfil.edit');
    Route::patch('/perfil', [\App\Http\Controllers\PerfilController::class,'update'])->name('perfil.update');
    Route::patch('/perfil/direccion', [\App\Http\Controllers\PerfilController::class,'direccion'])->name('perfil.direccion');
    Route::patch('/perfil/contrasena', [\App\Http\Controllers\PerfilController::class,'contrasena'])->name('perfil.contrasena');
    Route::get('/reclamos', [\App\Http\Controllers\ReclamoController::class,'index'])->name('reclamos.index');
    Route::post('/reclamos', [\App\Http\Controllers\ReclamoController::class,'store'])->middleware('throttle:6,1')->name('reclamos.store');
    Route::post('/mis-pedidos/{pedido}/cancelar', [\App\Http\Controllers\CancelacionController::class,'cancelar'])->whereNumber('pedido')->name('pedidos.cancelar');
    Route::post('/carrito/agregar',
        [\App\Http\Controllers\CompraController::class, 'agregar']
    )->name('carrito.agregar');

    Route::get('/carrito',
        [\App\Http\Controllers\CompraController::class, 'carrito']
    )->name('carrito.index');

    Route::post('/carrito/quitar/{detalle}',
        [\App\Http\Controllers\CompraController::class, 'quitar']
    )->name('carrito.quitar');

    Route::patch('/carrito/{detalle}', [\App\Http\Controllers\CompraController::class, 'actualizar'])->whereNumber('detalle')->name('carrito.actualizar');

    Route::get('/mis-pedidos', [\App\Http\Controllers\PedidoController::class, 'index'])->name('pedidos.index');

    Route::get('/checkout',
        [\App\Http\Controllers\CompraController::class, 'checkout']
    )->name('compra.checkout');

    Route::post('/checkout',
        [\App\Http\Controllers\CompraController::class, 'confirmar']
    )->name('compra.confirmar');

    Route::get('/mis-pedidos/{pedido}/seguimiento', [\App\Http\Controllers\PedidoController::class, 'seguimiento'])->whereNumber('pedido')->name('pedidos.seguimiento');
    Route::get('/notificaciones', [\App\Http\Controllers\PedidoController::class, 'notificaciones'])->name('notificaciones.index');
    Route::post('/notificaciones/leer', [\App\Http\Controllers\PedidoController::class, 'leerNotificaciones'])->name('notificaciones.leer');
    Route::get('/mis-pedidos/{pedido}/pago', [\App\Http\Controllers\PagoController::class, 'show'])->whereNumber('pedido')->name('compra.pago');
    Route::post('/mis-pedidos/{pedido}/pago', [\App\Http\Controllers\PagoController::class, 'store'])->whereNumber('pedido')->middleware('throttle:12,1')->name('compra.pagar');
    Route::get('/mis-pedidos/{pedido}/confirmacion', [\App\Http\Controllers\PagoController::class, 'confirmacion'])->whereNumber('pedido')->name('compra.confirmacion');
    Route::get('/mis-pedidos/{pedido}/comprobante', [\App\Http\Controllers\PagoController::class, 'comprobante'])->whereNumber('pedido')->name('compra.comprobante');

    Route::get('/mis-pedidos/{pedido}',
        [\App\Http\Controllers\CompraController::class, 'verPedido']
    )->name('pedidos.ver');

});
