<div>
    <div class="min-h-screen bg-slate-100 mt-5">
        {{-- CONTENIDO --}}

        @if (!$modoEdicion)

            <div class="px-8 pb-10">
                <div class="rounded-3xl border border-slate-200 bg-white shadow-sm">
                    {{-- CARD ENCABEZADO --}}
                    <div class="border-b border-slate-200 px-8 py-7">
                        <h2 class="text-2xl font-bold text-slate-950">Catálogo de productos</h2>
                        <p class="mt-2 text-base text-slate-500">
                            Busca productos por nombre, SKU, categoría, marca o estado.
                        </p>
                    </div>

                    {{-- FILTROS --}}

                    {{-- Filters --}}
                    <div class="grid grid-cols-1 gap-6 px-8 py-7 lg:grid-cols-12">

                        {{-- Buscador --}}
                        <div class="lg:col-span-5">
                            <livewire:productos.pages.buscar-producto nombreBoton="Buscar" />
                        </div>

                        {{-- Filtros derechos --}}
                        <div class="lg:col-span-7">
                            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                                <div class="grid grid-cols-1 gap-5 md:grid-cols-4">

                                    {{-- Categoria --}}
                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                                            Categoría
                                        </label>

                                        <select wire:model.change.live='categoria'
                                            class="h-[58px] w-full rounded-2xl border border-slate-300 bg-white px-5 text-slate-900 outline-none transition focus:border-slate-900 focus:ring-2 focus:ring-slate-200">
                                            <option value="">Todas</option>
                                            @foreach ($categorias as $categoria)
                                                <option value="{{ $categoria['id'] }}">{{ $categoria['categoria'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- Marca --}}
                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                                            Marca
                                        </label>

                                        <select wire:model.change.live='marca'
                                            class="h-[58px] w-full rounded-2xl border border-slate-300 bg-white px-5 text-slate-900 outline-none transition focus:border-slate-900 focus:ring-2 focus:ring-slate-200">
                                            <option value="">Todas</option>
                                            @foreach ($marcas as $marca)
                                                <option value="{{ $marca['id'] }}">{{ $marca['marca'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- Estado --}}
                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                                            Estado
                                        </label>

                                        <select wire:model.change.live='estado'
                                            class="h-[58px] w-full rounded-2xl border border-slate-300 bg-white px-5 text-slate-900 outline-none transition focus:border-slate-900 focus:ring-2 focus:ring-slate-200">
                                            <option value="">Todos</option>
                                            <option value="activos">Activos</option>
                                            <option value="inactivos">Inactivos</option>
                                        </select>
                                    </div>

                                    {{-- Refresh --}}
                                    <div class="flex items-end">
                                        <button type="button" title="Actualizar filtros" wire:click='actualizarFiltros'
                                            class="flex h-[58px] w-[58px] items-center justify-center rounded-2xl border border-slate-300 bg-white text-slate-600 shadow-sm transition hover:bg-slate-50 hover:text-slate-900">

                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M16.023 9.348h4.992V4.356m-1.982 14.672A9 9 0 1 1 21 12.75" />
                                            </svg>

                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                    {{-- FILTROS --}}


                    {{-- Resumen --}}
                    <div class="grid grid-cols-1 gap-4 px-8 pb-7 md:grid-cols-4">
                        <div class="rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4">
                            <p class="text-sm text-slate-500">Total productos</p>
                            <p class="mt-1 text-2xl font-bold text-slate-950">{{ $this->metricas->totalProductos }}</p>
                        </div>

                        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4">
                            <p class="text-sm text-emerald-700">Activos</p>
                            <p class="mt-1 text-2xl font-bold text-emerald-800">{{ $this->metricas->productosActivos }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4">
                            <p class="text-sm text-slate-500">Inactivos</p>
                            <p class="mt-1 text-2xl font-bold text-slate-700">{{ $this->metricas->productosInactivos }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4">
                            <p class="text-sm text-amber-700">Stock bajo</p>
                            <p class="mt-1 text-2xl font-bold text-amber-800">{{ $this->metricas->productosStockBajo }}
                            </p>
                        </div>
                    </div>




                    {{-- Tabla --}}
                    <div class="overflow-x-auto border-t border-slate-200">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-8 py-4 text-left text-sm font-bold text-slate-700">Producto</th>
                                    <th class="px-6 py-4 text-left text-sm font-bold text-slate-700">SKU</th>
                                    <th class="px-6 py-4 text-left text-sm font-bold text-slate-700">Categoría</th>
                                    <th class="px-6 py-4 text-left text-sm font-bold text-slate-700">Marca</th>
                                    <th class="px-6 py-4 text-right text-sm font-bold text-slate-700">Precio</th>
                                    <th class="px-6 py-4 text-center text-sm font-bold text-slate-700">Stock</th>
                                    <th class="px-6 py-4 text-center text-sm font-bold text-slate-700">Estado</th>
                                    <th class="px-8 py-4 text-right text-sm font-bold text-slate-700">Acciones</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100 bg-white">

                                @if ($this->productos->isEmpty())
                                    <tr>
                                        <td colspan="8" class="px-6 py-16">
                                            <div class="flex flex-col items-center justify-center text-center">

                                                <div
                                                    class="flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="h-8 w-8 text-slate-400" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1.5"
                                                            d="M20 13V7a2 2 0 00-2-2h-3V3H9v2H6a2 2 0 00-2 2v6m16 0v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4m16 0H4" />
                                                    </svg>
                                                </div>

                                                <h3 class="mt-4 text-lg font-semibold text-slate-800">
                                                    No se encontraron productos
                                                </h3>

                                                <p class="mt-1 max-w-sm text-sm text-slate-500">
                                                    Intenta ajustar los filtros o realiza una nueva búsqueda.
                                                </p>

                                            </div>
                                        </td>
                                    </tr>
                                @else
                                    @foreach ($this->productos as $producto)
                                        <tr class="transition hover:bg-slate-50">
                                            <td class="px-8 py-5">
                                                <p class="font-semibold text-slate-950">{{ $producto->nombre }}</p>
                                                <p class="mt-1 text-sm text-slate-500">{{ $producto->descripcion }}</p>
                                            </td>

                                            <td class="px-6 py-5 text-sm font-medium text-slate-700">
                                                {{ $producto->sku }}
                                            </td>

                                            <td class="px-6 py-5 text-sm text-slate-600">
                                                {{ $producto->categoria->categoria }}
                                            </td>

                                            <td class="px-6 py-5 text-sm text-slate-600">
                                                {{ $producto->marca->marca }}
                                            </td>

                                            <td class="px-6 py-5 text-right text-sm font-semibold text-slate-950">
                                                ${{ format_money($producto->precio) }}
                                            </td>

                                            <td class="px-6 py-5 text-center">
                                                <span
                                                    class="rounded-full bg-slate-100 px-3 py-1 text-sm font-semibold text-slate-700">
                                                    {{ $producto->stock }}
                                                </span>
                                            </td>

                                            <td class="px-6 py-5 text-center">
                                                @if ($producto->activo)
                                                    <span
                                                        class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700 ring-1 ring-emerald-200">
                                                        Activo
                                                    </span>
                                                @else
                                                    <span
                                                        class="rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-700 ring-1 ring-red-200">
                                                        Inactivo
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="px-8 py-5">
                                                <div class="flex justify-end gap-3">
                                                    <button type="button"
                                                        wire:click='activarModoEdicion({{ $producto->id }})'
                                                        class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                                                        Editar
                                                    </button>

                                                    @if ($producto->activo)
                                                        <button type="button"
                                                            wire:click='desactivarProducto({{ $producto->id }})'
                                                            class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 transition hover:bg-rose-100">
                                                            Desactivar
                                                        </button>
                                                    @else
                                                        <button type="button"
                                                            wire:click='activarProducto({{ $producto->id }})'
                                                            class="rounded-xl border border-green-200 bg-green-50 px-4 py-2 text-sm font-semibold text-green-700 transition hover:bg-green-100">
                                                            Activar
                                                        </button>
                                                    @endif


                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach


                                @endif





                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination placeholder --}}
                    <div class="flex items-center justify-end border-t border-slate-200 px-8 py-5">

                        {{ $this->productos->links('vendor.livewire.paginador-pos') }}

                    </div>
                </div>
            </div>
        @else
            <div class="px-8 pb-10">
                <livewire:productos.pages.editar-producto />
            </div>
        @endif
    </div>



</div>
