@extends('layouts.app')

@section('title', 'Facturas')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Facturas</h1>

    <div class="bg-white shadow rounded overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3 text-left">Numero</th>
                    <th class="p-3 text-left">Salida</th>
                    <th class="p-3 text-left">Fecha salida</th>
                    <th class="p-3 text-left">Cliente</th>
                    <th class="p-3 text-left">Subtotal</th>
                    <th class="p-3 text-left">IVA</th>
                    <th class="p-3 text-left">Total</th>
                    <th class="p-3 text-left">Estado</th>
                    <th class="p-3 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($facturas as $factura)
                    <tr class="border-t">
                        <td class="p-3">{{ $factura->numero_factura }}</td>
                        <td class="p-3">#{{ $factura->salida_id }}</td>
                        <td class="p-3">{{ $factura->salida->fecha ?? '-' }}</td>
                        <td class="p-3">{{ $factura->salida->cliente->nombre ?? '-' }}</td>
                        <td class="p-3">{{ number_format($factura->subtotal, 2) }}</td>
                        <td class="p-3">{{ number_format($factura->iva, 2) }}</td>
                        <td class="p-3">{{ number_format($factura->total, 2) }}</td>
                        <td class="p-3">{{ ucfirst($factura->estado) }}</td>
                        <td class="p-3">
                            <a href="{{ route('facturas.show', $factura) }}" class="bg-slate-600 text-white px-3 py-1 rounded">Ver</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="p-3 text-center">No hay facturas registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $facturas->links() }}
    </div>
@endsection