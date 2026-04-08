<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        @hasSection('title')
            @yield('title') | Inventario Pro
        @else
            Inventario Pro
        @endif
    </title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { font-family: 'Figtree', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .bg-pattern-inventory {
            background-color: #00a23d;
            background-image: url("https://www.transparenttextures.com/patterns/cubes.png");
        }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900">
    @auth
        <div class="bg-gray-900 text-white text-[11px] py-2 px-4 flex justify-between items-center tracking-wide">
            <span class="flex items-center gap-2">
                <svg class="w-3 h-3 text-[#ffc915]" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path></svg>
                SOPORTE TECNICO: (601) 123 4567 - EXT 102
            </span>
            <div class="space-x-4 hidden md:flex items-center">
                <a href="{{ route('reportes.inventario') }}" class="hover:text-[#ffc915] transition">Manual de usuario</a>
                <span class="w-px h-3 bg-gray-700"></span>
                <span class="font-bold text-[#ffc915]">SEDE: BODEGA CENTRAL</span>
            </div>
        </div>

        <header class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-6">
                    <a href="{{ route('dashboard') }}" class="text-3xl font-black text-[#00a23d] tracking-tighter flex items-center gap-2 leading-none">
                        <div class="bg-[#00a23d] text-white p-1 rounded">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                        INVENTARIO
                    </a>
                </div>

                <div class="flex-1 max-w-2xl hidden lg:block">
                    <form action="{{ route('productos.index') }}" method="GET" class="relative group">
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar por nombre, SKU o codigo de barras..." class="w-full bg-gray-100 border-none rounded-lg py-2.5 pl-12 pr-4 text-sm focus:ring-2 focus:ring-[#00a23d] outline-none transition-all">
                        <svg class="w-5 h-5 text-gray-400 absolute left-4 top-2.5 group-focus-within:text-[#00a23d]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </form>
                </div>

                <div class="flex items-center gap-4">
                    <a href="{{ route('movimientos.index') }}" class="p-2 text-gray-500 hover:bg-gray-100 rounded-full relative">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        <span class="absolute top-1 right-1 bg-red-500 w-2 h-2 rounded-full border border-white"></span>
                    </a>
                    <div class="h-8 w-px bg-gray-200"></div>

                    <div class="flex items-center gap-3 hover:bg-gray-50 p-1 rounded-lg transition">
                        <div class="text-right hidden sm:block leading-tight">
                            <p class="text-xs font-bold text-gray-900">{{ auth()->user()->name }}</p>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-[10px] text-red-600 font-bold hover:underline">Cerrar sesion</button>
                            </form>
                        </div>
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=00a23d&color=fff" class="w-9 h-9 rounded-full border border-gray-200" alt="Avatar">
                    </div>
                </div>
            </div>
        </header>

        <nav class="bg-[#00a23d] text-white shadow-md">
            <div class="max-w-7xl mx-auto px-4 flex items-center h-12 overflow-x-auto no-scrollbar gap-8 text-sm font-bold uppercase tracking-wider">
                <a href="{{ route('dashboard') }}" class="border-b-4 {{ request()->routeIs('dashboard') ? 'border-[#ffc915]' : 'border-transparent hover:border-white' }} h-full flex items-center px-2">Dashboard</a>
                <a href="{{ route('productos.index') }}" class="border-b-4 {{ request()->routeIs('productos.*') ? 'border-[#ffc915]' : 'border-transparent hover:border-white' }} h-full flex items-center px-2 transition-all">Productos</a>
                <a href="{{ route('categorias.index') }}" class="border-b-4 {{ request()->routeIs('categorias.*') ? 'border-[#ffc915]' : 'border-transparent hover:border-white' }} h-full flex items-center px-2 transition-all">Categorias</a>
                <a href="{{ route('subcategorias.index') }}" class="border-b-4 {{ request()->routeIs('subcategorias.*') ? 'border-[#ffc915]' : 'border-transparent hover:border-white' }} h-full flex items-center px-2 transition-all">Subcategorias</a>
                <a href="{{ route('entradas.index') }}" class="border-b-4 {{ request()->routeIs('entradas.*') ? 'border-[#ffc915]' : 'border-transparent hover:border-white' }} h-full flex items-center px-2 transition-all">Entradas</a>
                <a href="{{ route('salidas.index') }}" class="border-b-4 {{ request()->routeIs('salidas.*') ? 'border-[#ffc915]' : 'border-transparent hover:border-white' }} h-full flex items-center px-2 transition-all">Salidas</a>
                <a href="{{ route('carrito.index') }}" class="border-b-4 {{ request()->routeIs('carrito.*') ? 'border-[#ffc915]' : 'border-transparent hover:border-white' }} h-full flex items-center px-2 transition-all">Carrito</a>
                <a href="{{ route('proveedores.index') }}" class="border-b-4 {{ request()->routeIs('proveedores.*') ? 'border-[#ffc915]' : 'border-transparent hover:border-white' }} h-full flex items-center px-2 transition-all">Proveedores</a>
                <a href="{{ route('clientes.index') }}" class="border-b-4 {{ request()->routeIs('clientes.*') ? 'border-[#ffc915]' : 'border-transparent hover:border-white' }} h-full flex items-center px-2 transition-all">Clientes</a>
                <a href="{{ route('facturas.index') }}" class="border-b-4 {{ request()->routeIs('facturas.*') ? 'border-[#ffc915]' : 'border-transparent hover:border-white' }} h-full flex items-center px-2 transition-all">Facturas</a>
                <a href="{{ route('movimientos.index') }}" class="border-b-4 {{ request()->routeIs('movimientos.*') ? 'border-[#ffc915]' : 'border-transparent hover:border-white' }} h-full flex items-center px-2 transition-all">Auditoria</a>
                <a href="{{ route('reportes.inventario') }}" class="border-b-4 {{ request()->routeIs('reportes.*') ? 'border-[#ffc915]' : 'border-transparent hover:border-white' }} h-full flex items-center px-2 transition-all">Reportes</a>
            </div>
        </nav>
    @endauth

    <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-6">
        @if(session('success'))
            <div class="bg-green-100 text-green-800 border border-green-200 rounded-xl p-4">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 text-red-800 border border-red-200 rounded-xl p-4">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-800 border border-red-200 rounded-xl p-4">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @hasSection('content')
            @yield('content')
        @else
            {{ $slot ?? '' }}
        @endif
    </main>

    <footer class="bg-gray-900 text-gray-400 py-12 mt-20">
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-8 text-center md:text-left">
            <div>
                <h4 class="text-white font-bold mb-4 italic text-xl tracking-tighter uppercase">Inventario Pro</h4>
                <p class="text-sm leading-relaxed">Software de gestion integral para el control de activos y optimizacion de recursos corporativos.</p>
            </div>
            <div class="flex flex-col gap-2">
                <h4 class="text-white font-bold mb-2">Navegacion</h4>
                <a href="{{ route('dashboard') }}" class="hover:text-[#ffc915] text-sm">Panel principal</a>
                <a href="{{ route('reportes.inventario') }}" class="hover:text-[#ffc915] text-sm">Reportes de stock</a>
                <a href="{{ route('movimientos.index') }}" class="hover:text-[#ffc915] text-sm">Auditoria</a>
            </div>
            <div>
                <h4 class="text-white font-bold mb-4 text-xs uppercase tracking-widest">Soporte corporativo</h4>
                <p class="text-xs text-gray-500">Horario de atencion: L-V 8:00 AM - 6:00 PM</p>
                <p class="text-xs text-gray-500">Email: soporte@inventariopro.local</p>
            </div>
        </div>
        <div class="max-w-7xl mx-auto px-4 border-t border-gray-800 mt-10 pt-6 text-[10px] text-center uppercase tracking-widest font-medium">
            &copy; {{ date('Y') }} Administracion de Inventarios - Todos los derechos reservados.
        </div>
    </footer>
</body>
</html>
