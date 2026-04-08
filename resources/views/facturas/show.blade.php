@extends('layouts.app')

@section('title', 'Detalle factura')

@section('content')
    <div class="flex justify-between items-center mb-6 print:hidden">
        <h1 class="text-2xl font-bold">Factura {{ $factura->numero_factura }}</h1>
        <div class="flex gap-2">
            <button onclick="window.print()" class="bg-blue-600 text-white px-4 py-2 rounded">Imprimir</button>
            <a href="{{ route('facturas.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Volver</a>
        </div>
    </div>

    <div class="bg-white p-6 rounded shadow mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-2 mb-4">
            <p><strong>Factura:</strong> {{ $factura->numero_factura }}</p>
            <p><strong>Estado:</strong> {{ ucfirst($factura->estado) }}</p>
            <p><strong>Fecha salida:</strong> {{ $factura->salida->fecha ?? '-' }}</p>
            <p><strong>Cliente:</strong> {{ $factura->salida->cliente->nombre ?? '-' }}</p>
            <p><strong>Documento:</strong> {{ ($factura->salida->cliente->tipo_documento ?? '') . ' ' . ($factura->salida->cliente->documento ?? '-') }}</p>
            <p><strong>Vendedor:</strong> {{ $factura->salida->user->name ?? '-' }}</p>
        </div>

        <table class="w-full border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 text-left border">Producto</th>
                    <th class="p-2 text-left border">Cantidad</th>
                    <th class="p-2 text-left border">Precio</th>
                    <th class="p-2 text-left border">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($factura->salida->productos as $producto)
                    <tr>
                        <td class="p-2 border">{{ $producto->nombre }}</td>
                        <td class="p-2 border">{{ $producto->pivot->cantidad }}</td>
                        <td class="p-2 border">{{ number_format($producto->pivot->precio_unitario, 2) }}</td>
                        <td class="p-2 border">{{ number_format($producto->pivot->cantidad * $producto->pivot->precio_unitario, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4 ml-auto w-full md:w-1/3 space-y-1">
            <p class="flex justify-between"><span><strong>Subtotal:</strong></span><span>{{ number_format($factura->subtotal, 2) }}</span></p>
            <p class="flex justify-between"><span><strong>IVA:</strong></span><span>{{ number_format($factura->iva, 2) }}</span></p>
            <p class="flex justify-between text-lg"><span><strong>Total:</strong></span><span>{{ number_format($factura->total, 2) }}</span></p>
        </div>
    </div>
@endsection