<div>
    <div class="space-y-6">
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
                    <input type="date"
                        class="mt-1 w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Fecha fin</label>
                    <input type="date"
                        class="mt-1 w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Folio</label>
                    <input type="text" placeholder="Ej. VNT-00025"
                        class="mt-1 w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
            </div>

            <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:justify-end">
                <button
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                    Buscar
                </button>

                <button
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50">
                    Limpiar filtros
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Ventas registradas</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">128</p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Total vendido</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">$84,250.00</p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Ticket promedio</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">$658.20</p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-gray-500">Total descuentos</p>
                <p class="mt-2 text-2xl font-bold text-gray-900">$1,120.00</p>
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
                        <tr>
                            <td class="px-5 py-4 text-sm text-gray-700">15/06/2026 09:42</td>
                            <td class="px-5 py-4 text-sm font-medium text-gray-900">VNT-00025</td>
                            <td class="px-5 py-4 text-sm font-semibold text-gray-900">$245.00</td>
                            <td class="px-5 py-4 text-sm text-gray-700">Efectivo</td>
                            <td class="px-5 py-4 text-sm text-gray-700">$300.00</td>
                            <td class="px-5 py-4 text-sm text-gray-700">$55.00</td>
                            <td class="px-5 py-4 text-right">
                                <button class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                                    Ver detalle
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-5 py-4 text-sm text-gray-700">15/06/2026 10:18</td>
                            <td class="px-5 py-4 text-sm font-medium text-gray-900">VNT-00026</td>
                            <td class="px-5 py-4 text-sm font-semibold text-gray-900">$520.50</td>
                            <td class="px-5 py-4 text-sm text-gray-700">Tarjeta</td>
                            <td class="px-5 py-4 text-sm text-gray-700">$520.50</td>
                            <td class="px-5 py-4 text-sm text-gray-700">$0.00</td>
                            <td class="px-5 py-4 text-right">
                                <button class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                                    Ver detalle
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td class="px-5 py-4 text-sm text-gray-700">15/06/2026 11:05</td>
                            <td class="px-5 py-4 text-sm font-medium text-gray-900">VNT-00027</td>
                            <td class="px-5 py-4 text-sm font-semibold text-gray-900">$89.00</td>
                            <td class="px-5 py-4 text-sm text-gray-700">Efectivo</td>
                            <td class="px-5 py-4 text-sm text-gray-700">$100.00</td>
                            <td class="px-5 py-4 text-sm text-gray-700">$11.00</td>
                            <td class="px-5 py-4 text-right">
                                <button class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                                    Ver detalle
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="border-t border-gray-200 px-5 py-4">
                <div class="flex items-center justify-between text-sm text-gray-500">
                    <span>Mostrando 1 a 10 de 128 ventas</span>
                    <span>Paginación</span>
                </div>
            </div>
        </div>
    </div>
</div>
