<div>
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

            <button
                class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800">
                Exportar historial
            </button>
        </div>

        <!-- KPIs -->
        <div class="grid gap-4 md:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Movimientos totales</p>
                <p class="mt-3 text-3xl font-bold text-slate-900">248</p>
                <p class="mt-2 text-xs text-slate-400">Registrados históricamente</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Entradas</p>
                <p class="mt-3 text-3xl font-bold text-emerald-600">126</p>
                <p class="mt-2 text-xs text-slate-400">Compras, devoluciones y ajustes</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Salidas</p>
                <p class="mt-3 text-3xl font-bold text-rose-600">98</p>
                <p class="mt-2 text-xs text-slate-400">Ventas y retiros de stock</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Ajustes</p>
                <p class="mt-3 text-3xl font-bold text-amber-600">24</p>
                <p class="mt-2 text-xs text-slate-400">Correcciones de inventario</p>
            </div>
        </div>

        <!-- Filters -->
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="grid gap-3 md:grid-cols-3">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">
                        Tipo
                    </label>
                    <select
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-700 outline-none transition focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10">
                        <option>Todos</option>
                        <option>Entrada</option>
                        <option>Salida</option>
                        <option>Ajuste</option>
                    </select>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">
                        Desde
                    </label>
                    <input type="date"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-700 outline-none transition focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10">
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-slate-700">
                        Hasta
                    </label>
                    <input type="date"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-700 outline-none transition focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10">
                </div>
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
                        <tr class="transition hover:bg-slate-50">
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                01 Jul 2026, 10:24 AM
                            </td>

                            <td class="px-6 py-4">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">
                                        Coca-Cola 600ml
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        SKU: COC-600
                                    </p>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                    Entrada
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-emerald-600">
                                +24
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-600">
                                Compra a proveedor
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-600">
                                Antonio Astudillo
                            </td>

                            <td class="px-6 py-4 text-right">
                                <button
                                    class="rounded-lg px-3 py-1.5 text-sm font-medium text-slate-700 transition hover:bg-slate-100">
                                    Ver detalle
                                </button>
                            </td>
                        </tr>

                        <tr class="transition hover:bg-slate-50">
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                01 Jul 2026, 11:08 AM
                            </td>

                            <td class="px-6 py-4">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">
                                        Sabritas Original
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        SKU: SAB-ORI
                                    </p>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700">
                                    Salida
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-rose-600">
                                -5
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-600">
                                Venta registrada
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-600">
                                Cajero principal
                            </td>

                            <td class="px-6 py-4 text-right">
                                <button
                                    class="rounded-lg px-3 py-1.5 text-sm font-medium text-slate-700 transition hover:bg-slate-100">
                                    Ver detalle
                                </button>
                            </td>
                        </tr>

                        <tr class="transition hover:bg-slate-50">
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                01 Jul 2026, 12:16 PM
                            </td>

                            <td class="px-6 py-4">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">
                                        Galletas Emperador
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        SKU: GAL-EMP
                                    </p>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                                    Ajuste
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-sm font-semibold text-amber-600">
                                -2
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-600">
                                Diferencia por conteo físico
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-600">
                                Encargado almacén
                            </td>

                            <td class="px-6 py-4 text-right">
                                <button
                                    class="rounded-lg px-3 py-1.5 text-sm font-medium text-slate-700 transition hover:bg-slate-100">
                                    Ver detalle
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div
                class="flex flex-col gap-3 border-t border-slate-200 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-slate-500">
                    Mostrando 1-10 de 248 movimientos
                </p>

                <div class="flex items-center gap-2">
                    <button
                        class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                        Anterior
                    </button>
                    <button class="rounded-lg bg-slate-900 px-3 py-2 text-sm font-medium text-white">
                        1
                    </button>
                    <button
                        class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                        2
                    </button>
                    <button
                        class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                        3
                    </button>
                    <button
                        class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50">
                        Siguiente
                    </button>
                </div>
            </div>
        </div>
    </section>
</div>
