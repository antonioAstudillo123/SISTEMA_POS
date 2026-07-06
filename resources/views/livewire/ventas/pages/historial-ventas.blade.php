<div>
    <div class="space-y-6 p-5">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Historial de ventas</h1>
            <p class="mt-1 text-sm text-gray-500">
                Consulta las ventas registradas y revisa su detalle.
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Fecha inicio</label>
                    <input type="date" wire:model='fechaInicio'
                        class="mt-1 w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Fecha fin</label>
                    <input type="date" wire:model='fechaFin'
                        class="mt-1 w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Folio</label>
                    <input type="text" placeholder="Ej. VNT-00025" wire:model='folio'
                        class="mt-1 w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>

            <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:justify-end">
                <button wire:click='buscarVentas'
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                    Buscar
                </button>

                <button wire:click='limpiarFiltros'
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50">
                    Limpiar filtros
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Ventas registradas</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">{{ $this->metricas['ventas_registradas'] }} </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Total vendido</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">${{ format_money($this->metricas['total_vendido']) }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Ticket promedio</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">${{ format_money($this->metricas['ticket_promedio']) }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Total descuentos</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">
                    ${{ format_money($this->metricas['total_descuentos']) }}</p>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-5 py-4">
                <h2 class="text-base font-semibold text-gray-900">Ventas registradas</h2>
                <p class="mt-1 text-sm text-gray-500">Listado paginado de ventas generadas en el sistema.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Fecha</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Folio</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Total</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Método</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Recibido</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Cambio</th>
                            <th
                                class="px-5 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                                Acción</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse ($this->ventas as $venta)
                            <tr>
                                <td class="px-5 py-4 text-sm text-gray-700">{{ $venta->created_at->format('d/m/Y') }}
                                </td>
                                <td class="px-5 py-4 text-sm font-medium text-gray-900">{{ $venta->folio }} </td>
                                <td class="px-5 py-4 text-sm font-semibold text-gray-900">
                                    ${{ format_money($venta->total) }} </td>
                                <td class="px-5 py-4 text-sm text-gray-700">{{ Str::title($venta->metodo_pago) }}</td>
                                <td class="px-5 py-4 text-sm text-gray-700">${{ format_money($venta->monto_recibido) }}
                                </td>
                                <td class="px-5 py-4 text-sm text-gray-700">${{ format_money($venta->cambio) }}</td>
                                <td class="px-5 py-4 text-right">
                                    <button wire:click="verDetalle({{ $venta->id }})"
                                        class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                                        Ver detalle
                                    </button>
                                </td>
                            </tr>
                        @empty

                            <tr>
                                <td colspan="7" class="px-4 py-8">
                                    <div
                                        class="rounded-xl border border-dashed border-gray-300 bg-white p-10 shadow-sm">
                                        <div class="flex flex-col items-center justify-center text-center">
                                            <div
                                                class="flex h-16 w-16 items-center justify-center rounded-full bg-gray-100">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-400"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                                    stroke-width="1.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                                                </svg>
                                            </div>

                                            <h2 class="mt-4 text-lg font-semibold text-gray-900">
                                                No hay ventas registradas
                                            </h2>

                                            <p class="mt-2 max-w-md text-sm text-gray-500">
                                                Aún no se han realizado transacciones en este período o bajo los filtros
                                                seleccionados.
                                                Las nuevas ventas aparecerán automáticamente en este listado.
                                            </p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-200 px-5 py-4">
                <div class="flex items-center justify-between text-sm text-gray-500">
                    {{ $this->ventas->links('vendor.livewire.paginador-pos') }}
                </div>
            </div>
        </div>
    </div>


    @if ($mostrarVistaDetalle)
        @include('livewire.ventas.layouts.detalle-venta')
    @endif





</div>
