@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
    @php
        $totalProductos = \App\Models\Producto::count();
        $stockCritico = \App\Models\Producto::stockCritico()->count();
        $productosCriticos = \App\Models\Producto::stockCritico()
            ->orderBy('stock_actual')
            ->orderBy('nombre')
            ->get();
        $totalEntradas = \App\Models\Entrada::count();
        $totalSalidas = \App\Models\Salida::count();
        $ultimosMov = \App\Models\Movimiento::with(['producto', 'user'])->orderByDesc('created_at')->take(5)->get();
    @endphp

    <div class="rounded-2xl overflow-hidden shadow-xl bg-pattern-inventory relative h-64 md:h-80 flex items-center px-8 md:px-20">
        <div class="relative z-10 text-white max-w-2xl">
            <span class="bg-[#ffc915] text-gray-900 px-3 py-1 rounded text-xs font-black uppercase mb-4 inline-block transform -rotate-2 shadow-sm">Modulo Activo</span>
            <h1 class="text-4xl md:text-6xl font-black italic tracking-tighter mb-4 leading-none">
                CONTROL DE <br> INVENTARIO
            </h1>
            <p class="text-sm md:text-lg font-medium opacity-90 mb-8 max-w-lg">
                Gestiona existencias, genera reportes y controla tus proveedores desde una interfaz centralizada.
            </p>
            <div class="flex gap-4">
                <a href="{{ route('entradas.create') }}" class="bg-white text-[#00a23d] px-6 py-3 rounded-lg font-bold text-sm uppercase shadow-lg hover:bg-gray-100 transition transform hover:scale-105">Nueva Entrada</a>
                <a href="{{ route('movimientos.index') }}" class="bg-gray-900 text-white px-6 py-3 rounded-lg font-bold text-sm uppercase shadow-lg hover:bg-black transition transform hover:scale-105">Ver Auditoria</a>
            </div>
        </div>
        <div class="absolute right-0 top-0 h-full w-1/3 bg-gradient-to-l from-white/10 to-transparent flex items-center justify-end pr-10">
            <svg class="w-48 h-48 text-white/20" fill="currentColor" viewBox="0 0 24 24"><path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
        </div>
    </div>

    <div class="mb-4 flex justify-between items-end border-b border-gray-300 pb-2">
        <h3 class="text-2xl font-bold text-gray-800 relative inline-block mt-8">
            Accesos Directos
            <span class="absolute -bottom-[3px] left-0 w-3/4 h-1 bg-[#00a23d]"></span>
        </h3>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4 lg:gap-6 text-center">
        <a href="{{ route('productos.index') }}" class="group flex flex-col items-center">
            <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full border-[3px] border-[#00a23d] flex items-center justify-center bg-white group-hover:bg-[#eafaf1] transition-all duration-300 shadow-sm group-hover:shadow-md mb-3">
                <svg class="w-10 h-10 text-[#00a23d]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            </div>
            <span class="text-sm font-bold text-gray-700 group-hover:text-[#00a23d]">Productos</span>
        </a>
        <a href="{{ route('entradas.index') }}" class="group flex flex-col items-center">
            <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full border-[3px] border-[#00a23d] flex items-center justify-center bg-white group-hover:bg-[#eafaf1] transition-all duration-300 shadow-sm group-hover:shadow-md mb-3">
                <svg class="w-10 h-10 text-[#00a23d]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
            </div>
            <span class="text-sm font-bold text-gray-700 group-hover:text-[#00a23d]">Entradas</span>
        </a>
        <a href="{{ route('salidas.index') }}" class="group flex flex-col items-center">
            <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full border-[3px] border-[#00a23d] flex items-center justify-center bg-white group-hover:bg-[#eafaf1] transition-all duration-300 shadow-sm group-hover:shadow-md mb-3">
                <svg class="w-10 h-10 text-[#00a23d]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 17l-5-5m0 0l5-5m-5 5h12"></path></svg>
            </div>
            <span class="text-sm font-bold text-gray-700 group-hover:text-[#00a23d]">Salidas</span>
        </a>
        <a href="{{ route('proveedores.index') }}" class="group flex flex-col items-center">
            <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full border-[3px] border-[#00a23d] flex items-center justify-center bg-white group-hover:bg-[#eafaf1] transition-all duration-300 shadow-sm group-hover:shadow-md mb-3">
                <svg class="w-10 h-10 text-[#00a23d]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"></path></svg>
            </div>
            <span class="text-sm font-bold text-gray-700 group-hover:text-[#00a23d]">Proveedores</span>
        </a>
        <a href="{{ route('clientes.index') }}" class="group flex flex-col items-center">
            <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full border-[3px] border-[#00a23d] flex items-center justify-center bg-white group-hover:bg-[#eafaf1] transition-all duration-300 shadow-sm group-hover:shadow-md mb-3">
                <svg class="w-10 h-10 text-[#00a23d]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M7 20H2v-2a3 3 0 015.356-1.857"></path></svg>
            </div>
            <span class="text-sm font-bold text-gray-700 group-hover:text-[#00a23d]">Clientes</span>
        </a>
        <a href="{{ route('facturas.index') }}" class="group flex flex-col items-center">
            <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full border-[3px] border-[#00a23d] flex items-center justify-center bg-white group-hover:bg-[#eafaf1] transition-all duration-300 shadow-sm group-hover:shadow-md mb-3">
                <svg class="w-10 h-10 text-[#00a23d]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7"></path></svg>
            </div>
            <span class="text-sm font-bold text-gray-700 group-hover:text-[#00a23d]">Facturas</span>
        </a>
        <a href="{{ route('movimientos.index') }}" class="group flex flex-col items-center">
            <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full border-[3px] border-[#00a23d] flex items-center justify-center bg-white group-hover:bg-[#eafaf1] transition-all duration-300 shadow-sm group-hover:shadow-md mb-3">
                <svg class="w-10 h-10 text-[#00a23d]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 12l3-3 3 3 4-4"></path></svg>
            </div>
            <span class="text-sm font-bold text-gray-700 group-hover:text-[#00a23d]">Auditoria</span>
        </a>
    </div>

    <div class="flex justify-between items-end mt-12 mb-6 border-b border-gray-300 pb-2">
        <h3 class="text-2xl font-bold text-gray-800 relative inline-block">
            Resumen de Inventario
            <span class="absolute -bottom-[3px] left-0 w-1/2 h-1 bg-[#00a23d]"></span>
        </h3>
        <a href="{{ route('reportes.inventario') }}" class="text-[#00a23d] text-sm font-bold hover:underline mb-1">Ver reporte completo</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col relative overflow-hidden group hover:shadow-md transition">
            <div class="flex items-start justify-between mb-2">
                <div>
                    <p class="text-sm font-bold text-gray-500 uppercase tracking-wide">Total Productos</p>
                    <h4 class="text-4xl font-extrabold text-gray-900 mt-1">{{ number_format($totalProductos) }}</h4>
                </div>
                <div class="bg-[#eafaf1] p-3 rounded-full text-[#00a23d] group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4"></path></svg>
                </div>
            </div>
            <p class="text-xs text-gray-400 font-medium">Inventario general</p>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-[#00a23d]"></div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col relative overflow-hidden group hover:shadow-md transition">
            <div class="flex items-start justify-between mb-2">
                <div>
                    <p class="text-sm font-bold text-gray-500 uppercase tracking-wide">Entradas</p>
                    <h4 class="text-4xl font-extrabold text-blue-600 mt-1">{{ number_format($totalEntradas) }}</h4>
                </div>
                <div class="bg-blue-50 p-3 rounded-full text-blue-600 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8"></path></svg>
                </div>
            </div>
            <p class="text-xs text-gray-400 font-medium">Movimientos de entrada</p>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-blue-500"></div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col relative overflow-hidden group hover:shadow-md transition">
            <div class="flex items-start justify-between mb-2">
                <div>
                    <p class="text-sm font-bold text-gray-500 uppercase tracking-wide">Salidas</p>
                    <h4 class="text-4xl font-extrabold text-yellow-500 mt-1">{{ number_format($totalSalidas) }}</h4>
                </div>
                <div class="bg-yellow-50 p-3 rounded-full text-yellow-500 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5"></path></svg>
                </div>
            </div>
            <p class="text-xs text-gray-400 font-medium">Movimientos de salida</p>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-yellow-400"></div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex flex-col relative overflow-hidden group hover:shadow-md transition">
            <div class="flex items-start justify-between mb-2">
                <div>
                    <p class="text-sm font-bold text-gray-500 uppercase tracking-wide">Stock Bajo</p>
                    <h4 class="text-4xl font-extrabold text-red-600 mt-1">{{ number_format($stockCritico) }}</h4>
                </div>
                <div class="bg-red-50 p-3 rounded-full text-red-600 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01"></path></svg>
                </div>
            </div>
            <a href="{{ route('reportes.inventario') }}" class="text-xs text-red-500 font-bold hover:underline">Ver productos criticos</a>
            <div class="absolute bottom-0 left-0 w-full h-1 bg-red-600"></div>
        </div>
    </div>

    <div class="mt-12 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h4 class="text-lg font-bold text-gray-800">Alerta de stock critico</h4>
            <span class="text-sm font-semibold text-red-600">{{ $productosCriticos->count() }} productos</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-red-50">
                    <tr>
                        <th class="p-3 text-left">Producto</th>
                        <th class="p-3 text-left">Stock actual</th>
                        <th class="p-3 text-left">Stock minimo</th>
                        <th class="p-3 text-left">Accion</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productosCriticos as $productoCritico)
                        <tr class="border-t">
                            <td class="p-3 font-medium">{{ $productoCritico->nombre }}</td>
                            <td class="p-3 text-red-600 font-bold">{{ $productoCritico->stock_actual }}</td>
                            <td class="p-3">{{ $productoCritico->stock_minimo }}</td>
                            <td class="p-3">
                                <a href="{{ route('entradas.create', ['producto_id' => $productoCritico->id]) }}" class="inline-flex bg-[#00a23d] text-white px-3 py-1.5 rounded font-semibold hover:bg-green-700 transition">
                                    Registrar entrada
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-3 text-center text-gray-500">No hay productos en stock critico.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-12 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h4 class="text-lg font-bold text-gray-800">Ultimos 5 movimientos</h4>
            <a href="{{ route('movimientos.index') }}" class="text-sm text-[#00a23d] font-semibold hover:underline">Ver todos</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-3 text-left">Hora</th>
                        <th class="p-3 text-left">Tipo</th>
                        <th class="p-3 text-left">Producto</th>
                        <th class="p-3 text-left">Cantidad</th>
                        <th class="p-3 text-left">Usuario</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ultimosMov as $mov)
                        <tr class="border-t">
                            <td class="p-3">{{ $mov->created_at->diffForHumans() }}</td>
                            <td class="p-3">{{ strtoupper($mov->tipo) }}</td>
                            <td class="p-3">{{ $mov->producto->nombre ?? '-' }}</td>
                            <td class="p-3">{{ $mov->cantidad }}</td>
                            <td class="p-3">{{ $mov->user->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-3 text-center">No hay movimientos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
