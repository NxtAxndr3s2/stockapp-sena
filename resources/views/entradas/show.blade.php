@extends('layouts.app')

@section('title', 'Detalle de entrada')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Entrada #{{ $entrada->id }}</h1>
        <a href="{{ route('entradas.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Volver</a>
    </div>

    <div class="bg-white p-6 rounded shadow mb-6 grid grid-cols-1 md:grid-cols-2 gap-4">
        <p><strong>Fecha:</strong> {{ $entrada->fecha }}</p>
        <p><strong>Proveedor:</strong> {{ $entrada->proveedor->nombre ?? '-' }}</p>
        <p><strong>Usuario:</strong> {{ $entrada->user->name ?? '-' }}</p>
        <p><strong>Total:</strong> {{ number_format($entrada->total, 2) }}</p>
        <p class="md:col-span-2"><strong>Observaciones:</strong> {{ $entrada->observaciones ?? 'Sin observaciones' }}</p>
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
                @foreach($entrada->productos as $producto)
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