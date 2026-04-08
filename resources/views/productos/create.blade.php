@extends('layouts.app')

@section('title', 'Crear producto')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Crear producto</h1>

    <form action="{{ route('productos.store') }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
        @csrf

        <div>
            <label class="block font-medium">Nombre</label>
            <input type="text" name="nombre" value="{{ old('nombre') }}" class="w-full border rounded p-2" required>
        </div>

        <div>
            <label class="block font-medium">Referencia</label>
            <input type="text" name="referencia" value="{{ old('referencia') }}" class="w-full border rounded p-2" required>
        </div>

        <div>
            <label class="block font-medium">Subcategoria</label>
            <select name="subcategoria_id" class="w-full border rounded p-2" required>
                <option value="">Seleccione una subcategoria</option>
                @foreach($subcategorias as $subcategoria)
                    <option value="{{ $subcategoria->id }}" {{ old('subcategoria_id') == $subcategoria->id ? 'selected' : '' }}>
                        {{ $subcategoria->categoria->nombre ?? 'Sin categoria' }} / {{ $subcategoria->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block font-medium">Stock minimo</label>
                <input type="number" min="0" name="stock_minimo" value="{{ old('stock_minimo', 5) }}" class="w-full border rounded p-2" required>
            </div>
            <div>
                <label class="block font-medium">Precio compra</label>
                <input type="number" min="0" step="0.01" name="precio_compra" value="{{ old('precio_compra', 0) }}" class="w-full border rounded p-2" required>
            </div>
            <div>
                <label class="block font-medium">Precio venta</label>
                <input type="number" min="0" step="0.01" name="precio_venta" value="{{ old('precio_venta', 0) }}" class="w-full border rounded p-2" required>
            </div>
        </div>

        <div class="flex gap-3">
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Guardar</button>
            <a href="{{ route('productos.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Cancelar</a>
        </div>
    </form>
@endsection
