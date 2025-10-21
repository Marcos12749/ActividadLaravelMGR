<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Producto_MGR_Controller;


// Ruta principal - Redirecciona al listado de productos
Route::get('/', function () {
    return redirect()->route('productos.index');
});

// Rutas para la gestión de productos
// Se utiliza nomenclatura con nombre de ruta para facilitar el mantenimiento
Route::get('/productos', [Producto_MGR_Controller::class, 'index'])->name('productos.index');
Route::get('/productos/{id}', [Producto_MGR_Controller::class, 'show'])->name('productos.show');
