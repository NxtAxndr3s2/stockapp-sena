@extends('layouts.app')

@section('title', 'Detalle de movimiento')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Movimiento #{{ $movimiento->id }}</h1>
        <a href="{{ route('movimientos.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Volver</a>
    </div>

    <div class="bg-white p-6 rounded shadow grid grid-cols-1 md:grid-cols-2 gap-4">
        <p><strong>Fecha:</strong> {{ $movimiento->created_at->format('d/m/Y H:i:s') }}</p>
        <p><strong>Tipo:</strong> {{ strtoupper($movimiento->tipo) }}</p>
        <p><strong>Producto:</strong> {{ $movimiento->producto->nombre ?? '-' }}</p>
        <p><strong>Cantidad:</strong> {{ $movimiento->cantidad }}</p>
        <p><strong>Stock antes:</strong> {{ $movimiento->stock_antes }}</p>
        <p><strong>Stock despues:</strong> {{ $movimiento->stock_despues }}</p>
        <p><strong>Referencia:</strong> {{ ucfirst($movimiento->referencia_tipo) }} #{{ $movimiento->referencia_id }}</p>
        <p><strong>Usuario:</strong> {{ $movimiento->user->name ?? '-' }}</p>
    </div>
@endsection