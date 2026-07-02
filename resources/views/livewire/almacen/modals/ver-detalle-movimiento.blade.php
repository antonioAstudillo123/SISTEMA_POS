<div class="fixed inset-0 z-50 flex items-end justify-center bg-slate-900/50 px-3 py-3 sm:items-center sm:px-4">
    <div
        class="flex max-h-[95vh] w-full max-w-3xl flex-col overflow-hidden rounded-t-2xl bg-white shadow-xl sm:rounded-2xl">
        <!-- Header -->
        <div class="flex items-start justify-between gap-4 border-b border-slate-200 px-4 py-4 sm:px-6 sm:py-5">
            <div class="min-w-0">
                <h2 class="truncate text-lg font-semibold text-slate-900 sm:text-xl">
                    Movimiento #{{ $movimientoIdM }}
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Detalle del movimiento registrado en el almacén.
                </p>
            </div>

            <button wire:click='cerrarVerDetalle'
                class="shrink-0 rounded-full p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-600">
                ✕
            </button>
        </div>

        <!-- Body -->
        <div class="overflow-y-auto px-4 py-5 sm:px-6 sm:py-6">
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Tipo</p>

                    @if ($tipoMovimientoM === 'ENTRADA')
                        <span
                            class="mt-2 inline-flex rounded-full bg-emerald-100 px-3 py-1 text-sm font-medium text-emerald-700">
                            {{ $tipoMovimientoM }}
                        </span>
                    @elseif ($tipoMovimientoM === 'AJUSTE')
                        <span
                            class="mt-2 inline-flex rounded-full bg-yellow-100 px-3 py-1 text-sm font-medium text-yellow-700">
                            {{ $tipoMovimientoM }}
                        </span>
                    @else
                        <span
                            class="mt-2 inline-flex rounded-full bg-red-100 px-3 py-1 text-sm font-medium text-red-700">
                            {{ $tipoMovimientoM }}
                        </span>
                    @endif
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Cantidad</p>
                    @if ($cantidadM < 0)
                        <p class="mt-2 text-2xl font-semibold text-red-600">{{ $cantidadM }}</p>
                    @else
                        <p class="mt-2 text-2xl font-semibold text-emerald-600">+{{ $cantidadM }}</p>
                    @endif

                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 sm:col-span-2 lg:col-span-1">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Fecha</p>
                    <p class="mt-2 text-sm font-medium text-slate-800">
                        {{ $fechaM->format('d M Y, h:i A') }}
                    </p>
                </div>
            </div>

            <div class="mt-5 rounded-xl border border-slate-200 p-4 sm:mt-6 sm:p-5">
                <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">
                    Producto
                </h3>

                <p class="mt-3 break-words text-base font-semibold text-slate-900 sm:text-lg">
                    {{ $productoNombreM }}
                </p>
                <p class="mt-1 break-all text-sm text-slate-500">
                    SKU: {{ $skuM }}
                </p>
            </div>

            <div class="mt-5 rounded-xl border border-slate-200 p-4 sm:mt-6 sm:p-5">
                <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-500">
                    Movimiento de stock
                </h3>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <p class="text-sm text-slate-500">Stock anterior</p>
                        <p class="mt-1 text-xl font-semibold text-slate-900">{{ $stockAnteriorM }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Movimiento</p>
                        @if ($movimientoM < 0)
                            <p class="mt-2 text-2xl font-semibold text-red-600">{{ $movimientoM }}</p>
                        @else
                            <p class="mt-2 text-2xl font-semibold text-emerald-600">+{{ $movimientoM }}</p>
                        @endif
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Stock posterior</p>
                        <p class="mt-1 text-xl font-semibold text-slate-900">{{ $stockPosteriorM }}</p>
                    </div>
                </div>
            </div>

            <div class="mt-5 grid grid-cols-1 gap-3 sm:mt-6 sm:grid-cols-2">
                <div class="rounded-xl border border-slate-200 p-4 sm:p-5">
                    <p class="text-sm font-semibold text-slate-500">Motivo</p>
                    <p class="mt-2 break-words text-sm font-medium text-slate-800">
                        {{ $motivoM }}
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 p-4 sm:p-5">
                    <p class="text-sm font-semibold text-slate-500">Usuario</p>
                    <p class="mt-2 break-words text-sm font-medium text-slate-800">
                        {{ $usuarioM }}
                    </p>
                </div>
            </div>

            <div class="mt-5 rounded-xl border border-slate-200 p-4 sm:mt-6 sm:p-5">
                <p class="text-sm font-semibold text-slate-500">Origen / Referencia</p>
                <p class="mt-2 break-words text-sm text-slate-800">
                    Venta # {{ $referenciaM }}
                </p>
            </div>

            <div class="mt-5 rounded-xl border border-slate-200 p-4 sm:mt-6 sm:p-5">
                <p class="text-sm font-semibold text-slate-500">Observaciones</p>
                <p class="mt-2 text-sm leading-6 text-slate-700">
                    {{ $observacionesM === '' ? 'N/D' : $observacionesM }}.
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="flex flex-col-reverse gap-2 border-t border-slate-200 px-4 py-4 sm:flex-row sm:justify-end sm:px-6">
            <button wire:click='cerrarVerDetalle'
                class="w-full rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-medium text-white hover:bg-slate-800 sm:w-auto">
                Cerrar
            </button>
        </div>
    </div>
</div>
