<div>
    <div class="space-y-6">
        <!-- Header -->
        <div>
            <h1 class="text-2xl font-bold text-slate-950">Cerrar caja</h1>
            <p class="mt-1 text-sm text-slate-600">
                Registra el conteo físico del dinero en caja y compara contra el monto esperado por el sistema.
            </p>
        </div>

        <!-- Card principal -->
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <!-- Hero -->
            <div class="border-b border-slate-200 px-8 py-10 text-center">
                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-amber-50">
                    <svg class="h-10 w-10 text-amber-600" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 6v6l4 2m6-2a10 10 0 1 1-20 0 10 10 0 0 1 20 0Z" />
                    </svg>
                </div>

                <h2 class="mt-5 text-2xl font-bold text-slate-950">
                    Cierre de caja
                </h2>

                <p class="mx-auto mt-3 max-w-2xl text-sm leading-6 text-slate-600">
                    Verifica el efectivo físico disponible antes de cerrar la caja. Una vez cerrada,
                    no se podrán registrar más ventas sobre esta apertura.
                </p>
            </div>

            <!-- Resumen -->
            <div class="px-8 py-8">
                <h3 class="text-lg font-bold text-slate-950">
                    Resumen de la caja activa
                </h3>

                <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 px-5 py-4">
                        <p class="text-sm font-medium text-slate-500">Monto inicial</p>
                        <p class="mt-2 text-2xl font-bold text-slate-950">${{ format_money($this->montoInicial) }}</p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 px-5 py-4">
                        <p class="text-sm font-medium text-slate-500">Ventas en efectivo</p>
                        <p class="mt-2 text-2xl font-bold text-slate-950">${{ format_money($this->ventasEfectivo) }}</p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 px-5 py-4">
                        <p class="text-sm font-medium text-slate-500">Monto esperado</p>
                        <p class="mt-2 text-2xl font-bold text-slate-950">${{ format_money($this->montoEsperado) }}</p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 px-5 py-4">
                        <p class="text-sm font-medium text-slate-500">Estado</p>
                        <span
                            class="mt-3 inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                            {{ $estatus }}
                        </span>
                    </div>
                </div>

                <!-- Datos caja -->
                <div class="mt-6 grid gap-4 md:grid-cols-2">
                    <div class="rounded-xl border border-slate-200 bg-white px-5 py-4">
                        <p class="text-sm font-medium text-slate-500">Usuario apertura</p>
                        <p class="mt-1 font-bold text-slate-950">Antonio Astudillo</p>
                        <p class="text-sm text-slate-500">Cajero</p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-white px-5 py-4">
                        <p class="text-sm font-medium text-slate-500">Fecha de apertura</p>
                        <p class="mt-1 font-bold text-slate-950">{{ $fechaApertura }}</p>
                    </div>
                </div>

                <!-- Formulario cierre -->
                <div class="mt-8 rounded-2xl border border-slate-200 bg-slate-50 p-6">
                    <h3 class="text-lg font-bold text-slate-950">
                        Datos del cierre
                    </h3>

                    <div class="mt-6 grid gap-5 md:grid-cols-2">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700">
                                Conteo físico
                            </label>
                            <div class="mt-2 relative">
                                <span
                                    class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-500">
                                    $
                                </span>
                                <input type="number" step="0.01" min="0" placeholder="0.00"
                                    wire:model.live.blur='montoFisico'
                                    class="w-full rounded-xl border border-slate-300 bg-white py-3 pl-8 pr-4 text-sm font-semibold text-slate-950 outline-none transition focus:border-slate-900 focus:ring-4 focus:ring-slate-200">
                            </div>
                            <p class="mt-2 text-xs text-slate-500">
                                Ingresa el dinero físico contado al finalizar el turno.
                            </p>
                        </div>

                        <div class="rounded-xl border border-blue-200 bg-blue-50 px-5 py-4">
                            <p class="text-sm font-semibold text-blue-900">Diferencia calculada</p>
                            <p class="mt-2 text-2xl font-bold text-blue-950">${{ format_money($this->diferencia) }}</p>
                            <p class="mt-1 text-xs text-blue-700">
                                La diferencia se calculará comparando el conteo físico contra el monto esperado.
                            </p>
                        </div>
                    </div>

                    <div class="mt-5">
                        <label class="block text-sm font-semibold text-slate-700">
                            Observaciones de cierre
                        </label>
                        <textarea rows="4" wire:model='observacionesCierre'
                            placeholder="Ejemplo: cierre sin diferencias, faltante detectado, efectivo revisado con supervisor..."
                            class="mt-2 w-full resize-none rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-950 outline-none transition placeholder:text-slate-400 focus:border-slate-900 focus:ring-4 focus:ring-slate-200"></textarea>
                    </div>
                </div>

                <!-- Advertencia -->
                <div class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4">
                    <div class="flex gap-3">
                        <div class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-amber-100">
                            <svg class="h-5 w-5 text-amber-700" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                            </svg>
                        </div>

                        <div>
                            <h4 class="font-bold text-amber-950">Importante</h4>
                            <p class="mt-1 text-sm leading-6 text-amber-800">
                                Al cerrar la caja, esta apertura quedará finalizada y las siguientes ventas requerirán
                                una nueva apertura de caja.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Botones -->
                <div class="mt-8 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <button type="button"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                        Cancelar
                    </button>

                    <button type="button" wire:click='cerrarCaja'
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-950 px-6 py-3 text-sm font-bold text-white transition hover:bg-slate-800">
                        Cerrar caja
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    </button>
                </div>
            </div>
        </section>
    </div>
</div>
