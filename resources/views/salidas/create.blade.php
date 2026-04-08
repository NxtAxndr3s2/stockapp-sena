@extends('layouts.app')

@section('title', 'Registrar salida')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Registrar salida</h1>

    @if($clientes->isEmpty())
        <div class="bg-yellow-100 text-yellow-800 p-3 rounded mb-4">
            Debes registrar al menos un cliente antes de generar salidas.
            <a href="{{ route('clientes.create') }}" class="underline font-semibold">Crear cliente</a>
        </div>
    @endif

    @if($productos->isEmpty())
        <div class="bg-yellow-100 text-yellow-800 p-3 rounded mb-4">
            No hay productos activos con stock disponible para registrar salidas.
        </div>
    @endif

    <form action="{{ route('salidas.store') }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block font-medium">Fecha</label>
                <input type="date" name="fecha" value="{{ old('fecha', date('Y-m-d')) }}" class="w-full border rounded p-2" required>
            </div>
            <div>
                <label class="block font-medium">Cliente</label>
                <select name="cliente_id" class="w-full border rounded p-2" required>
                    <option value="">Seleccione un cliente</option>
                    @foreach($clientes as $cliente)
                        <option value="{{ $cliente->id }}" {{ old('cliente_id') == $cliente->id ? 'selected' : '' }}>
                            {{ $cliente->nombre }} ({{ $cliente->tipo_documento }} {{ $cliente->documento }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-medium">Observaciones</label>
                <input type="text" name="observaciones" value="{{ old('observaciones') }}" class="w-full border rounded p-2">
            </div>
        </div>

        <h3 class="text-xl font-semibold">Productos</h3>

        <div class="overflow-x-auto">
            <table class="w-full" id="tabla-productos">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-3 text-left">Producto</th>
                        <th class="p-3 text-left">Cantidad</th>
                        <th class="p-3 text-left">Precio unitario</th>
                        <th class="p-3 text-left"></th>
                    </tr>
                </thead>
                <tbody id="filas-productos"></tbody>
            </table>
        </div>

        <button type="button" onclick="agregarFila()" class="bg-slate-600 text-white px-3 py-2 rounded" {{ $productos->isEmpty() || $clientes->isEmpty() ? 'disabled' : '' }}>
            + Agregar producto
        </button>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded" {{ $productos->isEmpty() || $clientes->isEmpty() ? 'disabled' : '' }}>Guardar salida</button>
            <a href="{{ route('salidas.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Cancelar</a>
        </div>
    </form>

    <script>
        const productos = @json($productos);
        let contador = 0;

        function agregarFila() {
            if (!productos.length) {
                return;
            }

            const i = contador++;
            const opciones = productos
                .map(p => `<option value='${p.id}'>${p.nombre} (${p.referencia}) - Stock: ${p.stock_actual}</option>`)
                .join('');

            const fila = `
                <tr id='fila-${i}' class='border-t'>
                    <td class='p-3'>
                        <select name='productos[${i}][id]' class='w-full border rounded p-2' required>
                            <option value=''>Seleccione</option>
                            ${opciones}
                        </select>
                    </td>
                    <td class='p-3'>
                        <input type='number' name='productos[${i}][cantidad]' min='1' value='1' class='w-full border rounded p-2' required>
                    </td>
                    <td class='p-3'>
                        <input type='number' name='productos[${i}][precio]' min='0' step='0.01' class='w-full border rounded p-2' required>
                    </td>
                    <td class='p-3'>
                        <button type='button' onclick='document.getElementById("fila-${i}").remove()' class='bg-red-600 text-white px-3 py-1 rounded'>X</button>
                    </td>
                </tr>`;

            document.getElementById('filas-productos').insertAdjacentHTML('beforeend', fila);
        }

        if (productos.length && {{ $clientes->isEmpty() ? 'false' : 'true' }}) {
            agregarFila();
        }
    </script>
@endsection