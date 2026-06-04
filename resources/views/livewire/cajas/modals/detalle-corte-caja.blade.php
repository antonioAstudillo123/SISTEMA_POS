<div x-data="modal_detalle" x-cloak x-on:abrir-modal-detalle.window="configurarYMostrar($event)">
    <div x-show="open" class="fixed inset-0 z-50 overflow-y-auto bg-black/50 p-4" ">

        <div class="flex min-h-full items-center justify-center">
            <div class="w-full max-w-4xl rounded-lg bg-white shadow-xl">

                <!-- Header -->
                <div class="flex items-center justify-between border-b px-6 py-4">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900">
                            Detalle del corte de caja
                        </h2>
                        <p class="text-sm text-gray-500">
                            Información completa del arqueo realizado.
                        </p>
                    </div>

                    <button wire:click='cerrarModal' class="text-gray-400 transition hover:text-gray-700">
                        ✕
                    </button>
                </div>

                <div x-show='spinner' class="flex items-center justify-center py-8">
                    <div class="h-10 w-10 animate-spin rounded-full border-4 border-slate-200 border-t-slate-900">
                    </div>
                </div>

                <!-- Body -->
                <div x-show='!spinner' class="max-h-[70vh] overflow-y-auto p-6">



                    <!-- Información general -->
                    <div>
                        <h3 class="mb-3 text-sm font-semibold uppercase tracking-wide text-gray-500">
                            Información general
                        </h3>

                        <div class="grid gap-4 md:grid-cols-3">
                            <div>
                                <p class="text-xs text-gray-500">Fecha apertura</p>
                                <p x-text="fechaApertura" class="font-medium">

                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500">Fecha cierre</p>
                                <p x-text="fechaCierre" class="font-medium">
                                    01/06/2026 06:00 PM
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500">Estado</p>
                                <span class="rounded-full bg-green-100 px-3 py-1 text-sm text-green-700">
                                    Cerrada
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Usuarios -->
                    <div>
                        <h3 class="mb-3 text-sm font-semibold uppercase tracking-wide text-gray-500">
                            Responsables
                        </h3>

                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <p class="text-xs text-gray-500">
                                    Usuario apertura
                                </p>

                                <p x-text="usuarioApertura" class="font-medium">
                                    Antonio Astudillo
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500">
                                    Usuario cierre
                                </p>

                                <p x-text="usuarioCierre" class="font-medium">
                                    Antonio Astudillo
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Resumen monetario -->
                    <div>
                        <h3 class="mb-3 text-sm font-semibold uppercase tracking-wide text-gray-500">
                            Resumen monetario
                        </h3>

                        <div class="grid gap-4 md:grid-cols-5">

                            <div class="rounded-lg border p-4">
                                <p class="text-xs text-gray-500">
                                    Monto inicial
                                </p>

                                <p x-text="montoInicial" class="mt-1 text-lg font-semibold">
                                    $500.00
                                </p>
                            </div>

                            <div class="rounded-lg border p-4">
                                <p class="text-xs text-gray-500">
                                    Ventas
                                </p>

                                <p x-text="ventas" class="mt-1 text-lg font-semibold">
                                    $2,361.25
                                </p>
                            </div>

                            <div class="rounded-lg border p-4">
                                <p class="text-xs text-gray-500">
                                    Total esperado
                                </p>

                                <p x-text="totalEsperado" class="mt-1 text-lg font-semibold">
                                    $2,861.25
                                </p>
                            </div>

                            <div class="rounded-lg border p-4">
                                <p class="text-xs text-gray-500">
                                    Conteo físico
                                </p>

                                <p x-text="conteoFisico" class="mt-1 text-lg font-semibold">
                                    $2,850.00
                                </p>
                            </div>

                            <div class="rounded-lg border p-4">
                                <p class="text-xs text-gray-500">
                                    Diferencia
                                </p>

                                <p x-text="diferencia" class="mt-1 text-lg font-semibold"
                                    :class="{
                                        'text-red-600': diferenciaValor < 0,
                                        'text-green-600': diferenciaValor >
                                            0,
                                        'text-blue-600': diferenciaValor == 0
                                    }">
                                </p>
                            </div>

                        </div>
                    </div>

                    <!-- Observaciones -->
                    <div>
                        <h3 class="mb-3 text-sm font-semibold uppercase tracking-wide text-gray-500">
                            Observaciones
                        </h3>

                        <div class="space-y-4">

                            <div class="rounded-lg border p-4">
                                <p class="mb-2 text-sm font-medium">
                                    Apertura
                                </p>

                                <p x-text="comentariosApertura" class="text-sm text-gray-600">
                                    Se inicia turno con efectivo completo.
                                </p>
                            </div>

                            <div class="rounded-lg border p-4">
                                <p class="mb-2 text-sm font-medium">
                                    Cierre
                                </p>

                                <p x-text="comentariosCierre" class="text-sm text-gray-600">
                                    Diferencia detectada durante el arqueo.
                                </p>
                            </div>

                        </div>
                    </div>

                </div>

                <!-- Footer -->
                <div class="flex justify-end border-t px-6 py-4">
                    <button wire:click='cerrarModal'
                        class="rounded-lg border px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Cerrar
                    </button>
                </div>

            </div>
        </div>
    </div>

</div>
