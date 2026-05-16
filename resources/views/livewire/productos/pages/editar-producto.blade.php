<div>
    <div class="mx-auto max-w-5xl space-y-6">

        @if ($cargandoProducto)
            <div class="flex min-h-[420px] items-center justify-center">
                <div
                    class="flex flex-col items-center gap-4 rounded-[1.5rem] border border-slate-200 bg-white px-10 py-8 shadow-sm">
                    <div class="h-12 w-12 animate-spin rounded-full border-4 border-slate-200 border-t-slate-900"></div>

                    <div class="text-center">
                        <p class="text-sm font-semibold text-slate-800">
                            Cargando producto
                        </p>
                        <p class="mt-1 text-xs text-slate-500">
                            Preparando la información para edición...
                        </p>
                    </div>
                </div>
            </div>
        @else
            {{-- Header --}}
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">
                        Editar producto
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Modifica la información comercial del producto.
                    </p>
                </div>

                @if ($activo)
                    <span
                        class="w-fit rounded-full bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700 ring-1 ring-emerald-200">
                        Activo
                    </span>
                @else
                    <span
                        class="w-fit rounded-full bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 ring-1 ring-red-200">
                        Inactivo
                    </span>
                @endif
            </div>

            {{-- Card --}}
            <div class="rounded-[1.5rem] border border-slate-200 bg-white p-6 shadow-sm md:p-8">

                <div class="mb-8">
                    <h2 class="text-lg font-bold text-slate-900">
                        Información del producto
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Actualiza solo los datos comerciales. El stock se gestiona desde almacén.
                    </p>
                </div>

                <form class="space-y-6">

                    {{-- Grid principal --}}
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Nombre del producto
                            </label>
                            <input type="text" placeholder="Ej. Coca Cola 600 ml" wire:model='nombreProductoEdit'
                                class="h-12 w-full rounded-2xl border border-slate-300 bg-white px-4 text-sm text-slate-800 outline-none transition focus:border-slate-400 focus:ring-4 focus:ring-slate-100">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                SKU
                            </label>
                            <input type="text" placeholder="Ej. SKU-001" wire:model='skuEdit'
                                class="h-12 w-full rounded-2xl border border-slate-300 bg-white px-4 text-sm text-slate-800 outline-none transition focus:border-slate-400 focus:ring-4 focus:ring-slate-100">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Precio
                            </label>
                            <input type="number" step="0.01" placeholder="Ej. 18.50" wire:model='precioEdit'
                                class="h-12 w-full rounded-2xl border border-slate-300 bg-white px-4 text-sm text-slate-800 outline-none transition focus:border-slate-400 focus:ring-4 focus:ring-slate-100">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Presentación
                            </label>
                            <input type="text" placeholder="Ej. Botella 600 ml" wire:model='presentacionEdit'
                                class="h-12 w-full rounded-2xl border border-slate-300 bg-white px-4 text-sm text-slate-800 outline-none transition focus:border-slate-400 focus:ring-4 focus:ring-slate-100">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Categoría
                            </label>
                            <select wire:model='categoriaEdit'
                                class="h-12 w-full rounded-2xl border border-slate-300 bg-white px-4 text-sm text-slate-800 outline-none transition focus:border-slate-400 focus:ring-4 focus:ring-slate-100">
                                <option>Selecciona una categoría</option>
                                @foreach ($categorias as $categoria)
                                    <option value="{{ $categoria->id }}">{{ $categoria->categoria }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Marca
                            </label>
                            <select wire:model='marcaEdit'
                                class="h-12 w-full rounded-2xl border border-slate-300 bg-white px-4 text-sm text-slate-800 outline-none transition focus:border-slate-400 focus:ring-4 focus:ring-slate-100">
                                <option>Selecciona una marca</option>
                                @foreach ($marcas as $marca)
                                    <option value="{{ $marca->id }}">{{ $marca->marca }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Descripción --}}
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Descripción
                        </label>
                        <textarea rows="4" placeholder="Describe brevemente el producto..." wire:model='descripcionEdit'
                            class="w-full resize-none rounded-2xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-slate-400 focus:ring-4 focus:ring-slate-100"></textarea>
                    </div>

                    {{-- Nota --}}
                    <div class="rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4">
                        <p class="text-sm font-medium text-amber-800">
                            El stock no se modifica desde esta pantalla. Cualquier ajuste debe realizarse desde el
                            módulo de
                            almacén.
                        </p>
                    </div>

                    {{-- Acciones --}}
                    <div
                        class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:items-center sm:justify-between">
                        <button type="button" wire:click="$parent.desactivarModoEdicion(null)"
                            class="h-12 rounded-2xl border border-slate-300 bg-white px-6 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                            Cancelar
                        </button>

                        <button type="button" wire:click='guardarCambios'
                            class="h-12 rounded-2xl bg-slate-900 px-6 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800">
                            Guardar cambios
                        </button>
                    </div>

                </form>
            </div>
        @endif


    </div>
</div>
