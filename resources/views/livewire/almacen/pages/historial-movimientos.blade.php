<div>
    <div wire:loading.flex wire:click.="exportarHistorial"
        class="fixed inset-0 z-50 items-center justify-center bg-slate-900/60 backdrop-blur-sm">
        <div class="flex flex-col items-center rounded-2xl bg-white px-8 py-6 shadow-2xl">
            <!-- Spinner -->
            <svg class="h-12 w-12 animate-spin text-slate-900" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
                </circle>

                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
            </svg>

            <h3 class="mt-4 text-lg font-semibold text-slate-900">
                Generando reporte...
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                Estamos preparando el archivo de Excel.
            </p>
        </div>
    </div>

    <section class="space-y-6 p-5">
        <!-- Header -->
        <div
            class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500">Almacén</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">
                    Historial de movimientos
                </h1>
                <p class="mt-2 text-sm text-slate-500">
                    Consulta las entradas, salidas y ajustes registrados en el inventario.
                </p>
            </div>

            <button wire:click='exportarHistorial'
                class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800">
                Exportar historial
            </button>
        </div>

        <!-- KPIs -->
        <div class="grid gap-4 md:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Movimientos totales</p>
                <p class="mt-3 text-3xl font-bold text-slate-900">{{ $this->metricas->movimientos_totales }} </p>
                <p class="mt-2 text-xs text-slate-400">Registrados históricamente</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Entradas</p>
                <p class="mt-3 text-3xl font-bold text-emerald-600">{{ $this->metricas->total_entradas }}</p>
                <p class="mt-2 text-xs text-slate-400">Compras, devoluciones y ajustes</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Salidas</p>
                <p class="mt-3 text-3xl font-bold text-rose-600">{{ $this->metricas->total_salidas }}</p>
                <p class="mt-2 text-xs text-slate-400">Ventas y retiros de stock</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Ajustes</p>
                <p class="mt-3 text-3xl font-bold text-amber-600">{{ $this->metricas->total_ajustes }}</p>
                <p class="mt-2 text-xs text-slate-400">Correcciones de inventario</p>
            </div>
        </div>

        <!-- Filters -->
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-end">
                <div class="grid flex-1 gap-3 md:grid-cols-3">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">
                            Tipo
                        </label>
                        <select wire:model.live='tipoMovimiento'
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-700 outline-none transition focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10">
                            <option value="todos">Todos</option>
                            <option value="entrada">Entrada</option>
                            <option value="salida">Salida</option>
                            <option value="ajuste">Ajuste</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">
                            Desde
                        </label>
                        <input type="date" wire:model.live='fechaInicio'
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-700 outline-none transition focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10">
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700">
                            Hasta
                        </label>
                        <input type="date" wire:model.live='fechaFin'
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-700 outline-none transition focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10">
                    </div>
                </div>

                <button wire:click="limpiarFiltros" type="button"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 hover:border-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>

                    Limpiar filtros
                </button>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-200 px-6 py-4">
                <h2 class="text-base font-semibold text-slate-900">
                    Movimientos registrados
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Últimos movimientos realizados dentro del almacén.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Fecha
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Producto
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Tipo
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Cantidad
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Motivo
                            </th>
                            <th
                                class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Usuario
                            </th>
                            <th
                                class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Acción
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($this->movimientos as $movimiento)
                            <tr class="transition hover:bg-slate-50">
                                <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                    {{ $movimiento->created_at->format('d M Y, h:i A') }}
                                </td>

                                <td class="px-6 py-4">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-900">
                                            {{ $movimiento->producto->nombre }}
                                        </p>
                                        <p class="text-xs text-slate-500">
                                            SKU: {{ $movimiento->producto->sku }}
                                        </p>
                                    </div>
                                </td>

                                <td class="px-6 py-4">
                                    @if ($movimiento->tipo === 'ENTRADA')
                                        <span
                                            class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                            Entrada
                                        </span>
                                    @elseif ($movimiento->tipo === 'SALIDA')
                                        <span
                                            class="inline-flex rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700">
                                            Salida
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                                            Ajuste
                                        </span>
                                    @endif
                                </td>

                                <td
                                    class="whitespace-nowrap px-6 py-4 text-sm font-semibold
                                    @if ($movimiento->tipo === 'ENTRADA') text-emerald-600
                                    @elseif ($movimiento->tipo === 'SALIDA') text-rose-600
                                    @else text-amber-600 @endif">
                                    @if ($movimiento->tipo === 'ENTRADA')
                                        +{{ $movimiento->cantidad }}
                                    @elseif ($movimiento->tipo === 'SALIDA')
                                        -{{ $movimiento->cantidad }}
                                    @else
                                        {{ $movimiento->cantidad }}
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-sm text-slate-600">
                                    {{ $movimiento->motivo }}
                                </td>

                                <td class="px-6 py-4 text-sm text-slate-600">
                                    {{ $movimiento->usuario->name }}
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <button wire:click="verDetalle({{ $movimiento->id }})"
                                        class="rounded-lg px-3 py-1.5 text-sm font-medium text-slate-700 transition hover:bg-slate-100">
                                        Ver detalle
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-16">
                                    <div class="flex flex-col items-center justify-center text-center">
                                        <div
                                            class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-slate-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-slate-400"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    stroke-width="1.5"
                                                    d="M9 17v-2m3 2v-4m3 4v-6m3 8H6a2 2 0 01-2-2V7a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2z" />
                                            </svg>
                                        </div>

                                        <h3 class="text-sm font-semibold text-slate-900">
                                            No hay movimientos registrados
                                        </h3>

                                        <p class="mt-2 max-w-sm text-sm text-slate-500">
                                            Los movimientos de inventario aparecerán aquí conforme se
                                            registren entradas, salidas y ajustes.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div
                class="flex flex-col gap-3 border-t border-slate-200 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">


                {{ $this->movimientos->links('vendor.livewire.paginador-pos') }}
            </div>
        </div>
    </section>

    @if ($vistaDetalleModal)
        @include('livewire.almacen.modals.ver-detalle-movimiento')
    @endif

</div>
