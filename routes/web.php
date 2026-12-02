<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ValeController;
use App\Http\Controllers\DeudaController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\PresupuestoController;
use App\Http\Controllers\GarantiaController;
use App\Http\Controllers\AbonoController;
use App\Http\Controllers\CalculadoraPreciosController;
use App\Http\Controllers\MaterialKataController;
use App\Http\Controllers\GestorPasswordsController;
use App\Models\GestorPasswords;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


/* *
    ? - Crear widges con porcentajes y numero de vendas/pedidos/morosos/garantias/referencias
    ? - Menu rapido superior para accesos a los links

*/



Route::get('/', function () {
    // return Inertia::render('Welcome', [
    //     'canLogin' => Route::has('login'),
    //     'canRegister' => Route::has('register'),
    //     'laravelVersion' => Application::VERSION,
    //     'phpVersion' => PHP_VERSION,
    // ]);
    return redirect()->route('login');
});

// Route::get('/dashboard', function () {
//     // dd(auth()->user());
//     // if (auth()->check() && auth()->user()->tipo_perfil == 0) {
//     //     return redirect()->route('dashboard');
//     // }else{
//         // return Inertia::render('Dashboard');
//     // }
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



/* GRUPO RUTAS USUARIOS REGISTRADOS, USUARIO PERFIL user (USUARIOS REGISTRADOS) */
Route::middleware(['auth'])
->as('app.')
->group(function () {
    Route::get('/dashboard', fn () => Inertia::render('Dashboard'))->name('dashboard');
    Route::get('/almacen', fn () => Inertia::render('Almacen/Index'))->name('almacen.index');
    //proveedores 
    Route::get('/proveedores', fn () => Inertia::render('Proveedores/Index',['proveedores' => GestorPasswords::all()]))->name('proveedoresList');
    //vales
    Route::get('/vales',[ValeController::class, 'Index' ])->name('vales.index');
    Route::post('/crearVale',[ValeController::class, 'store' ])->name('vales.store');
    Route::put('/editarVale/{id}',[ValeController::class, 'update' ])->name('vales.update');
    Route::post('/eliminarVale/{id}',[ValeController::class, 'destroy' ])->name('vales.delete');
    Route::put('/editEstado/{id}',[ValeController::class, 'editEstado' ])->name('vales.update.estado');
    Route::get('/vale/print/{id}',[ValeController::class, 'show' ])->name('vale.imprimir');

    //deudas
    Route::get('/deudas',[DeudaController::class, 'Index'])->name('deudas.index');
    Route::post('/crearDeuda',[DeudaController::class, 'store' ])->name('deuda.store');
    Route::put('/editarDeuda/{id}',[DeudaController::class, 'update' ])->name('deuda.update');

    //pediudos
    Route::get('/pedidos', [PedidoController::class, 'Index'])->name('pedidos.index');
    Route::post('/crearPedido',[PedidoController::class, 'store' ])->name('pedido.store');
    Route::post('/editarPedido/{id}',[PedidoController::class, 'update' ])->name('pedido.update');
    Route::post('/pedidos/{pedido}/referencias/{linea}/recepcion', [PedidoController::class, 'registrarRecepcion'])
        ->whereNumber('pedido')->whereUuid('linea')->name('pedido.recepcion');
    Route::post('/eliminarPedido/{id}',[PedidoController::class, 'destroy' ])->name('pedido.delete');
    Route::put('/updateConfirmacion/{id}',[PedidoController::class, 'updateConfirmacion' ])->name('pedido.upadate.confirmacion');
    
    Route::get('/pedidos/rangeSearch', [PedidoController::class, 'rangeSearchIndex'])->name('pedidos.rangeSearch');
    Route::post('/pedidos/rangeSearch', [PedidoController::class, 'rangeSearchPost'])->name('pedidos.rangeSearch.post');
    Route::get('/pedidos/rangeSearchResult', [PedidoController::class, 'rangeSearchResult'])->name('pedidos.rangeSearch.result');
    Route::get('/pedidos/confirmados/almacen',[PedidoController::class, 'IndexAlmacen' ])->name('pedidos.confirmados.index.almacen');

    Route::get('/pedidos/confirmados', [PedidoController::class, 'indexConfirmados'])->name('pedidos.confirmados.index');
    Route::post('/pedidos/confirmados/rangeSearch', [PedidoController::class, 'ConfirmadosRangeSearchPost'])->name('pedidos.confirmados.rangeSearch.post');
    Route::get('/pedidos/confirmados/rangeSearchResult', [PedidoController::class, 'ConfirmadosRangeSearchResult'])->name('pedidos.confirmados.rangeSearch.result');


    //presupuesto
    Route::get('/presupuestos', [PresupuestoController::class, 'Index'])->name('presupuesto.index');
    Route::post('/crearPresupuesto',[PresupuestoController::class, 'store' ])->name('presupuesto.store');
    Route::put('/editarPresupuesto/{id}',[PresupuestoController::class, 'update' ])->name('presupuesto.update');
    Route::post('/deletePresupuestos',[PresupuestoController::class, 'destroy' ])->name('presupuesto.delete.varios');
    
    //garantias
    Route::get('/garantias', [GarantiaController::class, 'Index'])->name('garantia.index');
    Route::post('/crearGarantia',[GarantiaController::class, 'store' ])->name('garantia.store');
    Route::put('/editarGarantia/{id}',[GarantiaController::class, 'update' ])->name('garantia.update');
    Route::post('/editarGarantiaPdf/{id}',[GarantiaController::class, 'updatePdf' ])->name('garantia.update.pdf');
    Route::post('/editarGarantiaImg/{id}',[GarantiaController::class, 'updateImg' ])->name('garantia.update.img');

    // Route::middleware(['auth']) // opcional: protege el acceso
    //     ->get('/media/garantias/{tipo}/{filename}', [GarantiaController::class, 'show'])
    //     ->whereIn('tipo', ['pdfs','images'])              // limita las carpetas válidas
    //     ->where('filename', '[A-Za-z0-9._-]+')              // evita slashes
    //     ->name('garantias.media');


    //abonos
    Route::get('/abonos', [AbonoController::class, 'index'])->name('abonos.index');
    Route::get('/abonos/{abono}/albaran', [AbonoController::class, 'albaran'])->name('abono.albaran');
    Route::post('/abonos/{abono}/albaran', [AbonoController::class, 'updateAlbaran'])->name('abono.albaran.update');
    Route::post('/abonos/store',[AbonoController::class, 'store' ])->name('abono.store');
    Route::post('/abonos/update/{id}',[AbonoController::class, 'update' ])->name('abono.update');
    Route::post('/abonos/updateEstado/{id}',[AbonoController::class, 'updateEstado' ])->name('abono.update.estado');
    Route::post('/abonos/delete/{id}',[AbonoController::class, 'destroy' ])->name('abono.destroy');

    //Material Kata 
    Route::get('/materiales', [MaterialKataController::class, 'index'])->name('MaterialKata.index');
    Route::get('/materiales/confirmados', [MaterialKataController::class, 'indexConfirmados'])->name('MaterialKata.index.confirmados');
    Route::post('/materiales/store', [MaterialKataController::class, 'store'])->name('MaterialKata.store');
    Route::post('/materiales/update/{id}', [MaterialKataController::class, 'update'])->name('MaterialKata.update');
    Route::post('/materiales/updateConfirmacion/{id}', [MaterialKataController::class, 'updateConfirmacion'])->name('MaterialKata.update.confirmacion');
    Route::post('/materiales/delete/{id}', [MaterialKataController::class, 'destroy'])->name('MaterialKata.delete');

    //calculadora de precios
    Route::get('/calculadora', [CalculadoraPreciosController::class, 'Index'])->name('calculadora.index');
    Route::post('/calculadora/store', [CalculadoraPreciosController::class, 'store'])->name('calculadora.store');
    Route::post('/calculadora/destroy/{id}', [CalculadoraPreciosController::class, 'destroy'])->name('calculadora.destroy');



});


