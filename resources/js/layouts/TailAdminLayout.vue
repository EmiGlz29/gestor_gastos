<script setup>
import { ref, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const user = computed(() => page.props.auth?.user ?? null);
const flash = computed(() => page.props.flash ?? {});

const sidebarAbierto = ref(false);
const menuUsuarioAbierto = ref(false);
const logoError = ref(false);
const avatarError = ref(false);

const esRutaActual = (ruta) => {
    if (ruta === '/gastos') {
        return page.url === '/gastos' || (page.url.startsWith('/gastos') && !page.url.startsWith('/gastos/create'));
    }
    return page.url.startsWith(ruta);
};
</script>

<template>
    <div class="min-h-screen bg-[#F9FAFB] text-gray-800 flex" style="font-family: 'Outfit', sans-serif;">
        <!-- Fondo oscuro en móvil al abrir sidebar -->
        <div v-if="sidebarAbierto" @click="sidebarAbierto = false" class="fixed inset-0 z-30 bg-gray-900/50 lg:hidden">
        </div>

        <!-- SIDEBAR (Estilo TailAdmin) -->
        <aside :class="sidebarAbierto ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-40 w-72 bg-white border-r border-gray-200 transition-transform duration-200 ease-in-out lg:static lg:translate-x-0 flex flex-col">
            <!-- Logo del template -->
            <div class="h-16 px-6 flex items-center justify-between border-b border-gray-100">
                <Link href="/gastos" class="flex items-center gap-3">
                    <img v-if="!logoError" src="/template/images/logo/logo.svg" alt="Logo" class="h-8 w-auto"
                        @error="logoError = true" />
                    <div v-else class="flex items-center gap-2.5">
                        <span
                            class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#465FFF] text-white font-bold text-lg">
                            G
                        </span>
                        <span class="text-xl font-bold tracking-tight text-gray-900">GestorGastos</span>
                    </div>
                </Link>

                <button type="button" @click="sidebarAbierto = false"
                    class="lg:hidden text-gray-500 hover:text-gray-700 p-1" aria-label="Cerrar menú">
                    ✕
                </button>
            </div>

            <!-- Enlaces para operar el sistema -->
            <nav class="flex-1 px-4 py-6 space-y-6 overflow-y-auto">
                <div>
                    <p class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-gray-400">
                        Menú Principal
                    </p>
                    <ul class="space-y-1.5">
                        <li>
                            <Link href="/gastos" @click="sidebarAbierto = false" :class="esRutaActual('/gastos')
                                ? 'bg-[#ECF3FF] text-[#465FFF] font-medium'
                                : 'text-gray-700 hover:bg-gray-100'"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                </svg>
                                Mis Gastos
                            </Link>
                        </li>

                        <li>
                            <Link href="/gastos/create" @click="sidebarAbierto = false" :class="esRutaActual('/gastos/create')
                                ? 'bg-[#ECF3FF] text-[#465FFF] font-medium'
                                : 'text-gray-700 hover:bg-gray-100'"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                                Registrar Gasto
                            </Link>
                        </li>
                    </ul>
                </div>

                <!-- Accesos de sesión en sidebar (respaldo visible) -->
                <div>
                    <p class="px-3 mb-3 text-xs font-semibold uppercase tracking-wider text-gray-400">
                        Cuenta
                    </p>
                    <ul v-if="user" class="space-y-1.5">
                        <li>
                            <Link href="/logout" method="post" as="button"
                                class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-red-600 hover:bg-red-50 transition-colors text-left">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                Cerrar sesión
                            </Link>
                        </li>
                    </ul>
                    <ul v-else class="space-y-1.5">
                        <li>
                            <Link href="/login"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-700 hover:bg-gray-100">
                                Iniciar sesión
                            </Link>
                        </li>
                        <li>
                            <Link href="/register"
                                class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-gray-700 hover:bg-gray-100">
                                Registrarse
                            </Link>
                        </li>
                    </ul>
                </div>
            </nav>
        </aside>

        <!-- CONTENEDOR PRINCIPAL -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- HEADER / TOPBAR -->
            <header
                class="sticky top-0 z-20 h-16 bg-white border-b border-gray-200 px-4 sm:px-6 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarAbierto = !sidebarAbierto"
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

                <!-- Enlaces de usuario / ingreso y salida -->
                <div class="relative flex items-center gap-3">
                    <template v-if="user">
                        <button type="button" @click="menuUsuarioAbierto = !menuUsuarioAbierto"
                            class="flex items-center gap-3 rounded-full py-1 pl-1 pr-3 hover:bg-gray-100 transition-colors">
                            <img v-if="!avatarError" src="/template/images/user/owner.jpg" alt="Avatar"
                                class="h-9 w-9 rounded-full object-cover border border-gray-200"
                                @error="avatarError = true" />
                            <span v-else
                                class="h-9 w-9 rounded-full bg-[#465FFF] text-white flex items-center justify-center text-sm font-semibold">
                                {{ user.name?.charAt(0).toUpperCase() }}
                            </span>
                            <span class="text-sm font-medium text-gray-700 hidden sm:block">
                                {{ user.name }}
                            </span>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Menú desplegable de usuario -->
                        <div v-if="menuUsuarioAbierto"
                            class="absolute right-0 top-12 w-56 rounded-xl bg-white border border-gray-200 shadow-lg py-2 z-50">
                            <div class="px-4 py-2 border-b border-gray-100">
                                <p class="text-sm font-semibold text-gray-900 truncate">{{ user.name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ user.email }}</p>
                            </div>
                            <Link href="/logout" method="post" as="button"
                                class="w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                Cerrar sesión
                            </Link>
                        </div>
                    </template>

                    <template v-else>
                        <Link href="/login"
                            class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-[#465FFF] transition-colors">
                            Iniciar sesión
                        </Link>
                        <Link href="/register"
                            class="px-4 py-2 text-sm font-medium text-white bg-[#465FFF] hover:bg-[#3641F5] rounded-lg transition-colors">
                            Registrarse
                        </Link>
                    </template>
                </div>
            </header>

            <!-- ÁREA DE CONTENIDO -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                <!-- Mensajes flash -->
                <div v-if="flash.success"
                    class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ flash.success }}
                </div>
                <div v-if="flash.error"
                    class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    {{ flash.error }}
                </div>

                <slot />
            </main>
        </div>
    </div>
</template>