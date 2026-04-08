@extends('layouts.app')

@section('title', 'Editar cliente')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Editar cliente</h1>

    <form action="{{ route('clientes.update', $cliente) }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-medium">Nombre</label>
                <input type="text" name="nombre" value="{{ old('nombre', $cliente->nombre) }}" class="w-full border rounded p-2" required>
            </div>
            <div>
                <label class="block font-medium">Tipo de documento</label>
                <select name="tipo_documento" class="w-full border rounded p-2" required>
                    <option value="CC" {{ old('tipo_documento', $cliente->tipo_documento) === 'CC' ? 'selected' : '' }}>CC</option>
                    <option value="CE" {{ old('tipo_documento', $cliente->tipo_documento) === 'CE' ? 'selected' : '' }}>CE</option>
                    <option value="NIT" {{ old('tipo_documento', $cliente->tipo_documento) === 'NIT' ? 'selected' : '' }}>NIT</option>
                    <option value="PASAPORTE" {{ old('tipo_documento', $cliente->tipo_documento) === 'PASAPORTE' ? 'selected' : '' }}>PASAPORTE</option>
                </select>
            </div>
            <div>
                <label class="block font-medium">Documento</label>
                <input type="text" name="documento" value="{{ old('documento', $cliente->documento) }}" class="w-full border rounded p-2" required>
            </div>
            <div>
                <label class="block font-medium">Telefono</label>
                <input type="text" name="telefono" value="{{ old('telefono', $cliente->telefono) }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-medium">Ciudad</label>
                <input type="text" name="ciudad" value="{{ old('ciudad', $cliente->ciudad) }}" class="w-full border rounded p-2">
            </div>
            <div>
                <label class="block font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email', $cliente->email) }}" class="w-full border rounded p-2">
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Actualizar</button>
            <a href="{{ route('clientes.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Cancelar</a>
        </div>
    </form>
@endsection