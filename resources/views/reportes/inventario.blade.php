@extends('layouts.app')

@section('title', 'Reporte inventario')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Reporte de inventario</h1>

    <div class="bg-white shadow rounded overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3 text-left">Producto</th>
                    <th class="p-3 text-left">Referencia</th>
                    <th class="p-3 text-left">Categoria/Subcategoria</th>
                    <th class="p-3 text-left">Stock actual</th>
                    <th class="p-3 text-left">Valor inventario</th>
                    <th class="p-3 text-left">Valor potencial venta</th>
                </tr>
            </thead>
            <tbody>
                @forelse($productos as $producto)
                    <tr class="border-t">
                        <td class="p-3">{{ $producto->nombre }}</td>
                        <td class="p-3">{{ $producto->referencia }}</td>
                        <td class="p-3">{{ $producto->subcategoria->categoria->nombre ?? '-' }} / {{ $producto->subcategoria->nombre ?? '-' }}</td>
                        <td class="p-3">{{ $producto->stock_actual }}</td>
                        <td class="p-3">{{ number_format($producto->stock_actual * $producto->precio_compra, 2) }}</td>
                        <td class="p-3">{{ number_format($producto->stock_actual * $producto->precio_venta, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-3 text-center">No hay productos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot class="bg-gray-100">
                <tr>
                    <th colspan="4" class="p-3 text-right">Totales:</th>
                    <th class="p-3 text-left">{{ number_format($totalInventarioCompra, 2) }}</th>
                    <th class="p-3 text-left">{{ number_format($totalInventarioVenta, 2) }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
@endsection