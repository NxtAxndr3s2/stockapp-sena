@extends('layouts.app')

@section('title', 'Crear subcategoria')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Crear subcategoria</h1>

    <form action="{{ route('subcategorias.store') }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
        @csrf

        <div>
            <label class="block font-medium">Nombre</label>
            <input type="text" name="nombre" value="{{ old('nombre') }}" class="w-full border rounded p-2">
        </div>

        <div>
            <label class="block font-medium">Descripcion</label>
            <textarea name="descripcion" class="w-full border rounded p-2">{{ old('descripcion') }}</textarea>
        </div>

        <div>
            <label class="block font-medium">Categoria</label>
            <select name="categoria_id" class="w-full border rounded p-2" required>
                <option value="">Seleccione una categoria</option>
                @foreach($categorias as $categoria)
                    <option value="{{ $categoria->id }}" {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                        {{ $categoria->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-3">
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Guardar</button>
            <a href="{{ route('subcategorias.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Cancelar</a>
        </div>
    </form>
@endsection
