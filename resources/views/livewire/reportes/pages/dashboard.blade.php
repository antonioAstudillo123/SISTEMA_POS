<div>
    <div class="min-h-screen bg-gray-100">
        <div class="px-6 py-6">
            <div class="mb-6">
                <p class="text-sm text-gray-500">Reportes</p>
                <h1 class="text-2xl font-bold text-gray-900">Dashboard general</h1>
                <p class="mt-1 text-sm text-gray-500">
                    Consulta el rendimiento general del punto de venta.
                </p>
            </div>

            <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">Fecha inicio</label>
                        <input type="date" wire:model='fechaInicio'
                            class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700">Fecha fin</label>
                        <input type="date" wire:model='fechaFin'
                            class="w-full rounded-xl border border-gray-300 px-4 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div class="flex items-end">
                        <button wire:click='aplicarFiltros'
                            class="w-full rounded-xl bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-gray-800">
                            Filtrar
                        </button>
                    </div>

                    <div class="flex items-end">
                        <button wire:click='limpiar'
                            class="w-full rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                            Limpiar
                        </button>
                    </div>
                </div>
            </div>

            <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-6">
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Total vendido</p>
                    <p class="mt-3 text-2xl font-bold text-gray-900">${{ format_money($this->totalVendido) }}</p>
                    <p class="mt-2 text-xs text-gray-400">Periodo seleccionado</p>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Ventas realizadas</p>
                    <p class="mt-3 text-2xl font-bold text-gray-900">{{ $this->ventasRealizadas }}</p>
                    <p class="mt-2 text-xs text-gray-400">Tickets generados</p>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Ticket promedio</p>
                    <p class="mt-3 text-2xl font-bold text-gray-900">${{ format_money($this->ticketPromedio) }}</p>
                    <p class="mt-2 text-xs text-gray-400">Promedio por venta</p>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Productos vendidos</p>
                    <p class="mt-3 text-2xl font-bold text-gray-900">{{ $this->productosVendidos }}</p>
                    <p class="mt-2 text-xs text-gray-400">Unidades vendidas</p>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Ventas de la caja actual</p>
                    <p class="mt-3 text-2xl font-bold text-gray-900">${{ format_money($this->ventaCajaActual) }}</p>
                    <p class="mt-2 text-xs text-gray-400">Total de la caja abierta</p>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Diferencia caja</p>

                    @if ($this->diferenciaCajas < 0)
                        <p class="mt-3 text-2xl font-bold text-red-600">${{ format_money($this->diferenciaCajas) }}</p>
                    @else
                        <p class="mt-3 text-2xl font-bold text-green-600">${{ format_money($this->diferenciaCajas) }}
                        </p>
                    @endif

                    <p class="mt-2 text-xs text-gray-400">Cortes cerrados</p>
                </div>
            </div>

            <div class="mb-6 grid grid-cols-1 gap-6 xl:grid-cols-2">
                <div wire:ignore class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="mb-4">
                        <h2 class="text-base font-semibold text-gray-900">Ventas por día</h2>
                        <p class="text-sm text-gray-500">Comportamiento diario de ventas.</p>
                    </div>

                    <div
                        class="flex h-80 items-center justify-center rounded-xl border border-dashed border-gray-300 bg-gray-50">
                        <canvas id="ventasPorDiaChart"></canvas>
                    </div>
                </div>

                <div wire:ignore class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="mb-4">
                        <h2 class="text-base font-semibold text-gray-900">Productos más vendidos</h2>
                        <p class="text-sm text-gray-500">Top productos por cantidad vendida.</p>
                    </div>

                    <div
                        class="flex h-80 items-center justify-center rounded-xl border border-dashed border-gray-300 bg-gray-50">
                        <canvas id="productosMasVendidosChart"></canvas>
                    </div>
                </div>

                <div wire:ignore class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="mb-4">
                        <h2 class="text-base font-semibold text-gray-900">Ventas por método de pago</h2>
                        <p class="text-sm text-gray-500">Distribución por efectivo, tarjeta u otros métodos.</p>
                    </div>

                    <div
                        class="flex h-80 items-center justify-center rounded-xl border border-dashed border-gray-300 bg-gray-50">
                        <canvas id = "ventasMetodoPagoChart"></canvas>
                    </div>
                </div>

                <div wire:ignore class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="mb-4">
                        <h2 class="text-base font-semibold text-gray-900">Movimientos de inventario</h2>
                        <p class="text-sm text-gray-500">Entradas, salidas y ajustes registrados.</p>
                    </div>

                    <div
                        class="flex h-80 items-center justify-center rounded-xl border border-dashed border-gray-300 bg-gray-50">
                        <canvas id = "movimientosInventarioChart"> </canvas>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
                <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 p-5">
                        <h2 class="text-base font-semibold text-gray-900">Últimas ventas</h2>
                        <p class="text-sm text-gray-500">Ventas recientes registradas en el sistema.</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                                <tr>
                                    <th class="px-5 py-3">Fecha</th>
                                    <th class="px-5 py-3">Folio</th>
                                    <th class="px-5 py-3">Método</th>
                                    <th class="px-5 py-3 text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($this->ultimasVentas as $item)
                                    <tr>
                                        <td class="px-5 py-4 text-gray-600">
                                            {{ $item->created_at->format('d M Y, h:i A') }}</td>
                                        <td class="px-5 py-4 font-medium text-gray-900">{{ $item->folio }}</td>
                                        <td class="px-5 py-4 text-gray-600">{{ $item->metodo_pago }}</td>
                                        <td class="px-5 py-4 text-right font-semibold text-gray-900">
                                            ${{ format_money($item->total) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-10">
                                            <div class="flex flex-col items-center justify-center gap-3">
                                                <div class="rounded-full bg-gray-100 p-4">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor" stroke-width="1.5">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M2.25 3h1.386c.51 0 .955.343 1.087.836L5.29 6.25m0 0h13.17c.776 0 1.354.747 1.15 1.495l-1.5 5.5a1.125 1.125 0 0 1-1.086.83H8.12a1.125 1.125 0 0 1-1.086-.83L5.29 6.25ZM5.29 6.25 4.523 3.836M8.25 18.75a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm9 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                                    </svg>
                                                </div>

                                                <div class="text-center">
                                                    <h3 class="text-sm font-semibold text-gray-700">
                                                        Aún no hay ventas registradas
                                                    </h3>

                                                    <p class="mt-1 text-sm text-gray-500">
                                                        Las últimas ventas aparecerán aquí cuando se realice
                                                        la primera compra.
                                                    </p>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 p-5">
                        <h2 class="text-base font-semibold text-gray-900">Productos con stock bajo</h2>
                        <p class="text-sm text-gray-500">Productos que requieren atención de almacén.</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                                <tr>
                                    <th class="px-5 py-3">Producto</th>
                                    <th class="px-5 py-3">SKU</th>
                                    <th class="px-5 py-3 text-center">Stock</th>
                                    <th class="px-5 py-3 text-center">Estado</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">

                                @forelse ($this->productosStockBajo as $producto)
                                    <tr>
                                        <td class="px-5 py-4">
                                            <p class="font-medium text-gray-900">{{ $producto->nombre }}</p>
                                            <p class="text-xs text-gray-500">{{ $producto->categoria->categoria }}</p>
                                        </td>
                                        <td class="px-5 py-4 text-gray-600">{{ $producto->sku }}</td>

                                        @if ($producto->stock === 0)
                                            <td class="px-5 py-4 text-center">
                                                <span
                                                    class="rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-600">{{ $producto->stock }}</span>
                                            </td>
                                            <td class="px-5 py-4 text-center">
                                                <span
                                                    class="rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-600">Sin
                                                    stock</span>
                                            </td>
                                        @endif


                                        @if ($producto->stock < 5 && $producto->stock > 0)
                                            <td class="px-5 py-4 text-center">
                                                <span
                                                    class="rounded-full bg-yellow-50 px-3 py-1 text-xs font-semibold text-yellow-600">{{ $producto->stock }}</span>
                                            </td>
                                            <td class="px-5 py-4 text-center">
                                                <span
                                                    class="rounded-full bg-yellow-50 px-3 py-1 text-xs font-semibold text-yellow-600">Atención</span>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-10">
                                            <div class="flex flex-col items-center justify-center gap-3">
                                                <div class="rounded-full bg-gray-100 p-4">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="h-8 w-8 text-gray-400" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M2.25 3h1.386c.51 0 .955.343 1.087.836L5.29 6.25m0 0h13.17c.776 0 1.354.747 1.15 1.495l-1.5 5.5a1.125 1.125 0 0 1-1.086.83H8.12a1.125 1.125 0 0 1-1.086-.83L5.29 6.25ZM5.29 6.25 4.523 3.836M8.25 18.75a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm9 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                                    </svg>
                                                </div>

                                                <div class="text-center">
                                                    <h3 class="text-sm font-semibold text-gray-700">
                                                        Aún no hay ventas registradas
                                                    </h3>

                                                    <p class="mt-1 text-sm text-gray-500">
                                                        Las últimas ventas aparecerán aquí cuando se realice
                                                        la primera compra.
                                                    </p>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="flex items-center justify-end border-t border-slate-200 px-8 py-5">

                            {{ $this->productosStockBajo->links('vendor.livewire.paginador-pos') }}

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@assets
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endassets


@script
    <script>
        let ventasPorDiaChart = null;
        let productosMasVendidosChart = null;
        let metodosDePagoChart = null;
        let movimientosInventarioChart = null;

        document.addEventListener('livewire:initialized', () => {
            $wire.ventasPorDia().then(res => {
                renderVentasPorDia(res);
            });

            $wire.productosMasVendidos().then(res => {
                renderProductosMasVendidos(res);
            });

            $wire.resumenMetodosDePago().then(res => {
                renderMetodosDePago(res);
            });


            $wire.obtenerResumenMovimientosInventario().then(res => {
                renderMovimientosInventario(res);
            });


            $wire.on('actualizarVentasPorDia', event => {
                renderVentasPorDia(event.ventas);
            });


            $wire.on('actualizarMetodosDePagoChart', event => {
                renderMetodosDePago(event.metodos);
            });

            $wire.on('actualizarMovimientosInventarioChart', event => {
                renderMovimientosInventario(event.movimientos);
            });


            $wire.on('actualizarProductoMasVendido', event => {
                renderProductosMasVendidos(event.productos);
            });
        });

        function renderVentasPorDia(res) {
            const canvas = document.getElementById('ventasPorDiaChart');

            if (!canvas) return;

            const ctx = canvas.getContext('2d');

            if (ventasPorDiaChart) {
                ventasPorDiaChart.destroy();
            }

            const formateador = new Intl.DateTimeFormat('es-ES', {
                day: 'numeric',
                month: 'short',
                year: 'numeric'
            });

            const fechasHumanas = res.map(item => {
                const fechaObjeto = new Date(item.fecha + 'T00:00:00');
                return formateador.format(fechaObjeto);
            });

            const data = res.map(item => Number(item.total_vendido));

            ventasPorDiaChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: fechasHumanas,
                    datasets: [{
                        label: 'Ventas',
                        data: data,
                        borderColor: '#4f46e5',
                        backgroundColor: 'rgba(79,70,229,0.15)',
                        fill: true,
                        tension: 0.35,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#4f46e5',
                        borderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        }



        function renderProductosMasVendidos(res) {

            const ctx = document.getElementById('productosMasVendidosChart');

            if (!ctx) return;

            if (productosMasVendidosChart) {
                productosMasVendidosChart.destroy();
            }


            const labels = res.map(item => item.nombre_producto);
            const data = res.map(item => item.veces_vendido);

            productosMasVendidosChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Unidades vendidas',
                        data: data,
                        borderWidth: 1,
                        borderRadius: 8,
                        barThickness: 28,
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return `${context.raw} unidades vendidas`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        },
                        y: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

        }



        function renderMetodosDePago(res) {

            const ctxMetodoPago = document.getElementById('ventasMetodoPagoChart');

            if (metodosDePagoChart) {
                metodosDePagoChart.destroy();
            }

            const labels = res.map(item => item.metodo_pago);
            const data = res.map(item => item.cantidad);

            metodosDePagoChart = new Chart(ctxMetodoPago, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Ventas',
                        data: data,
                        borderWidth: 2,
                        hoverOffset: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const total = context.dataset.data.reduce((acc, value) => acc + value, 0);
                                    const value = context.raw;
                                    const percentage = ((value / total) * 100).toFixed(1);

                                    return `${context.label}: ${value} ventas (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });

        }



        function renderMovimientosInventario(res) {

            const ctxMovimientos = document.getElementById('movimientosInventarioChart');

            if (movimientosInventarioChart) {
                movimientosInventarioChart.destroy();
            }


            const entradas = res.total_entradas === null ? 0 : res.total_entradas;
            const salidas = res.total_salidas === null ? 0 : res.total_salidas;
            const ajustes = res.total_ajustes === null ? 0 : res.total_ajustes;

            movimientosInventarioChart = new Chart(ctxMovimientos, {
                type: 'doughnut',
                data: {
                    labels: [
                        'Entradas',
                        'Salidas',
                        'Ajustes'
                    ],
                    datasets: [{
                        data: [entradas, salidas, ajustes],
                        borderWidth: 2,
                        hoverOffset: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const total = context.dataset.data
                                        .reduce((acc, value) => acc + value, 0);

                                    const value = context.raw;
                                    const percentage = ((value / total) * 100).toFixed(1);

                                    return `${context.label}: ${value} movimientos (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });

        }
    </script>
@endscript
