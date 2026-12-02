<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Gestor de Gastos')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])
</head>

<body class="min-h-screen bg-[#F9FAFB] text-gray-800 flex flex-col lg:flex-row" style="font-family: 'Outfit', sans-serif;">

    <div id="sidebar-overlay" onclick="toggleSidebar()" class="fixed inset-0 z-30 bg-gray-900/50 hidden lg:hidden">
    </div>
    <aside id="sidebar"
        class="fixed inset-y-0 left-0 z-40 w-72 bg-white border-r border-gray-200 -translate-x-full transition-transform duration-200 ease-in-out lg:static lg:translate-x-0 lg:min-h-screen flex flex-col">
        <!-- Logo -->
        <div class="h-16 px-6 flex items-center justify-between border-b border-gray-100">
            <a href="{{ route('gastos.index') }}" class="flex items-center gap-3">
                <img src="{{ asset('Plantilla/images/logo/logo.svg') }}" alt="Logo" class="h-8 w-auto"
                    onerror="this.style.display='none'; document.getElementById('logo-fallback').classList.remove('hidden');">
                <div id="logo-fallback" class="hidden flex items-center gap-2.5">
                    <span
                        class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#465FFF] text-white font-bold text-lg">
                        G
                    </span>
                    <span class="text-xl font-bold tracking-tight text-gray-900">GestorGastos</span>
                </div>
            </a>

            <button type="button" onclick="toggleSidebar()" class="lg:hidden text-gray-500 hover:text-gray-700 p-1"
                aria-label="Cerrar menú">
                ✕
            </button>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-6 overflow-y-auto">
            <div>
                <p class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-gray-400">
                    Menú Principal
                </p>
                <ul class="space-y-1.5">
                    <li>
                        <a href="{{ route('gastos.index') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors {{ request()->routeIs('gastos.index', 'gastos.show', 'gastos.edit') ? 'bg-[#ECF3FF] text-[#465FFF] font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                            Mis Gastos
                        </a>
                    </li>

                    <li>
                        <a href="{{ route('gastos.create') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors {{ request()->routeIs('gastos.create') ? 'bg-[#ECF3FF] text-[#465FFF] font-medium' : 'text-gray-700 hover:bg-gray-100' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            Registrar Gasto
                        </a>
                    </li>
                </ul>
            </div>

            <div>
                <p class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-gray-400">
                    Cuenta
                </p>
                @auth
                    <form method="POST" action="/logout">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-red-600 hover:bg-red-50 transition-colors text-left cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            Cerrar sesión
                        </button>
                    </form>
                @else
                    <ul class="space-y-1.5">
                        <li>
                            <a href="/login"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-700 hover:bg-gray-100">
                                Iniciar sesión
                            </a>
                        </li>
                        <li>
                            <a href="/register"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-700 hover:bg-gray-100">
                                Registrarse
                            </a>
                        </li>
                    </ul>
                @endauth
            </div>
        </nav>
    </aside>

    <!-- Contenedor principal si hay errores corregir aqui -->
    <div class="flex-1 flex flex-col min-w-0 w-full lg:w-auto">
        <header
            class="sticky top-0 z-20 h-16 bg-white border-b border-gray-200 px-4 sm:px-6 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button type="button" onclick="toggleSidebar()"
                    class="lg:hidden p-2 rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-100"
                    aria-label="Abrir menú">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <span class="text-sm font-medium text-gray-500 hidden sm:inline">
                    Panel de Administración — Gestor de Gastos
                </span>
            </div>

            <div class="relative flex items-center gap-3">
                @auth
                    <button type="button" onclick="toggleUserMenu()"
                        class="flex items-center gap-3 rounded-full py-1 pl-1 pr-3 hover:bg-gray-100 transition-colors cursor-pointer">
                        <img src="{{ asset('Plantilla/images/user/owner.jpg') }}" alt="Avatar"
                            class="h-9 w-9 rounded-full object-cover border border-gray-200"
                            onerror="this.style.display='none'; document.getElementById('avatar-fallback').classList.remove('hidden');">
                        <span id="avatar-fallback"
                            class="hidden h-9 w-9 rounded-full bg-[#465FFF] text-white flex items-center justify-center text-sm font-semibold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span class="text-sm font-medium text-gray-700 hidden sm:block">
                            {{ auth()->user()->name }}
                        </span>
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div id="user-menu"
                        class="hidden absolute right-0 top-12 w-56 rounded-xl bg-white border border-gray-200 shadow-lg py-2 z-50">
                        <div class="px-4 py-2 border-b border-gray-100">
                            <p class="text-sm font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                        </div>
                        <form method="POST" action="/logout">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors cursor-pointer">
                                Cerrar sesión
                            </button>
                        </form>
                    </div>
                @else
                    <a href="/login" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-[#465FFF]">
                        Iniciar sesión
                    </a>
                    <a href="/register"
                        class="px-4 py-2 text-sm font-medium text-white bg-[#465FFF] hover:bg-[#3641F5] rounded-lg">
                        Registrarse
                    </a>
                @endauth
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
            @if (session('success'))
                <div
                    class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            @yield('contenido')
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        function toggleUserMenu() {
            document.getElementById('user-menu')?.classList.toggle('hidden');
        }
    </script>
</body>

</html>