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
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="mb-4">
                        <h2 class="text-base font-semibold text-gray-900">Ventas por día</h2>
                        <p class="text-sm text-gray-500">Comportamiento diario de ventas.</p>
                    </div>

                    <div
                        class="flex h-80 items-center justify-center rounded-xl border border-dashed border-gray-300 bg-gray-50">
                        <canvas id="ventasPorDiaChart"></canvas>
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="mb-4">
                        <h2 class="text-base font-semibold text-gray-900">Productos más vendidos</h2>
                        <p class="text-sm text-gray-500">Top productos por cantidad vendida.</p>
                    </div>

                    <div
                        class="flex h-80 items-center justify-center rounded-xl border border-dashed border-gray-300 bg-gray-50">
                        <canvas id="productosMasVendidosChart"></canvas>
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="mb-4">
                        <h2 class="text-base font-semibold text-gray-900">Ventas por método de pago</h2>
                        <p class="text-sm text-gray-500">Distribución por efectivo, tarjeta u otros métodos.</p>
                    </div>

                    <div
                        class="flex h-80 items-center justify-center rounded-xl border border-dashed border-gray-300 bg-gray-50">
                        <p class="text-sm text-gray-400">Aquí va la gráfica de métodos de pago</p>
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                    <div class="mb-4">
                        <h2 class="text-base font-semibold text-gray-900">Movimientos de inventario</h2>
                        <p class="text-sm text-gray-500">Entradas, salidas y ajustes registrados.</p>
                    </div>

                    <div
                        class="flex h-80 items-center justify-center rounded-xl border border-dashed border-gray-300 bg-gray-50">
                        <p class="text-sm text-gray-400">Aquí va la gráfica de movimientos</p>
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
                                <tr>
                                    <td class="px-5 py-4 text-gray-600">03/07/2026</td>
                                    <td class="px-5 py-4 font-medium text-gray-900">VNT-00025</td>
                                    <td class="px-5 py-4 text-gray-600">Efectivo</td>
                                    <td class="px-5 py-4 text-right font-semibold text-gray-900">$553.22</td>
                                </tr>
                                <tr>
                                    <td class="px-5 py-4 text-gray-600">03/07/2026</td>
                                    <td class="px-5 py-4 font-medium text-gray-900">VNT-00024</td>
                                    <td class="px-5 py-4 text-gray-600">Tarjeta</td>
                                    <td class="px-5 py-4 text-right font-semibold text-gray-900">$203.18</td>
                                </tr>
                                <tr>
                                    <td class="px-5 py-4 text-gray-600">02/07/2026</td>
                                    <td class="px-5 py-4 font-medium text-gray-900">VNT-00023</td>
                                    <td class="px-5 py-4 text-gray-600">Efectivo</td>
                                    <td class="px-5 py-4 text-right font-semibold text-gray-900">$189.50</td>
                                </tr>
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
                                <tr>
                                    <td class="px-5 py-4">
                                        <p class="font-medium text-gray-900">Cereal de Maíz Azucarado</p>
                                        <p class="text-xs text-gray-500">Harinas y Cereales</p>
                                    </td>
                                    <td class="px-5 py-4 text-gray-600">PROD-4189-TOQJ</td>
                                    <td class="px-5 py-4 text-center">
                                        <span
                                            class="rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-600">0</span>
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <span
                                            class="rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-600">Sin
                                            stock</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-5 py-4">
                                        <p class="font-medium text-gray-900">Mouse Óptico Inalámbrico</p>
                                        <p class="text-xs text-gray-500">Accesorios</p>
                                    </td>
                                    <td class="px-5 py-4 text-gray-600">PROD-2497-NTHX</td>
                                    <td class="px-5 py-4 text-center">
                                        <span
                                            class="rounded-full bg-orange-50 px-3 py-1 text-xs font-semibold text-orange-600">3</span>
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <span
                                            class="rounded-full bg-orange-50 px-3 py-1 text-xs font-semibold text-orange-600">Stock
                                            bajo</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-5 py-4">
                                        <p class="font-medium text-gray-900">Pan para Hot Dog</p>
                                        <p class="text-xs text-gray-500">Panadería</p>
                                    </td>
                                    <td class="px-5 py-4 text-gray-600">PROD-2471-RILL</td>
                                    <td class="px-5 py-4 text-center">
                                        <span
                                            class="rounded-full bg-yellow-50 px-3 py-1 text-xs font-semibold text-yellow-600">7</span>
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <span
                                            class="rounded-full bg-yellow-50 px-3 py-1 text-xs font-semibold text-yellow-600">Atención</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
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

        document.addEventListener('livewire:initialized', () => {
            $wire.ventasPorDia().then(res => {
                renderVentasPorDia(res);
            });

            $wire.productosMasVendidos().then(res => {
                renderProductosMasVendidos(res);
            });

            $wire.on('actualizarVentasPorDia', event => {
                renderVentasPorDia(event.ventas);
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
    </script>
@endscript
