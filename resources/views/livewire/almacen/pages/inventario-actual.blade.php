<div>
    <div class="space-y-6 p-5">

        <!-- Encabezado -->
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Inventario actual
            </h1>
            <p class="text-sm text-gray-500">
                Consulta el estado actual del inventario, existencias, stock bajo y productos agotados.
            </p>
        </div>

        <!-- Métricas -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">

            <div class="rounded-xl border bg-white p-4 shadow-sm">
                <p class="text-sm text-gray-500">Productos activos</p>
                <p class="mt-2 text-2xl font-bold text-gray-800">124</p>
            </div>

            <div class="rounded-xl border bg-white p-4 shadow-sm">
                <p class="text-sm text-gray-500">Unidades en stock</p>
                <p class="mt-2 text-2xl font-bold text-gray-800">3,482</p>
            </div>

            <div class="rounded-xl border bg-white p-4 shadow-sm">
                <p class="text-sm text-gray-500">Stock bajo</p>
                <p class="mt-2 text-2xl font-bold text-yellow-600">18</p>
            </div>

            <div class="rounded-xl border bg-white p-4 shadow-sm">
                <p class="text-sm text-gray-500">Agotados</p>
                <p class="mt-2 text-2xl font-bold text-red-600">7</p>
            </div>

            <div class="rounded-xl border bg-white p-4 shadow-sm">
                <p class="text-sm text-gray-500">Valor estimado</p>
                <p class="mt-2 text-2xl font-bold text-green-600">$86,450.00</p>
            </div>

        </div>

        <!-- Filtros -->
        <div class="rounded-xl border bg-white p-4 shadow-sm">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-4">

                <div>
                    <label class="text-sm font-medium text-gray-700">
                        Nombre o SKU
                    </label>
                    <input type="text" placeholder="Buscar producto..."
                        class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">
                        Categoría
                    </label>
                    <select
                        class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option>Todas</option>
                        <option>Bebidas</option>
                        <option>Botanas</option>
                        <option>Lácteos</option>
                        <option>Limpieza</option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">
                        Marca
                    </label>
                    <select
                        class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option>Todas</option>
                        <option>Coca-Cola</option>
                        <option>Sabritas</option>
                        <option>Bimbo</option>
                        <option>Lala</option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">
                        Estado inventario
                    </label>
                    <select
                        class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option>Todos</option>
                        <option>Disponibles</option>
                        <option>Stock bajo</option>
                        <option>Agotados</option>
                    </select>
                </div>

            </div>

            <div class="mt-4 flex justify-end">
                <button class="rounded-lg border px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Limpiar filtros
                </button>
            </div>
        </div>

        <!-- Tabla -->
        <div class="overflow-hidden rounded-xl border bg-white shadow-sm">

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Producto</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">SKU</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Categoría</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-gray-500">Stock actual
                            </th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-gray-500">Precio compra
                            </th>
                            <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-gray-500">Estado</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 bg-white">

                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="font-medium text-gray-800">Coca-Cola 600ml</div>
                                <div class="text-xs text-gray-500">Coca-Cola</div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">COCA-600</td>
                            <td class="px-4 py-3 text-sm text-gray-600">Bebidas</td>
                            <td class="px-4 py-3 text-right font-semibold text-gray-800">48</td>
                            <td class="px-4 py-3 text-right text-gray-700">$12.50</td>
                            <td class="px-4 py-3 text-center">
                                <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                    Disponible
                                </span>
                            </td>
                        </tr>

                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="font-medium text-gray-800">Sabritas Original 45g</div>
                                <div class="text-xs text-gray-500">Sabritas</div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">SAB-ORG-45</td>
                            <td class="px-4 py-3 text-sm text-gray-600">Botanas</td>
                            <td class="px-4 py-3 text-right font-semibold text-gray-800">5</td>
                            <td class="px-4 py-3 text-right text-gray-700">$10.00</td>
                            <td class="px-4 py-3 text-center">
                                <span
                                    class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">
                                    Stock bajo
                                </span>
                            </td>
                        </tr>

                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="font-medium text-gray-800">Leche Lala 1L</div>
                                <div class="text-xs text-gray-500">Lala</div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">LALA-1L</td>
                            <td class="px-4 py-3 text-sm text-gray-600">Lácteos</td>
                            <td class="px-4 py-3 text-right font-semibold text-gray-800">0</td>
                            <td class="px-4 py-3 text-right text-gray-700">$19.80</td>
                            <td class="px-4 py-3 text-center">
                                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                    Agotado
                                </span>
                            </td>
                        </tr>

                    </tbody>

                </table>
            </div>

            <!-- Paginación fake -->
            <div class="flex items-center justify-between border-t px-4 py-3">
                <p class="text-sm text-gray-500">
                    Mostrando 1 a 3 de 124 productos
                </p>

                <div class="flex gap-2">
                    <button class="rounded-lg border px-3 py-1 text-sm text-gray-600 hover:bg-gray-50">
                        Anterior
                    </button>
                    <button class="rounded-lg border bg-gray-800 px-3 py-1 text-sm text-white">
                        1
                    </button>
                    <button class="rounded-lg border px-3 py-1 text-sm text-gray-600 hover:bg-gray-50">
                        2
                    </button>
                    <button class="rounded-lg border px-3 py-1 text-sm text-gray-600 hover:bg-gray-50">
                        Siguiente
                    </button>
                </div>
            </div>

        </div>

    </div>
</div>
