@extends('layouts.app')

@section('title', 'Salidas')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Salidas</h1>
        <a href="{{ route('salidas.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Registrar salida</a>
    </div>

    <div class="bg-white shadow rounded overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Fecha</th>
                    <th class="p-3 text-left">Cliente</th>
                    <th class="p-3 text-left">Total salida</th>
                    <th class="p-3 text-left">Factura</th>
                    <th class="p-3 text-left">Usuario</th>
                    <th class="p-3 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($salidas as $salida)
                    <tr class="border-t">
                        <td class="p-3">{{ $salida->id }}</td>
                        <td class="p-3">{{ $salida->fecha }}</td>
                        <td class="p-3">{{ $salida->cliente->nombre ?? '-' }}</td>
                        <td class="p-3">{{ number_format($salida->total, 2) }}</td>
                        <td class="p-3">
                            @if($salida->factura)
                                <a href="{{ route('facturas.show', $salida->factura) }}" class="text-blue-700 underline">{{ $salida->factura->numero_factura }}</a>
                            @else
                                -
                            @endif
                        </td>
                        <td class="p-3">{{ $salida->user->name ?? '-' }}</td>
                        <td class="p-3">
                            <a href="{{ route('salidas.show', $salida) }}" class="bg-slate-600 text-white px-3 py-1 rounded">Ver detalle</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-3 text-center">No hay salidas registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $salidas->links() }}
    </div>
@endsection