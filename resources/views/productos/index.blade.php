@extends('layouts.app')

@section('title', 'Productos')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Productos</h1>
        <a href="{{ route('productos.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">
            Nuevo producto
        </a>
    </div>

    <div class="bg-white shadow rounded overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Nombre</th>
                    <th class="p-3 text-left">Referencia</th>
                    <th class="p-3 text-left">Subcategoria</th>
                    <th class="p-3 text-left">Stock</th>
                    <th class="p-3 text-left">Compra</th>
                    <th class="p-3 text-left">Venta</th>
                    <th class="p-3 text-left">Estado</th>
                    <th class="p-3 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($productos as $producto)
                    <tr class="border-t">
                        <td class="p-3">{{ $producto->id }}</td>
                        <td class="p-3">{{ $producto->nombre }}</td>
                        <td class="p-3">{{ $producto->referencia }}</td>
                        <td class="p-3">
                            {{ $producto->subcategoria->categoria->nombre ?? 'Sin categoria' }} /
                            {{ $producto->subcategoria->nombre ?? 'Sin subcategoria' }}
                        </td>
                        <td class="p-3">{{ $producto->stock_actual }} (min: {{ $producto->stock_minimo }})</td>
                        <td class="p-3">{{ number_format($producto->precio_compra, 2) }}</td>
                        <td class="p-3">{{ number_format($producto->precio_venta, 2) }}</td>
                        <td class="p-3">{{ $producto->estado ? 'Activo' : 'Inactivo' }}</td>
                        <td class="p-3">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('productos.edit', $producto) }}" class="bg-yellow-500 text-white px-3 py-1 rounded">Editar</a>
                                <form action="{{ route('productos.destroy', $producto) }}" method="POST" onsubmit="return confirm('Eliminar producto?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="bg-red-600 text-white px-3 py-1 rounded">Eliminar</button>
                                </form>

                                @if($producto->estado && $producto->stock_actual > 0)
                                    <form action="{{ route('carrito.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="producto_id" value="{{ $producto->id }}">
                                        <input type="hidden" name="cantidad" value="1">
                                        <button class="bg-[#00a23d] text-white px-3 py-1 rounded">Agregar al carrito</button>
                                    </form>
                                @else
                                    <span class="inline-flex items-center bg-gray-200 text-gray-600 px-3 py-1 rounded">
                                        Sin stock
                                    </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="p-3 text-center">No hay productos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
