<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\EntradaController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\MovimientoController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\SalidaController;
use App\Http\Controllers\SubcategoriaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('categorias', CategoriaController::class)->except('show');
    Route::resource('subcategorias', SubcategoriaController::class)->except('show');
    Route::resource('productos', ProductoController::class)->except('show');
    Route::resource('proveedores', ProveedorController::class)->except('show');
    Route::resource('clientes', ClienteController::class)->except('show');

    Route::resource('entradas', EntradaController::class)->only(['index', 'create', 'store', 'show']);
    Route::resource('salidas', SalidaController::class)->only(['index', 'create', 'store', 'show']);

    Route::get('carrito', [CarritoController::class, 'index'])->name('carrito.index');
    Route::post('carrito', [CarritoController::class, 'store'])->name('carrito.store');
    Route::patch('carrito/{carritoItem}', [CarritoController::class, 'update'])->name('carrito.update');
    Route::delete('carrito/{carritoItem}', [CarritoController::class, 'destroy'])->name('carrito.destroy');
    Route::delete('carrito', [CarritoController::class, 'clear'])->name('carrito.clear');
    Route::post('carrito/finalizar', [CarritoController::class, 'checkout'])->name('carrito.checkout');

    // Solo lectura: no se crean ni editan movimientos manualmente.
    Route::get('movimientos', [MovimientoController::class, 'index'])->name('movimientos.index');
    Route::get('movimientos/{movimiento}', [MovimientoController::class, 'show'])->name('movimientos.show');

    Route::get('facturas', [FacturaController::class, 'index'])->name('facturas.index');
    Route::get('facturas/{factura}', [FacturaController::class, 'show'])->name('facturas.show');

    Route::get('reportes/inventario', [ReporteController::class, 'inventario'])->name('reportes.inventario');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
