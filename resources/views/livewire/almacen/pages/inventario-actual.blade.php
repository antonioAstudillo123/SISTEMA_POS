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
                <p class="mt-2 text-2xl font-bold text-gray-800">{{ $this->metricas->productos_activos }}</p>
            </div>

            <div class="rounded-xl border bg-white p-4 shadow-sm">
                <p class="text-sm text-gray-500">Unidades en stock</p>
                <p class="mt-2 text-2xl font-bold text-gray-800">{{ $this->metricas->unidades_stock }}</p>
            </div>

            <div class="rounded-xl border bg-white p-4 shadow-sm">
                <p class="text-sm text-gray-500">Stock bajo</p>
                <p class="mt-2 text-2xl font-bold text-yellow-600">{{ $this->metricas->stock_bajo }}</p>
            </div>

            <div class="rounded-xl border bg-white p-4 shadow-sm">
                <p class="text-sm text-gray-500">Agotados</p>
                <p class="mt-2 text-2xl font-bold text-red-600">{{ $this->metricas->agotados }}</p>
            </div>

            <div class="rounded-xl border bg-white p-4 shadow-sm">
                <p class="text-sm text-gray-500">Valor estimado</p>
                <p class="mt-2 text-2xl font-bold text-green-600">${{ format_money($this->metricas->valor_estimado) }}
                </p>
            </div>

        </div>

        <!-- Filtros -->
        <div class="rounded-xl border bg-white p-4 shadow-sm">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-4">

                <div>
                    <label class="text-sm font-medium text-gray-700">
                        Nombre o SKU
                    </label>
                    <input type="text" placeholder="Buscar producto..." wire:model.change.live='criterio'
                        class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">
                        Categoría
                    </label>
                    <select wire:model.change.live='categoria'
                        class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value=''>Todas</option>
                        @foreach ($categorias as $categoria)
                            <option value="{{ $categoria['id'] }}">{{ $categoria['categoria'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">
                        Marca
                    </label>
                    <select wire:model.change.live='marca'
                        class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value=''>Todas</option>
                        @foreach ($marcas as $marca)
                            <option value="{{ $marca['id'] }}">{{ $marca['marca'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">
                        Estado inventario
                    </label>
                    <select wire:model.change.live='estado'
                        class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="todos">Todos</option>
                        <option value="disponibles">Disponibles</option>
                        <option value="stock_bajo">Stock bajo</option>
                        <option value="agotados">Agotados</option>
                        <option value="inactivos">Inactivos</option>
                    </select>
                </div>

            </div>

            <div class="mt-4 flex justify-end">
                <button wire:click='limpiarFiltros'
                    class="rounded-lg border px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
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
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-500">Marca</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-gray-500">Stock actual
                            </th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-gray-500">Precio compra
                            </th>
                            <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-gray-500">Estado</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 bg-white">

                        @forelse ($this->productos as $producto)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-800">{{ $producto->nombre }}</div>
                                    <div class="text-xs text-gray-500">{{ $producto->nombre }}</div>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $producto->sku }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $producto->categoria->categoria }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $producto->marca->marca }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-gray-800">{{ $producto->stock }}
                                </td>
                                <td class="px-4 py-3 text-right text-gray-700">${{ format_money($producto->precio) }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if ($producto->activo)
                                        <span
                                            class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                            Disponible
                                        </span>
                                    @else
                                        <span
                                            class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                            Inactivo
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12">
                                    <div class="flex flex-col items-center justify-center text-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 text-gray-300"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M20 13V7a2 2 0 00-2-2h-3V3H9v2H6a2 2 0 00-2 2v6m16 0v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4m16 0H4" />
                                        </svg>

                                        <h3 class="mt-4 text-sm font-semibold text-gray-900">
                                            Sin productos
                                        </h3>

                                        <p class="mt-1 text-sm text-gray-500">
                                            No se encontraron productos que coincidan con los filtros seleccionados.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <!-- Paginación fake -->
            <div class="flex items-center justify-between border-t px-4 py-3">
                {{ $this->productos->links('vendor.livewire.paginador-pos') }}
            </div>

        </div>

    </div>
</div>