/* GRUPO RUTAS USUARIOS REGISTRADOS, USUARIO PERFIL admin (USUARIOS ADMINISTRADORES) */
Route::middleware(['auth', 'admin'])
->prefix('admin')
->as('admin.')
->group(function () {
    // Route::get('/dashboard', function () {
    //     return Inertia::render('Administrador/Dashboard');
    // })->name('dashboard');

    // Route::get('/dashboard', fn () => 

    //     Inertia::render('Administrador/Dashboard')
    // )->name('dashboard');
    Route::get('/dashboard',[DashboardController::class, 'Index' ])->name('dashboard');
    Route::get('/proveedores', fn () => Inertia::render('Administrador/Proveedores/Index',['proveedores' => GestorPasswords::all()]))->name('proveedoresList');
    //proveedores 
    //  Route::get('/proveedores', function () {
    //     return Inertia::render('Proveedores/Index');
    // })->name('proveedoresList');

    //vales
    Route::get('/vales',[ValeController::class, 'Index' ])->name('vales.index');
    Route::post('/crearVale',[ValeController::class, 'store' ])->name('vales.store');
    Route::put('/editarVale/{id}',[ValeController::class, 'update' ])->name('vales.update');
    Route::post('/eliminarVale/{id}',[ValeController::class, 'destroy' ])->name('vales.delete');
    Route::put('/editEstado/{id}',[ValeController::class, 'editEstado' ])->name('vales.update.estado');
    Route::get('/vale/print/{id}',[ValeController::class, 'show' ])->name('vale.imprimir');

    //deudas
    Route::get('/deudas',[DeudaController::class, 'Index'])->name('deudas.index');
    Route::post('/crearDeuda',[DeudaController::class, 'store' ])->name('deuda.store');
    Route::put('/editarDeuda/{id}',[DeudaController::class, 'update' ])->name('deuda.update');

    //pediudos
    Route::get('/pedidos', [PedidoController::class, 'Index'])->name('pedidos.index');
    Route::post('/crearPedido',[PedidoController::class, 'store' ])->name('pedido.store');
    Route::post('/editarPedido/{id}',[PedidoController::class, 'update' ])->name('pedido.update');
    Route::post('/pedidos/{pedido}/referencias/{linea}/recepcion', [PedidoController::class, 'registrarRecepcion'])
        ->whereNumber('pedido')->whereUuid('linea')->name('pedido.recepcion');
    Route::post('/eliminarPedido/{id}',[PedidoController::class, 'destroy' ])->name('pedido.delete');
    Route::put('/updateConfirmacion/{id}',[PedidoController::class, 'updateConfirmacion' ])->name('pedido.upadate.confirmacion');
    
    Route::get('/pedidos/rangeSearch', [PedidoController::class, 'rangeSearchIndex'])->name('pedidos.rangeSearch');
    Route::post('/pedidos/rangeSearch', [PedidoController::class, 'rangeSearchPost'])->name('pedidos.rangeSearch.post');
    Route::get('/pedidos/rangeSearchResult', [PedidoController::class, 'rangeSearchResult'])->name('pedidos.rangeSearch.result');

    Route::get('/pedidos/confirmados', [PedidoController::class, 'indexConfirmados'])->name('pedidos.confirmados.index');
    Route::get('/pedidos/confirmados/almacen',[PedidoController::class, 'IndexAlmacen' ])->name('pedidos.confirmados.index.almacen');
    Route::put('/pedidos/{id}/reabrir', [PedidoController::class, 'reabrir'])->whereNumber('id')->name('pedido.reabrir');
    Route::post('/pedidos/confirmados/rangeSearch', [PedidoController::class, 'ConfirmadosRangeSearchPost'])->name('pedidos.confirmados.rangeSearch.post');
    Route::get('/pedidos/confirmados/rangeSearchResult', [PedidoController::class, 'ConfirmadosRangeSearchResult'])->name('pedidos.confirmados.rangeSearch.result');

    //presupuesto
    Route::get('/presupuestos', [PresupuestoController::class, 'Index'])->name('presupuesto.index');
    Route::post('/crearPresupuesto',[PresupuestoController::class, 'store' ])->name('presupuesto.store');
    Route::put('/editarPresupuesto/{id}',[PresupuestoController::class, 'update' ])->name('presupuesto.update');
    Route::post('/deletePresupuestos',[PresupuestoController::class, 'destroy' ])->name('presupuesto.delete.varios');
    
    //garantias
    Route::get('/garantias', [GarantiaController::class, 'Index'])->name('garantia.index');
    Route::post('/crearGarantia',[GarantiaController::class, 'store' ])->name('garantia.store');
    Route::put('/editarGarantia/{id}',[GarantiaController::class, 'update' ])->name('garantia.update');
    Route::post('/editarGarantiaPdf/{id}',[GarantiaController::class, 'updatePdf' ])->name('garantia.update.pdf');
    Route::post('/editarGarantiaImg/{id}',[GarantiaController::class, 'updateImg' ])->name('garantia.update.img');

    //abonos
    Route::get('/abonos', [AbonoController::class, 'index'])->name('abonos.index');
    Route::get('/abonos/{abono}/albaran', [AbonoController::class, 'albaran'])->name('abono.albaran');
    Route::post('/abonos/{abono}/albaran', [AbonoController::class, 'updateAlbaran'])->name('abono.albaran.update');
    Route::post('/abonos/store',[AbonoController::class, 'store' ])->name('abono.store');
    Route::post('/abonos/update/{id}',[AbonoController::class, 'update' ])->name('abono.update');
    Route::post('/abonos/updateEstado/{id}',[AbonoController::class, 'updateEstado' ])->name('abono.update.estado');
    Route::post('/abonos/delete/{id}',[AbonoController::class, 'destroy' ])->name('abono.destroy');

    //Material Kata 
    Route::get('/materiales', [MaterialKataController::class, 'index'])->name('MaterialKata.index');
    Route::get('/materiales/confirmados', [MaterialKataController::class, 'indexConfirmados'])->name('MaterialKata.index.confirmados');
    Route::post('/materiales/store', [MaterialKataController::class, 'store'])->name('MaterialKata.store');
    Route::post('/materiales/update/{id}', [MaterialKataController::class, 'update'])->name('MaterialKata.update');
    Route::post('/materiales/updateConfirmacion/{id}', [MaterialKataController::class, 'updateConfirmacion'])->name('MaterialKata.update.confirmacion');
    Route::post('/materiales/delete/{id}', [MaterialKataController::class, 'destroy'])->name('MaterialKata.delete');
    
    
    //usuarios
    Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');
    Route::post('/usuario/create', [UserController::class, 'store'])->name('usuario.store');
    Route::post('/usuario/update/{id}', [UserController::class, 'update'])->name('usuario.update');
    Route::post('/usuario/updatePass/{id}', [UserController::class, 'updatePassword'])->name('usuario.updatePass');
    Route::post('/usuario/eliminar/{id}', [UserController::class, 'destroy'])->name('usuario.destroy');

    //gestor de contraseñas
    Route::get('/proveedorPass', [GestorPasswordsController::class, 'index'])->name('proveedor.index');
    Route::post('/proveedor/create', [GestorPasswordsController::class, 'store'])->name('proveedor.store');
    Route::post('/proveedor/update/{id}', [GestorPasswordsController::class, 'update'])->name('proveedor.update');
    Route::post('/proveedor/updatePass/{id}', [GestorPasswordsController::class, 'updatePassword'])->name('proveedor.updatePass');
    Route::post('/proveedor/eliminar/{id}', [GestorPasswordsController::class, 'destroy'])->name('proveedor.destroy');
    Route::post('/proveedor/updateImg/{id}', [GestorPasswordsController::class, 'updateImagen'])->name('proveedorImg.edit');

    //calculadora de precios
    Route::get('/calculadora', [CalculadoraPreciosController::class, 'Index'])->name('calculadora.index');
    Route::post('/calculadora/store', [CalculadoraPreciosController::class, 'store'])->name('calculadora.store');
    Route::post('/calculadora/destroy/{id}', [CalculadoraPreciosController::class, 'destroy'])->name('calculadora.destroy');


});

Route::middleware(['auth']) // opcional: protege el acceso
->get('/media/garantias/{tipo}/{filename}', [GarantiaController::class, 'show'])
->whereIn('tipo', ['pdfs','images'])              // limita las carpetas válidas
->where('filename', '[A-Za-z0-9._-]+')              // evita slashes
->name('garantias.media');

Route::get('/media/proveedores-imgs/{filename}', [GestorPasswordsController::class, 'show'])
->where('filename', '[A-Za-z0-9._-]+')              // evita slashes
->name('proveedores.media');

//elliminar rutas register
require __DIR__.'/auth.php';
