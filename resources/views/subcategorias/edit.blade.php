@extends('layouts.app')

@section('title', 'Editar subcategoría')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Editar subcategoría</h1>

    <form action="{{ route('subcategorias.update', $subcategoria) }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-medium">Nombre</label>
            <input type="text" name="nombre" value="{{ old('nombre', $subcategoria->nombre) }}" class="w-full border rounded p-2">
        </div>

        <div>
            <label class="block font-medium">Descripción</label>
            <textarea name="descripcion" class="w-full border rounded p-2">{{ old('descripcion', $subcategoria->descripcion) }}</textarea>
        </div>

        <div>
            <label class="block font-medium">Categoría</label>
            <select name="categoria_id" class="w-full border rounded p-2">
                <option value="">Seleccione una categoría</option>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}" {{ old('categoria_id', $subcategoria->categoria_id) == $categoria->id ? 'selected' : '' }}>
                        {{ $categoria->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-3">
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Actualizar</button>
            <a href="{{ route('subcategorias.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Cancelar</a>
        </div>
    </form>
@endsection