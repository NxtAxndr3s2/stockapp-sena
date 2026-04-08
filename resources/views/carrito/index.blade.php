@extends('layouts.app')

@section('title', 'Carrito')

@section('content')
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
        <h1 class="text-2xl font-bold">Carrito de compras</h1>
        <div class="flex gap-2">
            <a href="{{ route('productos.index') }}" class="bg-slate-600 text-white px-4 py-2 rounded">Seguir comprando</a>
            @if($items->isNotEmpty())
                <form action="{{ route('carrito.clear') }}" method="POST" onsubmit="return confirm('Vaciar carrito completo?')">
                    @csrf
                    @method('DELETE')
                    <button class="bg-red-600 text-white px-4 py-2 rounded">Vaciar carrito</button>
                </form>
            @endif
        </div>
    </div>

    @if($items->isEmpty())
        <div class="bg-white rounded-xl border border-gray-200 p-8 text-center">
            <p class="text-gray-600 mb-4">No tienes productos en el carrito todavia.</p>
            <a href="{{ route('productos.index') }}" class="inline-block bg-[#00a23d] text-white px-4 py-2 rounded font-semibold">
                Ir a productos
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white shadow rounded overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3 text-left">Producto</th>
                            <th class="p-3 text-left">Referencia</th>
                            <th class="p-3 text-left">Precio unitario</th>
                            <th class="p-3 text-left">Cantidad</th>
                            <th class="p-3 text-left">Subtotal</th>
                            <th class="p-3 text-left">Stock</th>
                            <th class="p-3 text-left">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                            <tr class="border-t">
                                <td class="p-3 font-medium">{{ $item->producto?->nombre ?? 'Producto no disponible' }}</td>
                                <td class="p-3">{{ $item->producto?->referencia ?? '-' }}</td>
                                <td class="p-3">{{ number_format($item->producto?->precio_venta ?? 0, 2) }}</td>
                                <td class="p-3">
                                    <form action="{{ route('carrito.update', $item) }}" method="POST" class="flex gap-2 items-center">
                                        @csrf
                                        @method('PATCH')
                                        <input
                                            type="number"
                                            min="1"
                                            name="cantidad"
                                            value="{{ $item->cantidad }}"
                                            class="w-20 border rounded p-1"
                                            required
                                        >
                                        <button class="bg-blue-600 text-white px-2 py-1 rounded text-sm">Actualizar</button>
                                    </form>
                                </td>
                                <td class="p-3 font-semibold">
                                    {{ number_format(($item->producto?->precio_venta ?? 0) * $item->cantidad, 2) }}
                                </td>
                                <td class="p-3">{{ $item->producto?->stock_actual ?? 0 }}</td>
                                <td class="p-3">
                                    <form action="{{ route('carrito.destroy', $item) }}" method="POST" onsubmit="return confirm('Quitar este producto del carrito?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="bg-red-600 text-white px-2 py-1 rounded text-sm">Quitar</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="bg-white shadow rounded p-5">
                <h2 class="text-lg font-bold mb-4">Resumen</h2>

                <div class="space-y-2 text-sm mb-4">
                    <div class="flex justify-between">
                        <span>Subtotal</span>
                        <span>{{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>IVA (19%)</span>
                        <span>{{ number_format($iva, 2) }}</span>
                    </div>
                    <div class="border-t pt-2 flex justify-between font-bold text-base">
                        <span>Total</span>
                        <span>{{ number_format($total, 2) }}</span>
                    </div>
                </div>

                @if($clientes->isEmpty())
                    <div class="bg-yellow-100 border border-yellow-200 text-yellow-800 rounded p-3 text-sm">
                        Debes registrar al menos un cliente para finalizar la compra.
                    </div>
                @else
                    <form action="{{ route('carrito.checkout') }}" method="POST" class="space-y-3">
                        @csrf

                        <div>
                            <label class="block text-sm font-medium mb-1">Cliente</label>
                            <select name="cliente_id" class="w-full border rounded p-2" required>
                                <option value="">Seleccione</option>
                                @foreach($clientes as $cliente)
                                    <option value="{{ $cliente->id }}" {{ (string) old('cliente_id') === (string) $cliente->id ? 'selected' : '' }}>
                                        {{ $cliente->nombre }} - {{ $cliente->tipo_documento }} {{ $cliente->documento }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Fecha</label>
                            <input type="date" name="fecha" value="{{ old('fecha', date('Y-m-d')) }}" class="w-full border rounded p-2">
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-1">Observaciones</label>
                            <textarea name="observaciones" rows="3" class="w-full border rounded p-2">{{ old('observaciones') }}</textarea>
                        </div>

                        <button class="w-full bg-[#00a23d] text-white py-2 rounded font-semibold">
                            Finalizar compra y descontar stock
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @endif
@endsection
