@extends('layouts.app')

@section('title', 'Clientes')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Clientes</h1>
        <a href="{{ route('clientes.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Nuevo cliente</a>
    </div>

    <div class="bg-white shadow rounded overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Nombre</th>
                    <th class="p-3 text-left">Tipo</th>
                    <th class="p-3 text-left">Documento</th>
                    <th class="p-3 text-left">Telefono</th>
                    <th class="p-3 text-left">Ciudad</th>
                    <th class="p-3 text-left">Email</th>
                    <th class="p-3 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($clientes as $cliente)
                    <tr class="border-t">
                        <td class="p-3">{{ $cliente->id }}</td>
                        <td class="p-3">{{ $cliente->nombre }}</td>
                        <td class="p-3">{{ $cliente->tipo_documento }}</td>
                        <td class="p-3">{{ $cliente->documento }}</td>
                        <td class="p-3">{{ $cliente->telefono ?? '-' }}</td>
                        <td class="p-3">{{ $cliente->ciudad ?? '-' }}</td>
                        <td class="p-3">{{ $cliente->email ?? '-' }}</td>
                        <td class="p-3 flex gap-2">
                            <a href="{{ route('clientes.edit', $cliente) }}" class="bg-yellow-500 text-white px-3 py-1 rounded">Editar</a>
                            <form action="{{ route('clientes.destroy', $cliente) }}" method="POST" onsubmit="return confirm('Eliminar cliente?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="p-3 text-center">No hay clientes registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $clientes->links() }}
    </div>
@endsection