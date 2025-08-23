<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ValeController;
use App\Http\Controllers\DeudaController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\PresupuestoController;
use App\Http\Controllers\GarantiaController;
use App\Http\Controllers\AbonoController;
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

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware(['auth', 'verified'])->group(function () {
    //proveedores 
    Route::get('/proveedores', function () {
        return Inertia::render('Proveedores/Index');
    })->name('proveedoresList');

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
    Route::post('/eliminarPedido/{id}',[PedidoController::class, 'destroy' ])->name('pedido.delete');
    Route::put('/updateConfirmacion/{id}',[PedidoController::class, 'updateConfirmacion' ])->name('pedido.upadate.confirmacion');
    
    Route::get('/pedidos/rangeSearch', [PedidoController::class, 'rangeSearchIndex'])->name('pedidos.rangeSearch');
    Route::post('/pedidos/rangeSearch', [PedidoController::class, 'rangeSearchPost'])->name('pedidos.rangeSearch.post');
    Route::get('/pedidos/rangeSearchResult', [PedidoController::class, 'rangeSearchResult'])->name('pedidos.rangeSearch.result');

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

    Route::middleware(['auth']) // opcional: protege el acceso
        ->get('/media/garantias/{tipo}/{filename}', [GarantiaController::class, 'show'])
        ->whereIn('tipo', ['pdfs','images'])              // limita las carpetas válidas
        ->where('filename', '[A-Za-z0-9._-]+')              // evita slashes
        ->name('garantias.media');


    //abonos
    Route::get('/abonos', [AbonoController::class, 'index'])->name('abonos.index');
    Route::post('/abonos/store',[AbonoController::class, 'store' ])->name('abono.store');
    Route::post('/abonos/update/{id}',[AbonoController::class, 'update' ])->name('abono.update');
    Route::post('/abonos/updateEstado/{id}',[AbonoController::class, 'updateEstado' ])->name('abono.update.estado');
    Route::post('/abonos/delete/{id}',[AbonoController::class, 'destroy' ])->name('abono.destroy');

    






    
});




//elliminar rutas register
require __DIR__.'/auth.php';
