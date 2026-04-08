@extends('layouts.app')

@section('title', 'Registrar entrada')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Registrar entrada de mercancia</h1>

    <form action="{{ route('entradas.store') }}" method="POST" class="bg-white p-6 rounded shadow space-y-4">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-medium">Proveedor</label>
                <select name="proveedor_id" class="w-full border rounded p-2" required>
                    <option value="">Seleccione</option>
                    @foreach($proveedores as $prov)
                        <option value="{{ $prov->id }}" {{ old('proveedor_id') == $prov->id ? 'selected' : '' }}>
                            {{ $prov->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-medium">Fecha</label>
                <input type="date" name="fecha" value="{{ old('fecha', date('Y-m-d')) }}" class="w-full border rounded p-2" required>
            </div>
        </div>

        <div>
            <label class="block font-medium">Observaciones</label>
            <textarea name="observaciones" class="w-full border rounded p-2">{{ old('observaciones') }}</textarea>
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

        <button type="button" onclick="agregarFila()" class="bg-slate-600 text-white px-3 py-2 rounded">+ Agregar producto</button>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Guardar entrada</button>
            <a href="{{ route('entradas.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Cancelar</a>
        </div>
    </form>

    <script>
        const productos = @json($productos);
        const preseleccionado = @json($productoPreseleccionadoId ?? null);
        let contador = 0;

        function agregarFila(productoId = null) {
            const i = contador++;
            const opciones = productos
                .map(p => {
                    const selected = productoId && Number(productoId) === Number(p.id) ? 'selected' : '';
                    return `<option value='${p.id}' ${selected}>${p.nombre} (${p.referencia}) - Stock: ${p.stock_actual}</option>`;
                })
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

        agregarFila(preseleccionado);
    </script>
@endsection