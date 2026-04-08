@extends('layouts.app')

@section('title', 'Subcategorías')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Subcategorías</h1>
        <a href="{{ route('subcategorias.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">
            Nueva subcategoría
        </a>
    </div>

    <div class="bg-white shadow rounded overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3 text-left">ID</th>
                    <th class="p-3 text-left">Nombre</th>
                    <th class="p-3 text-left">Descripción</th>
                    <th class="p-3 text-left">Categoría</th>
                    <th class="p-3 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subcategorias as $subcategoria)
                    <tr class="border-t">
                        <td class="p-3">{{ $subcategoria->id }}</td>
                        <td class="p-3">{{ $subcategoria->nombre }}</td>
                        <td class="p-3">{{ $subcategoria->descripcion }}</td>
                        <td class="p-3">{{ $subcategoria->categoria->nombre ?? 'Sin categoría' }}</td>
                        <td class="p-3 flex gap-2">
                            <a href="{{ route('subcategorias.edit', $subcategoria) }}" class="bg-yellow-500 text-white px-3 py-1 rounded">
                                Editar
                            </a>

                            <form action="{{ route('subcategorias.destroy', $subcategoria) }}" method="POST" onsubmit="return confirm('¿Eliminar subcategoría?')">
                                @csrf
                                @method('DELETE')
                                <button class="bg-red-600 text-white px-3 py-1 rounded">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-3 text-center">No hay subcategorías registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection