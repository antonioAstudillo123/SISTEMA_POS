<div>
    <div class="space-y-6 p-5">
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <!-- Formulario principal -->
            <div class="xl:col-span-2 bg-white border border-slate-200 rounded-2xl shadow-sm">
                <div class="p-6">
                    <h2 class="text-lg font-semibold text-slate-900">
                        Registrar ajuste de inventario
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Selecciona el producto, captura el stock físico y registra el motivo del ajuste.
                    </p>

                    <div class="mt-6 space-y-5">
                        <!-- Buscar producto -->
                        <div>
                            @include('almacen.layouts.buscador-producto')
                        </div>

                        <!-- Producto seleccionado -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Producto seleccionado
                            </label>
                            <input type="text" placeholder="Seleccione un producto" readonly
                                wire:model='productoSeleccionado'
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-500 placeholder:text-slate-400 focus:outline-none">


                            <div>
                                @error('productoSeleccionado')
                                    <span class="text-red-500"> {{ $message }} </span>
                                @enderror
                            </div>


                        </div>

                        <!-- Stock actual / stock físico -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Stock actual en sistema
                                </label>
                                <input type="number" placeholder="0" readonly wire:model='stockActual'
                                    class="w-full rounded-xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Stock físico contado
                                </label>
                                <input type="number" placeholder="Ejemplo: 13" wire:model.live='stockFisico'
                                    class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100">


                                <div>
                                    @error('stockFisico')
                                        <span class="text-red-500"> {{ $message }} </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Diferencia calculada -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Diferencia calculada
                            </label>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
                                    <p class="text-xs font-medium text-slate-400 uppercase tracking-wide">
                                        Diferencia
                                    </p>
                                    <p class="mt-2 text-xl font-semibold text-slate-900">
                                        {{ $this->diferencia ?? 'N/D' }}
                                    </p>
                                </div>

                                <div class="rounded-xl bg-slate-50 border border-slate-200 p-4">
                                    <p class="text-xs font-medium text-slate-400 uppercase tracking-wide">
                                        Tipo de movimiento
                                    </p>
                                    <p class="mt-2 text-sm font-semibold text-slate-900">
                                        {{ $this->tipoMovimiento ?? 'Sin cambios' }}
                                    </p>
                                </div>

                                <div class="rounded-xl bg-emerald-50 border border-emerald-100 p-4">
                                    <p class="text-xs font-medium text-emerald-600 uppercase tracking-wide">
                                        Stock final
                                    </p>
                                    <p class="mt-2 text-xl font-semibold text-emerald-700">
                                        {{ $this->stockFinal ?? 'N/D' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Motivo -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Motivo del ajuste
                            </label>
                            <select wire:model='motivoAjuste'
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100">
                                <option value="">Selecciona un motivo</option>
                                <option value="CONTEO_FISICO">Conteo físico</option>
                                <option value="ERROR_CAPTURA">Error de captura</option>
                                <option value="MERMA">Merma</option>
                                <option value="PRODUCTO_DEFECTUOSO">Producto defectuoso</option>
                                <option value="ROBO_PERDIDA">Robo o pérdida</option>
                                <option value="CADUCIDAD">Caducidad</option>
                                <option value="OTRO">Otro</option>
                            </select>


                            <div>
                                @error('motivoAjuste')
                                    <span class="text-red-500"> {{ $message }} </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Observaciones -->
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Observaciones <span class="text-slate-400 font-normal">(opcional)</span>
                            </label>
                            <textarea rows="4" placeholder="Ejemplo: Diferencia detectada durante conteo físico del almacén..."
                                wire:model='observaciones'
                                class="w-full resize-none rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100"></textarea>
                        </div>

                        <!-- Acciones -->
                        <div class="flex justify-end gap-3 pt-3">
                            <button type="button" wire:click='limpiarData'
                                class="rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-medium text-slate-700 hover:bg-slate-50">
                                Limpiar
                            </button>

                            <button type="button" wire:click='registrarAjuste'
                                class="rounded-xl bg-emerald-600 px-5 py-3 text-sm font-medium text-white shadow-sm hover:bg-emerald-700">
                                Registrar ajuste
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panel derecho -->
            <div class="space-y-6">
                <!-- Resumen -->
                <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6">
                    <h3 class="text-sm font-semibold text-slate-900">
                        Resumen del ajuste
                    </h3>
                    <p class="mt-1 text-xs text-slate-500">
                        Vista previa antes de registrar el movimiento.
                    </p>

                    <div class="mt-5 space-y-4">
                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-xs font-medium text-slate-400 uppercase tracking-wide">
                                Producto
                            </p>
                            <p class="mt-2 text-sm font-semibold text-slate-900">
                                {{ $this->nombreProducto ?? 'N/D' }}
                            </p>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="rounded-xl bg-slate-50 p-4">
                                <p class="text-xs font-medium text-slate-400 uppercase tracking-wide">
                                    Stock sistema
                                </p>
                                <p class="mt-2 text-lg font-semibold text-slate-900">
                                    {{ $this->stockActual ?? 'N/D' }}
                                </p>
                            </div>

                            <div class="rounded-xl bg-slate-50 p-4">
                                <p class="text-xs font-medium text-slate-400 uppercase tracking-wide">
                                    Stock físico
                                </p>
                                <p class="mt-2 text-lg font-semibold text-slate-900">
                                    {{ $this->stockFisico ?? 'N/D' }}
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="rounded-xl bg-amber-50 p-4">
                                <p class="text-xs font-medium text-amber-600 uppercase tracking-wide">
                                    Diferencia
                                </p>
                                <p class="mt-2 text-lg font-semibold text-amber-700">
                                    {{ $this->diferencia ?? 'N/D' }}
                                </p>
                            </div>

                            <div class="rounded-xl bg-emerald-50 p-4">
                                <p class="text-xs font-medium text-emerald-600 uppercase tracking-wide">
                                    Stock final
                                </p>
                                <p class="mt-2 text-lg font-semibold text-emerald-700">
                                    {{ $this->stockFinal ?? 'N/D' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Regla del módulo -->
                <div class="rounded-2xl border border-amber-300 bg-amber-50 p-5">
                    <h3 class="text-sm font-semibold text-amber-800">
                        Regla del módulo
                    </h3>
                    <p class="mt-3 text-sm leading-6 text-amber-700">
                        Este submódulo solo corrige diferencias entre el stock registrado en sistema
                        y el stock físico real. Cada ajuste debe quedar respaldado con un motivo y
                        una observación cuando sea necesario.
                    </p>
                </div>

                <!-- Nota operativa -->
                <div class="rounded-2xl border border-sky-200 bg-sky-50 p-5">
                    <h3 class="text-sm font-semibold text-sky-800">
                        Nota operativa
                    </h3>
                    <p class="mt-3 text-sm leading-6 text-sky-700">
                        Si el stock físico es mayor, el sistema registrará una entrada por ajuste.
                        Si es menor, registrará una salida por ajuste.
                    </p>
                </div>
            </div>
        </div>

        <!-- Historial -->
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="p-6">
                <h2 class="text-lg font-semibold text-slate-900">
                    Últimos ajustes registrados
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Historial reciente de correcciones manuales de inventario.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full border-t border-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Fecha
                            </th>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Producto
                            </th>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Motivo
                            </th>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Sistema
                            </th>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Físico
                            </th>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Diferencia
                            </th>
                            <th
                                class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Stock final
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse ($this->ultimosMovimientos as $movimiento)
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $movimiento->created_at->diffForHumans() }}
                                </td>

                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    {{ $movimiento->producto->nombre }}
                                </td>

                                <td class="px-6 py-4">
                                    <span
                                        class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">
                                        {{ $movimiento->motivo }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-sm font-semibold text-gray-900">
                                    {{ $movimiento->stock_anterior }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $movimiento->stock_nuevo }}
                                </td>

                                <td class="px-6 py-4 text-sm font-semibold text-gray-900">
                                    {{ $movimiento->cantidad }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $movimiento->stock_nuevo }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-16">
                                    <div class="flex flex-col items-center justify-center text-center">
                                        <div
                                            class="mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-slate-100">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-slate-400"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    stroke-width="1.5"
                                                    d="M9 17v-2m3 2v-4m3 4v-6m3 8H6a2 2 0 01-2-2V7a2 2 0 012-2h12a2 2 0 012 2v10a2 2 0 01-2 2z" />
                                            </svg>
                                        </div>

                                        <h3 class="text-sm font-semibold text-slate-900">
                                            No hay ajustes de inventario registrados
                                        </h3>

                                        <p class="mt-2 max-w-sm text-sm text-slate-500">
                                            Los movimientos de ajuste que realices para corregir diferencias
                                            de inventario aparecerán en esta sección.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
