<div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-slate-900">Buscar productos</h2>
                <p class="text-sm text-slate-500">Busca por nombre, SKU o código de barras.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-[1fr_auto]">
            <div>
                <label for="busqueda" class="mb-2 block text-sm font-medium text-slate-700">Producto</label>
                <div class="relative">
                    <input wire:model="termino" type="text" placeholder="Ej. Coca Cola 600 ml o SKU-001"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 pr-12 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-200">
                    <span class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400">
                        🔎
                    </span>
                </div>
                <div>
                    @error('termino')
                        <p class="text-red-500 text-sm mt-1">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <div class="flex items-end">
                <button type="button" wire:click='procesarBusqueda'
                    class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-100 lg:w-auto">
                    {{ $this->nombreBoton }}
                </button>
            </div>
        </div>
    </div>
</div>
