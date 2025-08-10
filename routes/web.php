<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ValeController;
use App\Http\Controllers\DeudaController;
use App\Http\Controllers\PedidoController;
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
    Route::delete('/eliminarVale/{id}',[ValeController::class, 'destroy' ])->name('vales.delete');
    Route::put('/editEstado/{id}',[ValeController::class, 'editEstado' ])->name('vales.update.estado');



    //deudas
    Route::get('/deudas',[DeudaController::class, 'Index'])->name('deudas.index');
    Route::post('/crearDeuda',[DeudaController::class, 'store' ])->name('deuda.store');
    Route::put('/editarDeuda/{id}',[DeudaController::class, 'update' ])->name('deuda.update');

    //pediudos
    Route::get('/pedidos',[PedidoController::class, 'Index'])->name('pedidos.index');
    Route::post('/crearPedido',[PedidoController::class, 'store' ])->name('pedido.store');
    Route::put('/editarPedido/{id}',[PedidoController::class, 'update' ])->name('pedido.update');
    Route::post('/eliminarPedido/{id}',[PedidoController::class, 'destroy' ])->name('pedido.delete');





    
});




//elliminar rutas register
require __DIR__.'/auth.php';
