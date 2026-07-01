<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex">
                    {{-- 
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link> --}}

                    <x-nav-link :href="route('ventas.registrar')" :active="request()->routeIs('ventas.registrar')">
                        Punto de venta
                    </x-nav-link>
                    <div class="hidden sm:flex sm:items-center">
                        <!-- Productos -->
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none transition">
                                    Productos
                                    <svg class="ms-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('productos.index')">
                                    Lista de productos
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('productos.registrar')">
                                    Registrar producto
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('categorias.index')">
                                    Categorías
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('marcas.index')">
                                    Marcas
                                </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    </div>

                    <div class="hidden sm:flex sm:items-center">
                        <!-- Almacén -->
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none transition">
                                    Almacén
                                    <svg class="ms-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('almacen.inventarioActual')">
                                    Inventario actual
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('almacen.entradasStock')">
                                    Entradas de stock
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('almacen.ajusteInventario')">
                                    Ajustes de inventario
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('almacen.historialMovimientos')">
                                    Historial de movimientos
                                </x-dropdown-link>
                                <x-dropdown-link>
                                    Stock bajo
                                </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    </div>


                    <div class="hidden sm:flex sm:items-center">
                        <!-- Ventas -->
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none transition">
                                    Ventas
                                    <svg class="ms-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('ventas.historial')">
                                    Historial de ventas
                                </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    </div>


                    <div class="hidden sm:flex sm:items-center">
                        <!-- Caja -->
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none transition">
                                    Caja
                                    <svg class="ms-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('cajas.aperturar')">
                                    Apertura de caja
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('cajas.cerrar')">
                                    Corte de caja
                                </x-dropdown-link>
                                <x-dropdown-link :href="route('cajas.historial.cortes')">
                                    Historial de cortes
                                </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    </div>


                    <x-nav-link :active="request()->routeIs('reportes.*')">
                        Reportes
                    </x-nav-link>

                </div>
            </div>

            <!-- User Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center px-3 py-2 border border-transparent text-sm rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Perfil
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Cerrar sesión
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation -->
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            {{-- 
            <x-responsive-nav-link :active="request()->routeIs('dashboard')">
                Dashboard
            </x-responsive-nav-link> --}}

            <x-responsive-nav-link :href="route('ventas.registrar')" :active="request()->routeIs('ventas.en-curso')">
                Punto de venta
            </x-responsive-nav-link>

            <div class="px-4 pt-4 pb-1 text-xs font-semibold text-gray-400 uppercase">
                Productos
            </div>
            <x-responsive-nav-link :href="route('productos.index')">Lista de productos</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('productos.registrar')">Crear producto</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('categorias.index')">Categorías</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('marcas.index')">Marcas</x-responsive-nav-link>

            <div class="px-4 pt-4 pb-1 text-xs font-semibold text-gray-400 uppercase">
                Almacén
            </div>
            <x-responsive-nav-link :href="route('almacen.inventarioActual')">Inventario actual</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('almacen.entradasStock')">Entradas de stock</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('almacen.ajusteInventario')">Ajustes de inventario</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('almacen.historialMovimientos')">Historial de movimientos</x-responsive-nav-link>
            <x-responsive-nav-link>Stock bajo</x-responsive-nav-link>

            <div class="px-4 pt-4 pb-1 text-xs font-semibold text-gray-400 uppercase">
                Ventas
            </div>
            <x-responsive-nav-link :href="route('ventas.historial')">Historial de ventas</x-responsive-nav-link>

            <div class="px-4 pt-4 pb-1 text-xs font-semibold text-gray-400 uppercase">
                Caja
            </div>
            <x-responsive-nav-link :href="route('cajas.aperturar')">Apertura de caja</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('cajas.cerrar')">Corte de caja</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('cajas.historial.cortes')">Historial de cortes</x-responsive-nav-link>
            <x-responsive-nav-link :active="request()->routeIs('reportes.*')">
                Reportes
            </x-responsive-nav-link>
        </div>
    </div>
</nav>
