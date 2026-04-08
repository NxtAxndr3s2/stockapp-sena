@extends('layouts.app')

@section('title', 'Crear proveedor')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Crear proveedor</h1>

    <form action="{{ route('proveedores.store') }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
        @csrf

        <div>
            <label class="block font-medium">Nombre</label>
            <input type="text" name="nombre" value="{{ old('nombre') }}" class="w-full border rounded p-2" required>
        </div>

        <div>
            <label class="block font-medium">NIT</label>
            <input type="text" name="nit" value="{{ old('nit') }}" class="w-full border rounded p-2" required>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block font-medium">Telefono</label>
                <input type="text" name="telefono" value="{{ old('telefono') }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-medium">Ciudad</label>
                <input type="text" name="ciudad" value="{{ old('ciudad') }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded p-2">
            </div>
        </div>

        <div class="flex gap-3">
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Guardar</button>
            <a href="{{ route('proveedores.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Cancelar</a>
        </div>
    </form>
@endsection
