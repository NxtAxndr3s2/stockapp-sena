@extends('layouts.app')

@section('title', 'Categorías')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Categorías</h1>
        <a href="{{ route('categorias.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">
            Nueva categoría
        </a>
    </div>

    <div class="bg-white shadow rounded overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Nombre</th>
                    <th class="p-3 text-left">Descripción</th>
                    <th class="p-3 text-left">Subcategorías</th>
                    <th class="p-3 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categorias as $categoria)
                    <tr class="border-t">
                        <td class="p-3">{{ $categoria->id }}</td>
                        <td class="p-3">{{ $categoria->nombre }}</td>
                        <td class="p-3">{{ $categoria->descripcion }}</td>
                        <td class="p-3">{{ $categoria->subcategorias_count ?? 0 }}</td>
                        <td class="p-3 flex gap-2">
                            <a href="{{ route('categorias.edit', $categoria) }}" class="bg-yellow-500 text-white px-3 py-1 rounded">
                                Editar
                            </a>
                            <form action="{{ route('categorias.destroy', $categoria) }}" method="POST" onsubmit="return confirm('¿Eliminar categoría?')">
                                @csrf
                                @method('DELETE')
                                <button class="bg-red-600 text-white px-3 py-1 rounded">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-3 text-center">No hay categorías registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection