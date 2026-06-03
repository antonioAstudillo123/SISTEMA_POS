<div>
    <div class="p-6 space-y-6">
        <!-- Encabezado -->
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Historial de cortes de caja</h1>
                <p class="mt-1 text-sm text-gray-500">
                    Consulta los cortes de caja cerrados y revisa sus diferencias.
                </p>
            </div>
        </div>

        <!-- Filtros -->
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Fecha desde</label>
                    <input type="date"
                        class="mt-1 w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Fecha hasta</label>
                    <input type="date"
                        class="mt-1 w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div class="flex items-end">
                    <button type="button"
                        class="w-full rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-800">
                        Filtrar
                    </button>
                </div>

                <div class="flex items-end">
                    <button type="button"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Limpiar
                    </button>
                </div>
            </div>
        </div>

        <!-- Resumen -->
        <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Cortes cerrados</p>
                <p class="mt-2 text-2xl font-semibold text-gray-900">12</p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Total esperado</p>
                <p class="mt-2 text-2xl font-semibold text-gray-900">$18,450.00</p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Total contado</p>
                <p class="mt-2 text-2xl font-semibold text-gray-900">$18,320.00</p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Diferencia acumulada</p>
                <p class="mt-2 text-2xl font-semibold text-red-600">-$130.00</p>
            </div>
        </div>

        <!-- Tabla -->
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th
                                class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Apertura
                            </th>
                            <th
                                class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Cierre
                            </th>
                            <th
                                class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Inicial
                            </th>
                            <th
                                class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Ventas
                            </th>
                            <th
                                class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Esperado
                            </th>
                            <th
                                class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Conteo físico
                            </th>
                            <th
                                class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Diferencia
                            </th>
                            <th
                                class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Estado
                            </th>
                            <th
                                class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Acción
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 bg-white">
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-4 text-sm text-gray-700">
                                03/06/2026 08:15
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-700">
                                03/06/2026 18:42
                            </td>
                            <td class="px-4 py-4 text-right text-sm text-gray-700">
                                $500.00
                            </td>
                            <td class="px-4 py-4 text-right text-sm text-gray-700">
                                $2,150.00
                            </td>
                            <td class="px-4 py-4 text-right text-sm font-medium text-gray-900">
                                $2,650.00
                            </td>
                            <td class="px-4 py-4 text-right text-sm text-gray-700">
                                $2,600.00
                            </td>
                            <td class="px-4 py-4 text-right text-sm font-semibold text-red-600">
                                -$50.00
                            </td>
                            <td class="px-4 py-4 text-center">
                                <span
                                    class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                    Cerrada
                                </span>
                            </td>
                            <td class="px-4 py-4 text-right">
                                <button type="button"
                                    class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                                    Ver detalle
                                </button>
                            </td>
                        </tr>

                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-4 text-sm text-gray-700">
                                02/06/2026 08:10
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-700">
                                02/06/2026 18:30
                            </td>
                            <td class="px-4 py-4 text-right text-sm text-gray-700">
                                $500.00
                            </td>
                            <td class="px-4 py-4 text-right text-sm text-gray-700">
                                $1,780.00
                            </td>
                            <td class="px-4 py-4 text-right text-sm font-medium text-gray-900">
                                $2,280.00
                            </td>
                            <td class="px-4 py-4 text-right text-sm text-gray-700">
                                $2,280.00
                            </td>
                            <td class="px-4 py-4 text-right text-sm font-semibold text-green-600">
                                $0.00
                            </td>
                            <td class="px-4 py-4 text-center">
                                <span
                                    class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                    Cerrada
                                </span>
                            </td>
                            <td class="px-4 py-4 text-right">
                                <button type="button"
                                    class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                                    Ver detalle
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Paginador fake -->
            <div class="flex items-center justify-between border-t border-gray-200 px-4 py-3">
                <p class="text-sm text-gray-500">
                    Mostrando 1 a 10 de 12 cortes
                </p>

                <div class="flex gap-2">
                    <button class="rounded-lg border border-gray-300 px-3 py-1 text-sm text-gray-600 hover:bg-gray-50">
                        Anterior
                    </button>
                    <button class="rounded-lg border border-gray-300 px-3 py-1 text-sm text-gray-600 hover:bg-gray-50">
                        Siguiente
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
