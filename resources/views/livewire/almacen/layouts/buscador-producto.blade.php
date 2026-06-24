<div x-data='buscadorProducto' x-cloak>
    <div class="relative">
        <label class="mb-2 block text-sm font-medium text-slate-800">
            Buscar producto
        </label>

        <div class="relative">
            <input type="text" x-on:input='buscando' x-model='busqueda' placeholder="Buscar por nombre o SKU..."
                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 pr-11 text-sm text-slate-800 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10" />

            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-slate-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m21 21-4.35-4.35m1.35-5.65a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                </svg>
            </div>
        </div>

        <!-- Dropdown de resultados -->
        <div x-show='dropdown'
            class="absolute z-30 mt-2 w-full overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl shadow-slate-200/70">
            <template x-if="productos.length > 0">

                <div>

                    <template x-for="producto in productos" :key="producto.id">
                        <button type="button" x-on:click='establecerProducto(producto.id)'
                            class="flex w-full items-center justify-between gap-4 px-4 py-3 text-left transition hover:bg-slate-50">
                            <div class="min-w-0">
                                <p x-text="producto.nombre" class="truncate text-sm font-semibold text-slate-900">

                                </p>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    SKU: <span x-text="producto.sku"> </span>
                                    </span>
                                </p>
                            </div>

                            <div class="shrink-0 text-right">
                                <p class="text-xs uppercase tracking-wide text-slate-400">
                                    Stock
                                </p>
                                <p x-text="producto.stock" class="text-sm font-semibold text-slate-900"></p>
                            </div>
                        </button>


                    </template>
                </div>

            </template>


            <template x-if="productos.length === 0">

                <div>

                    <div class="px-4 py-5 text-center">
                        <p class="text-sm font-medium text-slate-700">
                            Sin productos encontrados
                        </p>
                        <p class="mt-1 text-xs text-slate-400">
                            Intenta buscar por nombre o SKU.
                        </p>
                    </div>
                </div>

            </template>










        </div>
    </div>
</div>



@script
    <script>
        Alpine.data('buscadorProducto', () => ({
            dropdown: false,
            busqueda: '',
            productos: [],

            buscando() {
                if (this.busqueda.length >= 3) {
                    $wire.buscandoProducto(this.busqueda).then(resultado => {
                        this.productos = resultado;
                        this.dropdown = true;
                    });
                }
            },
            establecerProducto(id) {
                this.dropdown = false;
                this.busqueda = '';
                $wire.establecerProducto(id);
            }
        }))
    </script>
@endscript
