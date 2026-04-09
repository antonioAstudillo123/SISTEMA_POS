<div>
    <div class="min-h-screen bg-slate-100">
        <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            <div class="mb-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">Punto de venta</h1>
                    <p class="text-sm text-slate-500">Gestiona la venta en curso y prepara el cobro del cliente.</p>
                </div>

                <div class="flex items-center gap-3">
                    <button type="button"
                        class="inline-flex items-center rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
                        Cancelar venta
                    </button>

                    <button type="button"
                        class="inline-flex items-center rounded-xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800">
                        Confirmar venta
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
                <!-- Columna principal -->
                <section class="xl:col-span-8 space-y-6">
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="mb-4 flex items-center justify-between">
                            <div>
                                <h2 class="text-lg font-semibold text-slate-900">Buscar productos</h2>
                                <p class="text-sm text-slate-500">Busca por nombre, SKU o código de barras.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 lg:grid-cols-[1fr_auto]">
                            <div>
                                <label for="busqueda"
                                    class="mb-2 block text-sm font-medium text-slate-700">Producto</label>
                                <div class="relative">
                                    <input id="busqueda" type="text" placeholder="Ej. Coca Cola 600 ml o SKU-001"
                                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 pr-12 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-200">
                                    <span
                                        class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4 text-slate-400">
                                        🔎
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-end">
                                <button type="button"
                                    class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-100 lg:w-auto">
                                    Escanear
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                            <div>
                                <h2 class="text-lg font-semibold text-slate-900">Productos agregados</h2>
                                <p class="text-sm text-slate-500">Productos actuales dentro de la venta en curso.</p>
                            </div>

                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                3 productos
                            </span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200 text-sm">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th class="px-5 py-3 text-left font-semibold text-slate-600">Producto</th>
                                        <th class="px-5 py-3 text-left font-semibold text-slate-600">SKU</th>
                                        <th class="px-5 py-3 text-right font-semibold text-slate-600">Precio</th>
                                        <th class="px-5 py-3 text-center font-semibold text-slate-600">Cantidad</th>
                                        <th class="px-5 py-3 text-right font-semibold text-slate-600">Importe</th>
                                        <th class="px-5 py-3 text-center font-semibold text-slate-600">Acciones</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-slate-100 bg-white">
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="px-5 py-4">
                                            <div class="font-medium text-slate-900">Coca Cola 600 ml</div>
                                            <div class="text-xs text-slate-500">Bebidas</div>
                                        </td>
                                        <td class="px-5 py-4 text-slate-600">SKU-001</td>
                                        <td class="px-5 py-4 text-right font-medium text-slate-700">$18.00</td>
                                        <td class="px-5 py-4">
                                            <div class="flex items-center justify-center gap-2">
                                                <button type="button"
                                                    class="h-9 w-9 rounded-lg border border-slate-300 bg-white text-slate-700 transition hover:bg-slate-100">−</button>
                                                <span
                                                    class="inline-flex min-w-[42px] justify-center rounded-lg bg-slate-100 px-3 py-2 font-semibold text-slate-800">2</span>
                                                <button type="button"
                                                    class="h-9 w-9 rounded-lg border border-slate-300 bg-white text-slate-700 transition hover:bg-slate-100">+</button>
                                            </div>
                                        </td>
                                        <td class="px-5 py-4 text-right font-semibold text-slate-900">$36.00</td>
                                        <td class="px-5 py-4">
                                            <div class="flex items-center justify-center">
                                                <button type="button"
                                                    class="rounded-lg px-3 py-2 text-sm font-medium text-red-600 transition hover:bg-red-50">Quitar</button>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr class="hover:bg-slate-50/70">
                                        <td class="px-5 py-4">
                                            <div class="font-medium text-slate-900">Sabritas Original</div>
                                            <div class="text-xs text-slate-500">Botanas</div>
                                        </td>
                                        <td class="px-5 py-4 text-slate-600">SKU-014</td>
                                        <td class="px-5 py-4 text-right font-medium text-slate-700">$20.00</td>
                                        <td class="px-5 py-4">
                                            <div class="flex items-center justify-center gap-2">
                                                <button type="button"
                                                    class="h-9 w-9 rounded-lg border border-slate-300 bg-white text-slate-700 transition hover:bg-slate-100">−</button>
                                                <span
                                                    class="inline-flex min-w-[42px] justify-center rounded-lg bg-slate-100 px-3 py-2 font-semibold text-slate-800">1</span>
                                                <button type="button"
                                                    class="h-9 w-9 rounded-lg border border-slate-300 bg-white text-slate-700 transition hover:bg-slate-100">+</button>
                                            </div>
                                        </td>
                                        <td class="px-5 py-4 text-right font-semibold text-slate-900">$20.00</td>
                                        <td class="px-5 py-4">
                                            <div class="flex items-center justify-center">
                                                <button type="button"
                                                    class="rounded-lg px-3 py-2 text-sm font-medium text-red-600 transition hover:bg-red-50">Quitar</button>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr class="hover:bg-slate-50/70">
                                        <td class="px-5 py-4">
                                            <div class="font-medium text-slate-900">Pan Blanco Bimbo</div>
                                            <div class="text-xs text-slate-500">Panadería</div>
                                        </td>
                                        <td class="px-5 py-4 text-slate-600">SKU-030</td>
                                        <td class="px-5 py-4 text-right font-medium text-slate-700">$42.00</td>
                                        <td class="px-5 py-4">
                                            <div class="flex items-center justify-center gap-2">
                                                <button type="button"
                                                    class="h-9 w-9 rounded-lg border border-slate-300 bg-white text-slate-700 transition hover:bg-slate-100">−</button>
                                                <span
                                                    class="inline-flex min-w-[42px] justify-center rounded-lg bg-slate-100 px-3 py-2 font-semibold text-slate-800">1</span>
                                                <button type="button"
                                                    class="h-9 w-9 rounded-lg border border-slate-300 bg-white text-slate-700 transition hover:bg-slate-100">+</button>
                                            </div>
                                        </td>
                                        <td class="px-5 py-4 text-right font-semibold text-slate-900">$42.00</td>
                                        <td class="px-5 py-4">
                                            <div class="flex items-center justify-center">
                                                <button type="button"
                                                    class="rounded-lg px-3 py-2 text-sm font-medium text-red-600 transition hover:bg-red-50">Quitar</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- Resumen -->
                <aside class="xl:col-span-4">
                    <div class="sticky top-6 space-y-6">
                        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="mb-4">
                                <h2 class="text-lg font-semibold text-slate-900">Resumen de venta</h2>
                                <p class="text-sm text-slate-500">Verifica importes antes de confirmar.</p>
                            </div>

                            <dl class="space-y-3 text-sm">
                                <div class="flex items-center justify-between text-slate-600">
                                    <dt>Subtotal</dt>
                                    <dd class="font-medium text-slate-800">$98.00</dd>
                                </div>
                                <div class="flex items-center justify-between text-slate-600">
                                    <dt>Descuento</dt>
                                    <dd class="font-medium text-slate-800">$0.00</dd>
                                </div>
                                <div
                                    class="flex items-center justify-between border-t border-dashed border-slate-200 pt-3 text-base font-semibold text-slate-900">
                                    <dt>Total</dt>
                                    <dd>$98.00</dd>
                                </div>
                            </dl>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="mb-4">
                                <h2 class="text-lg font-semibold text-slate-900">Cobro</h2>
                                <p class="text-sm text-slate-500">Captura el pago recibido del cliente.</p>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label for="metodo_pago"
                                        class="mb-2 block text-sm font-medium text-slate-700">Método de pago</label>
                                    <select id="metodo_pago"
                                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-200">
                                        <option>Efectivo</option>
                                        <option>Tarjeta</option>
                                        <option>Transferencia</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="monto_recibido"
                                        class="mb-2 block text-sm font-medium text-slate-700">Monto recibido</label>
                                    <input id="monto_recibido" type="number" step="0.01" placeholder="0.00"
                                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:border-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-200">
                                </div>

                                <div class="rounded-xl bg-emerald-50 px-4 py-4">
                                    <div class="text-sm text-emerald-700">Cambio calculado</div>
                                    <div class="mt-1 text-2xl font-bold tracking-tight text-emerald-800">$2.00</div>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-slate-900 p-5 text-white shadow-sm">
                            <div class="mb-3">
                                <h2 class="text-lg font-semibold">Acciones rápidas</h2>
                                <p class="text-sm text-slate-300">Finaliza o reinicia la venta en curso.</p>
                            </div>

                            <div class="space-y-3">
                                <button type="button"
                                    class="w-full rounded-xl bg-white px-4 py-3 text-sm font-semibold text-slate-900 transition hover:bg-slate-100">
                                    Confirmar venta
                                </button>

                                <button type="button"
                                    class="w-full rounded-xl border border-slate-700 px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-slate-800">
                                    Limpiar venta
                                </button>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</div>
