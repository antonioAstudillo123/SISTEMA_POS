<div>
    <div class="space-y-6 p-5">

        <!-- Header -->
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Entradas de Stock
                </h1>
                <p class="text-sm text-gray-500">
                    Registra entradas de inventario por resurtimiento o devolución de cliente.
                </p>
            </div>

            <div class="rounded-xl bg-emerald-50 px-4 py-2 text-sm font-medium text-emerald-700">
                Movimiento: Entrada
            </div>
        </div>

        <!-- Contenedor principal -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

            <!-- Formulario -->
            <div class="lg:col-span-2">
                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">

                    <div class="mb-6">
                        <h2 class="text-lg font-semibold text-gray-900">
                            Registrar entrada
                        </h2>
                        <p class="text-sm text-gray-500">
                            Selecciona el producto, indica el motivo y captura las unidades que ingresan al almacén.
                        </p>
                    </div>

                    <div class="space-y-5">

                        <!-- Buscar producto -->
                        <div>
                            @include('almacen.layouts.buscador-producto')
                        </div>

                        <!-- Producto seleccionado -->
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">
                                Producto seleccionado
                            </label>


                            <input type="text" placeholder="Selecciona un producto" readonly
                                wire:model.live='productoSeleccionado'
                                class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100">

                            <div>
                                @error('productoSeleccionado')
                                    <span class="text-red-500"> {{ $message }} </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Motivo de entrada -->
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">
                                Motivo de entrada
                            </label>
                            <select wire:model.live='motivoEntrada'
                                class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm text-gray-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100">
                                <option value='' disabled selected>Selecciona un motivo</option>
                                <option value='RESURTIMIENTO_PRODUCTO'>Resurtimiento</option>
                                <option value="DEVOLUCION_CLIENTE">Devolución de cliente</option>
                            </select>

                            <div>
                                @error('motivoEntrada')
                                    <span class="text-red-500"> {{ $message }} </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Cantidad -->
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">
                                Unidades a ingresar
                            </label>
                            <input type="number" min="1" placeholder="Ejemplo: 12"
                                wire:model.live='unidadesIngresar'
                                class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100">
                            <div>
                                @error('unidadesIngresar')
                                    <span class="text-red-500"> {{ $message }} </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Observaciones -->
                        <div>
                            <label class="mb-1 block text-sm font-medium text-gray-700">
                                Observaciones
                                <span class="text-xs font-normal text-gray-400">(opcional)</span>
                            </label>
                            <textarea wire:model='observaciones' rows="4" placeholder="Ejemplo: Mercancía recibida por proveedor local..."
                                class="w-full resize-none rounded-xl border border-gray-300 px-4 py-2.5 text-sm text-gray-900 placeholder-gray-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100"></textarea>
                        </div>

                        <!-- Botones -->
                        <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:justify-end">
                            <button type="button" wire:click='limpiarData'
                                class="rounded-xl border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                                Limpiar
                            </button>

                            <button type="button" wire:click='registrarMovimiento'
                                class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-200">
                                Registrar entrada
                            </button>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Panel lateral -->
            <div class="space-y-6">

                <!-- Resumen del producto -->
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-semibold text-gray-900">
                        Resumen del producto
                    </h3>
                    <p class="mt-1 text-xs text-gray-500">
                        Vista previa antes de registrar la entrada.
                    </p>

                    <div class="mt-5 space-y-4">
                        <div class="rounded-xl bg-gray-50 p-4">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                                Producto
                            </p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">
                                {{ $nombreProducto ?? 'N/D' }}
                            </p>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="rounded-xl bg-gray-50 p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-gray-400">
                                    Stock actual
                                </p>
                                <p class="mt-1 text-xl font-bold text-gray-900">
                                    {{ $stockActual ?? 'N/D' }}
                                </p>
                            </div>

                            <div class="rounded-xl bg-emerald-50 p-4">
                                <p class="text-xs font-medium uppercase tracking-wide text-emerald-600">
                                    Nuevo stock
                                </p>
                                <p class="mt-1 text-xl font-bold text-emerald-700">
                                    {{ $stockNuevo ?? 'N/D' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Nota -->
                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
                    <h3 class="text-sm font-semibold text-amber-800">
                        Regla del módulo
                    </h3>
                    <p class="mt-2 text-sm text-amber-700">
                        Este submódulo solo registra entradas reales de inventario. Los ajustes manuales deben
                        realizarse desde el módulo de ajustes.
                    </p>
                </div>

            </div>
        </div>

        <!-- Últimas entradas -->
        <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-6 py-4">
                <h2 class="text-lg font-semibold text-gray-900">
                    Últimas entradas registradas
                </h2>
                <p class="text-sm text-gray-500">
                    Historial reciente de movimientos de entrada.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Fecha
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Producto
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Motivo
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Cantidad
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Stock
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse ($this->ultimosMovimientos as $movimiento)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $movimiento->created_at->diffForHumans() }}
                                </td>

                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    {{ $movimiento->producto->nombre }}
                                </td>

                                <td class="px-6 py-4">
                                    <span
                                        class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">
                                        {{ $movimiento->motivo }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-sm font-semibold text-gray-900">
                                    +{{ $movimiento->cantidad }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $movimiento->stock_nuevo }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-16">
                                    <div class="flex flex-col items-center justify-center text-center">
                                        <div
                                            class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-gray-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-gray-400"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M9 17v-2m3 2v-4m3 4v-6m3 8H6a2 2 0 01-2-2V7a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2z" />
                                            </svg>
                                        </div>

                                        <h3 class="text-sm font-semibold text-gray-900">
                                            No hay movimientos registrados
                                        </h3>

                                        <p class="mt-2 max-w-sm text-sm text-gray-500">
                                            Cuando se registren entradas, salidas o ajustes de inventario,
                                            aparecerán en esta sección.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>


    </div>

</div>
