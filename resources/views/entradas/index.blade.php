@extends('layouts.app')

@section('title', 'Entradas')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Entradas</h1>
        <a href="{{ route('entradas.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">
            Registrar entrada
        </a>
    </div>

    <div class="bg-white shadow rounded overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Fecha</th>
                    <th class="p-3 text-left">Proveedor</th>
                    <th class="p-3 text-left">Total</th>
                    <th class="p-3 text-left">Usuario</th>
                    <th class="p-3 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($entradas as $entrada)
                    <tr class="border-t">
                        <td class="p-3">{{ $entrada->id }}</td>
                        <td class="p-3">{{ $entrada->fecha }}</td>
                        <td class="p-3">{{ $entrada->proveedor->nombre ?? '-' }}</td>
                        <td class="p-3">{{ number_format($entrada->total, 2) }}</td>
                        <td class="p-3">{{ $entrada->user->name ?? '-' }}</td>
                        <td class="p-3">
                            <a href="{{ route('entradas.show', $entrada) }}" class="bg-slate-600 text-white px-3 py-1 rounded">
                                Ver detalle
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-3 text-center">No hay entradas registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $entradas->links() }}
    </div>
@endsection