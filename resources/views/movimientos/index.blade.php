@extends('layouts.app')

@section('title', 'Auditoria de movimientos')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Auditoria de movimientos de inventario</h1>

    <form method="GET" action="{{ route('movimientos.index') }}" class="bg-white p-4 rounded shadow mb-4 flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-sm font-medium">Tipo</label>
            <select name="tipo" class="border rounded p-2">
                <option value="">Todos</option>
                <option value="entrada" {{ request('tipo') === 'entrada' ? 'selected' : '' }}>Entradas</option>
                <option value="salida" {{ request('tipo') === 'salida' ? 'selected' : '' }}>Salidas</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium">Producto</label>
            <select name="producto_id" class="border rounded p-2">
                <option value="">Todos</option>
                @foreach($productos as $prod)
                    <option value="{{ $prod->id }}" {{ (string) request('producto_id') === (string) $prod->id ? 'selected' : '' }}>
                        {{ $prod->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium">Desde</label>
            <input type="date" name="desde" value="{{ request('desde') }}" class="border rounded p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">Hasta</label>
            <input type="date" name="hasta" value="{{ request('hasta') }}" class="border rounded p-2">
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Filtrar</button>
        <a href="{{ route('movimientos.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Limpiar</a>
    </form>

    <div class="bg-white shadow rounded overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-200">
                <tr>
                    <th class="p-3 text-left">Fecha y hora</th>
                    <th class="p-3 text-left">Tipo</th>
                    <th class="p-3 text-left">Producto</th>
                    <th class="p-3 text-left">Cantidad</th>
                    <th class="p-3 text-left">Stock antes</th>
                    <th class="p-3 text-left">Stock despues</th>
                    <th class="p-3 text-left">Referencia</th>
                    <th class="p-3 text-left">Usuario</th>
                    <th class="p-3 text-left">Detalle</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movimientos as $mov)
                    <tr class="border-t {{ $mov->tipo === 'entrada' ? 'bg-green-50' : 'bg-red-50' }}">
                        <td class="p-3">{{ $mov->created_at->format('d/m/Y H:i') }}</td>
                        <td class="p-3 font-semibold">{{ strtoupper($mov->tipo) }}</td>
                        <td class="p-3">{{ $mov->producto->nombre ?? '-' }}</td>
                        <td class="p-3">{{ $mov->tipo === 'entrada' ? '+' : '-' }}{{ $mov->cantidad }}</td>
                        <td class="p-3">{{ $mov->stock_antes }}</td>
                        <td class="p-3 font-semibold">{{ $mov->stock_despues }}</td>
                        <td class="p-3">{{ ucfirst($mov->referencia_tipo) }} #{{ $mov->referencia_id }}</td>
                        <td class="p-3">{{ $mov->user->name ?? '-' }}</td>
                        <td class="p-3">
                            <a href="{{ route('movimientos.show', $mov) }}" class="bg-slate-600 text-white px-3 py-1 rounded">Ver</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="p-3 text-center">No hay movimientos con los filtros aplicados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $movimientos->withQueryString()->links() }}
    </div>
@endsection