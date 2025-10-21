{{-- Vista para el listado de productos --}}
@extends('layouts.app')

@section('title', 'Listado de Productos')

@section('content')
<h1>Listado de Productos</h1>

<p>Total de productos: {{ $totalProductos }}</p>
<p>Productos disponibles: {{ $productosDisponibles }}</p>
<p>Valor total inventario: {{ number_format($totalValorInventario, 2, ',', '.') }} €</p>

<hr>

@if($productos->count() > 0)
    <table border="1" cellpadding="10" style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $producto)
                <tr>
                    <td>{{ $producto->id }}</td>
                    <td>{{ $producto->nombre }}</td>
                    <td>{{ Str::limit($producto->descripcion, 50) }}</td>
                    <td>{{ $producto->getPrecioFormateado() }}</td>
                    <td>{{ $producto->stock }}</td>
                    <td>
                        <a href="{{ route('productos.show', $producto->id) }}">Ver Detalle</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@else
    <p>No hay productos disponibles.</p>
@endif
@endsection
