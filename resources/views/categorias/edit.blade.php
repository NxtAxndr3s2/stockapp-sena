@extends('layouts.app')

@section('title', 'Editar categoría')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Editar categoría</h1>

    <form action="{{ route('categorias.update', $categoria) }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-medium">Nombre</label>
            <input type="text" name="nombre" value="{{ old('nombre', $categoria->nombre) }}" class="w-full border rounded p-2">
        </div>

        <div>
            <label class="block font-medium">Descripción</label>
            <textarea name="descripcion" class="w-full border rounded p-2">{{ old('descripcion', $categoria->descripcion) }}</textarea>
        </div>

        <div class="flex gap-3">
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Actualizar</button>
            <a href="{{ route('categorias.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Cancelar</a>
        </div>
    </form>
@endsection