@extends('layouts.app')

@section('title', 'Detalle de salida')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Salida #{{ $salida->id }}</h1>
        <a href="{{ route('salidas.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Volver</a>
    </div>

    <div class="bg-white p-6 rounded shadow mb-6 grid grid-cols-1 md:grid-cols-2 gap-4">
        <p><strong>Fecha:</strong> {{ $salida->fecha }}</p>
        <p><strong>Cliente:</strong> {{ $salida->cliente->nombre ?? '-' }}</p>
        <p><strong>Documento:</strong> {{ ($salida->cliente->tipo_documento ?? '') . ' ' . ($salida->cliente->documento ?? '-') }}</p>
        <p><strong>Usuario:</strong> {{ $salida->user->name ?? '-' }}</p>
        <p><strong>Subtotal salida:</strong> {{ number_format($salida->total, 2) }}</p>
        <p><strong>Factura:</strong>
            @if($salida->factura)
                <a href="{{ route('facturas.show', $salida->factura) }}" class="text-blue-700 underline">{{ $salida->factura->numero_factura }}</a>
            @else
                No generada
            @endif
        </p>
        <p class="md:col-span-2"><strong>Observaciones:</strong> {{ $salida->observaciones ?? 'Sin observaciones' }}</p>
    </div>

    <div class="bg-white shadow rounded overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3 text-left">Producto</th>
                    <th class="p-3 text-left">Cantidad</th>
                    <th class="p-3 text-left">Precio unitario</th>
                    <th class="p-3 text-left">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($salida->productos as $producto)
                    <tr class="border-t">
                        <td class="p-3">{{ $producto->nombre }}</td>
                        <td class="p-3">{{ $producto->pivot->cantidad }}</td>
                        <td class="p-3">{{ number_format($producto->pivot->precio_unitario, 2) }}</td>
                        <td class="p-3">{{ number_format($producto->pivot->cantidad * $producto->pivot->precio_unitario, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection