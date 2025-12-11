<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\ProduccionController;
use App\Http\Controllers\VentaController;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('home');
    }
    return view('welcome');
})->name('welcome');

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::resource('categorias', CategoriaController::class);
    Route::resource('productos', ProductoController::class);
    Route::resource('proveedores', ProveedorController::class);
    Route::resource('ventas', VentaController::class);

   Route::patch('producciones/{produccion}/finalizar', [ProduccionController::class, 'finalizar'])
    ->name('producciones.finalizar');

    // REDIRECCIÓN OBLIGADA
    Route::redirect('/produccions', '/producciones');

    Route::resource('producciones', ProduccionController::class);
});
