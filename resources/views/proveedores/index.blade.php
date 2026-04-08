@extends('layouts.app')

@section('title', 'Proveedores')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Proveedores</h1>
        <a href="{{ route('proveedores.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">
            Nuevo proveedor
        </a>
    </div>

    <div class="bg-white shadow rounded overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Nombre</th>
                    <th class="p-3 text-left">NIT</th>
                    <th class="p-3 text-left">Telefono</th>
                    <th class="p-3 text-left">Ciudad</th>
                    <th class="p-3 text-left">Email</th>
                    <th class="p-3 text-left">Entradas</th>
                    <th class="p-3 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($proveedores as $proveedor)
                    <tr class="border-t">
                        <td class="p-3">{{ $proveedor->id }}</td>
                        <td class="p-3">{{ $proveedor->nombre }}</td>
                        <td class="p-3">{{ $proveedor->nit }}</td>
                        <td class="p-3">{{ $proveedor->telefono ?? '-' }}</td>
                        <td class="p-3">{{ $proveedor->ciudad ?? '-' }}</td>
                        <td class="p-3">{{ $proveedor->email ?? '-' }}</td>
                        <td class="p-3">{{ $proveedor->entradas_count ?? 0 }}</td>
                        <td class="p-3 flex gap-2">
                            <a href="{{ route('proveedores.edit', $proveedor) }}" class="bg-yellow-500 text-white px-3 py-1 rounded">Editar</a>
                            <form action="{{ route('proveedores.destroy', $proveedor) }}" method="POST" onsubmit="return confirm('Eliminar proveedor?')">
                                @csrf
                                @method('DELETE')
                                <button class="bg-red-600 text-white px-3 py-1 rounded">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="p-3 text-center">No hay proveedores registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
