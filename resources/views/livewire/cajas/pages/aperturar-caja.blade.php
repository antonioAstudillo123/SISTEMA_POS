<div>
    <div class="min-h-screen bg-slate-100 px-8 py-8">
        {{-- Header --}}
        <div class="mb-8 flex items-start justify-between">
            <div>
                <h1 class="text-3xl font-bold text-slate-950">
                    Apertura de caja
                </h1>
                <p class="mt-2 text-slate-600">
                    Registra el monto inicial para comenzar operaciones en el punto de venta.
                </p>
            </div>

            <div class="flex gap-3">
                <button type="button" wire:click="cancelar"
                    class="rounded-xl border border-slate-300 bg-white px-6 py-3 font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                    Cancelar
                </button>

                <button type="button" wire:click="aperturarCaja"
                    class="rounded-xl bg-slate-950 px-6 py-3 font-semibold text-white shadow-sm transition hover:bg-slate-800">
                    Aperturar caja
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-8 xl:grid-cols-3">
            {{-- Formulario principal --}}
            <div class="xl:col-span-2">
                <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="border-b border-slate-200 px-8 py-6">
                        <h2 class="text-2xl font-bold text-slate-950">
                            Información de apertura
                        </h2>
                        <p class="mt-2 text-slate-600">
                            Captura los datos iniciales de la caja antes de comenzar a vender.
                        </p>
                    </div>

                    <div class="space-y-6 px-8 py-8">
                        {{-- Monto inicial --}}
                        <div>
                            <label class="mb-2 block font-semibold text-slate-800">
                                Monto inicial
                            </label>

                            <div class="relative">


                                <input type="number" step="0.01" min="0"
                                    wire:model.change.live="montoInicial" placeholder="Ej. 500.00"
                                    class="w-full rounded-xl border border-slate-300 bg-white py-4 pl-9 pr-4 text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10">
                            </div>

                            @error('montoInicial')
                                <p class="mt-2 text-sm font-medium text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Observaciones --}}
                        <div>
                            <label class="mb-2 block font-semibold text-slate-800">
                                Observaciones de apertura
                            </label>

                            <textarea rows="5" wire:model.change.live="observacionesApertura"
                                placeholder="Ej. Inicio de turno matutino con fondo de cambio completo..."
                                class="w-full resize-none rounded-xl border border-slate-300 bg-white px-4 py-4 text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-slate-900 focus:ring-2 focus:ring-slate-900/10"></textarea>

                            @error('observacionesApertura')
                                <p class="mt-2 text-sm font-medium text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Panel lateral --}}
            <div class="space-y-6">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="text-xl font-bold text-slate-950">
                        Resumen
                    </h2>

                    <p class="mt-2 text-slate-600">
                        Verifica los datos antes de aperturar la caja.
                    </p>

                    <div class="mt-6 space-y-4">
                        <div class="flex items-center justify-between border-b border-dashed border-slate-200 pb-3">
                            <span class="text-slate-600">Monto inicial</span>
                            <span class="font-bold text-slate-950">
                                ${{ format_money($this->montoInicial) }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between border-b border-dashed border-slate-200 pb-3">
                            <span class="text-slate-600">Estado inicial</span>
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-sm font-semibold text-emerald-700">
                                Activa
                            </span>
                        </div>



                        <div class="flex items-center justify-between">
                            <span class="text-slate-600">Fecha de apertura</span>
                            <span class="font-semibold text-slate-900">
                                Automática
                            </span>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl bg-slate-950 p-6 text-white shadow-sm">
                    <h2 class="text-xl font-bold">
                        Importante
                    </h2>

                    <p class="mt-2 text-slate-300">
                        Solo puede existir una caja abierta a la vez. Una vez aperturada, las ventas quedarán asociadas
                        a
                        esta caja.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
