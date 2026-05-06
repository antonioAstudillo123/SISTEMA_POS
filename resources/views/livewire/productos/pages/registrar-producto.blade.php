<div>
    <div class="min-h-screen bg-slate-100">
        <div class="mx-auto max-w-7xl px-6 py-8">

            <!-- Header -->
            <div class="mb-8 flex items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-semibold text-slate-950">
                        Registrar producto
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Crea un nuevo producto y registra su inventario inicial.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <button type="button"
                        class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
                        Cancelar
                    </button>

                    <button type="submit" form="form-registrar-producto"
                        class="rounded-xl bg-slate-950 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800">
                        Registrar producto
                    </button>
                </div>
            </div>

            <form id="form-registrar-producto" class="grid grid-cols-1 gap-6 lg:grid-cols-3">

                <!-- Columna principal -->
                <div class="space-y-6 lg:col-span-2">

                    <!-- Información general -->
                    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="mb-6">
                            <h2 class="text-lg font-semibold text-slate-950">
                                Información general
                            </h2>
                            <p class="mt-1 text-sm text-slate-500">
                                Datos principales para identificar el producto.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Nombre
                                </label>
                                <input type="text" placeholder="Ej. Frijol Negro Querétaro (1kg)"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-slate-500 focus:ring-4 focus:ring-slate-100">
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    SKU
                                </label>
                                <input type="text" placeholder="Ej. PROD-4493-IALH"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-slate-500 focus:ring-4 focus:ring-slate-100">
                            </div>

                            <div class="md:col-span-2">
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Descripción
                                </label>
                                <textarea rows="4" placeholder="Describe brevemente el producto..."
                                    class="w-full resize-none rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-slate-500 focus:ring-4 focus:ring-slate-100"></textarea>
                            </div>
                        </div>
                    </section>

                    <!-- Inventario y venta -->
                    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="mb-6">
                            <h2 class="text-lg font-semibold text-slate-950">
                                Inventario y venta
                            </h2>
                            <p class="mt-1 text-sm text-slate-500">
                                Define el precio, presentación y existencia inicial.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Stock inicial
                                </label>
                                <input type="number" min="0" placeholder="0"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-slate-500 focus:ring-4 focus:ring-slate-100">
                                <p class="mt-2 text-xs text-slate-500">
                                    Si es mayor a 0, se registrará una entrada de inventario.
                                </p>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Precio
                                </label>
                                <input type="number" step="0.01" min="0" placeholder="0.00"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-slate-500 focus:ring-4 focus:ring-slate-100">
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Presentación
                                </label>
                                <input type="text" placeholder="Ej. Caja x12"
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-slate-500 focus:ring-4 focus:ring-slate-100">
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Columna lateral -->
                <aside class="space-y-6">

                    <!-- Clasificación -->
                    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="mb-6">
                            <h2 class="text-lg font-semibold text-slate-950">
                                Clasificación
                            </h2>
                            <p class="mt-1 text-sm text-slate-500">
                                Organiza el producto dentro del catálogo.
                            </p>
                        </div>

                        <div class="space-y-5">
                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Categoría
                                </label>
                                <select
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-500 focus:ring-4 focus:ring-slate-100">
                                    <option disabled selected value="">Selecciona una categoría</option>
                                    @foreach ($categorias as $categoria)
                                        <option value="{{ $categoria->id }}">{{ $categoria->categoria }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-medium text-slate-700">
                                    Marca
                                </label>
                                <select
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-slate-500 focus:ring-4 focus:ring-slate-100">
                                    <option disabled selected value="">Selecciona una marca</option>
                                    @foreach ($marcas as $marca)
                                        <option value="{{ $marca->id }}">{{ $marca->marca }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <p class="text-sm font-medium text-slate-800">
                                            Producto activo
                                        </p>
                                        <p class="mt-1 text-xs text-slate-500">
                                            Si está activo, podrá venderse en el punto de venta.
                                        </p>
                                    </div>

                                    <label class="relative inline-flex cursor-pointer items-center">
                                        <input type="checkbox" checked class="peer sr-only">
                                        <div
                                            class="h-6 w-11 rounded-full bg-slate-300 transition peer-checked:bg-slate-950">
                                        </div>
                                        <div
                                            class="absolute left-1 top-1 h-4 w-4 rounded-full bg-white transition peer-checked:translate-x-5">
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Resumen -->
                    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="mb-6">
                            <h2 class="text-lg font-semibold text-slate-950">
                                Vista previa
                            </h2>
                            <p class="mt-1 text-sm text-slate-500">
                                Así se visualizará el producto dentro del catálogo.
                            </p>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                            <div class="mb-5 flex items-start justify-between gap-4">
                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                        Producto
                                    </p>
                                    <h3 class="mt-1 text-base font-semibold text-slate-950">
                                        Frijol Negro Querétaro
                                    </h3>
                                </div>

                                <span
                                    class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200">
                                    Activo
                                </span>
                            </div>

                            <div class="space-y-3 text-sm">
                                <div class="flex items-center justify-between gap-4">
                                    <span class="text-slate-500">SKU</span>
                                    <span class="font-medium text-slate-900">PROD-4493-IALH</span>
                                </div>

                                <div class="flex items-center justify-between gap-4">
                                    <span class="text-slate-500">Categoría</span>
                                    <span class="font-medium text-slate-900">Abarrotes</span>
                                </div>

                                <div class="flex items-center justify-between gap-4">
                                    <span class="text-slate-500">Marca</span>
                                    <span class="font-medium text-slate-900">Genérica</span>
                                </div>

                                <div class="flex items-center justify-between gap-4">
                                    <span class="text-slate-500">Presentación</span>
                                    <span class="font-medium text-slate-900">Caja x12</span>
                                </div>

                                <div class="border-t border-dashed border-slate-200 pt-3">
                                    <div class="flex items-center justify-between gap-4">
                                        <span class="text-slate-500">Precio venta</span>
                                        <span class="text-base font-semibold text-slate-950">$380.94</span>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between gap-4">
                                    <span class="text-slate-500">Stock inicial</span>
                                    <span class="font-medium text-slate-900">3 unidades</span>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 rounded-xl border border-slate-200 bg-white p-4">
                            <p class="text-xs leading-5 text-slate-500">
                                Esta vista previa ayuda a verificar la información principal antes de registrar el
                                producto.
                            </p>
                        </div>
                    </section>

                    <!-- Acciones rápidas -->
                    <section class="rounded-2xl bg-slate-950 p-6 text-white shadow-sm">
                        <h2 class="text-lg font-semibold">
                            Acciones
                        </h2>
                        <p class="mt-1 text-sm text-slate-300">
                            Finaliza o descarta el registro del producto.
                        </p>

                        <div class="mt-6 space-y-3">
                            <button type="submit" form="form-registrar-producto"
                                class="w-full rounded-xl bg-white px-4 py-3 text-sm font-semibold text-slate-950 transition hover:bg-slate-100">
                                Registrar producto
                            </button>

                            <button type="button"
                                class="w-full rounded-xl border border-white/20 px-4 py-3 text-sm font-medium text-white transition hover:bg-white/10">
                                Cancelar
                            </button>
                        </div>
                    </section>

                </aside>
            </form>
        </div>
    </div>
</div>
