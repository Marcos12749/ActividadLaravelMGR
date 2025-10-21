{{-- Vista para el detalle de un producto --}}
@extends('layouts.app')

@section('title', 'Detalle del Producto')

@section('content')
<p><a href="{{ route('productos.index') }}">← Volver al listado</a></p>

<h1>{{ $producto->nombre }}</h1>

<p><strong>ID:</strong> {{ $producto->id }}</p>
<p><strong>Precio:</strong> {{ $producto->getPrecioFormateado() }}</p>
<p><strong>Stock:</strong> {{ $producto->stock }} unidades</p>
<p><strong>Estado:</strong> 
    @if($producto->estaDisponible())
        Disponible
    @else
        No disponible
    @endif
</p>

<hr>

<h2>Descripción</h2>
<p>{{ $producto->descripcion }}</p>

<hr>

<h3>Información adicional</h3>
<p><strong>Fecha de registro:</strong> {{ $producto->created_at->format('d/m/Y H:i') }}</p>
<p><strong>Última actualización:</strong> {{ $producto->updated_at->format('d/m/Y H:i') }}</p>

@if($productosRelacionados->count() > 0)
    <hr>
    <h3>Productos Relacionados</h3>
    <ul>
        @foreach($productosRelacionados as $relacionado)
            <li>
                <a href="{{ route('productos.show', $relacionado->id) }}">
                    {{ $relacionado->nombre }} - {{ $relacionado->getPrecioFormateado() }}
                </a>
            </li>
        @endforeach
    </ul>
@endif
@endsection
