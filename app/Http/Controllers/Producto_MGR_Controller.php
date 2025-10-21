<?php

namespace App\Http\Controllers;

use App\Models\Producto_MGR;
use Illuminate\Http\Request;
use Illuminate\View\View;

class Producto_MGR_Controller extends Controller
{
    public function index(): View
    {
        // Obtener todos los productos ordenados por nombre
        $productos = Producto_MGR::orderBy('nombre', 'asc')->get();
        
        // Calcular estadísticas para mostrar en la vista
        $totalProductos = $productos->count();
        $totalValorInventario = $productos->sum(function ($producto) {
            return $producto->precio * $producto->stock;
        });
        $productosDisponibles = $productos->where('stock', '>', 0)->count();
        
        // Pasar los datos a la vista
        return view('productos.index', compact(
            'productos',
            'totalProductos',
            'totalValorInventario',
            'productosDisponibles'
        ));
    }

    public function show(int $id): View
    {
        // Buscar el producto por ID o lanzar una excepción 404 si no existe
        $producto = Producto_MGR::findOrFail($id);
        
        // Obtener productos relacionados (misma categoría de precio)
        $rangoMinimo = $producto->precio * 0.8;
        $rangoMaximo = $producto->precio * 1.2;
        
        $productosRelacionados = Producto_MGR::where('id', '!=', $producto->id)
            ->whereBetween('precio', [$rangoMinimo, $rangoMaximo])
            ->limit(3)
            ->get();
        
        // Pasar los datos a la vista
        return view('productos.show', compact('producto', 'productosRelacionados'));
    }
}
