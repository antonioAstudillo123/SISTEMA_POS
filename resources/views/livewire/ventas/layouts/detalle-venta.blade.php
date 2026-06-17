<div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 px-3 py-4 sm:px-4">
    <div class="flex max-h-[92vh] w-full max-w-4xl flex-col overflow-hidden rounded-xl bg-white shadow-xl">

        <!-- Header -->
        <div class="flex items-start justify-between gap-4 border-b border-gray-200 px-4 py-4 sm:px-6">
            <div>
                <h2 class="text-base font-bold text-gray-900 sm:text-lg">Detalle de venta</h2>
                <p class="mt-1 text-xs text-gray-500 sm:text-sm">
                    Consulta la información completa de la venta.
                </p>
            </div>

            <button wire:click="cerrarVerDetalle" class="shrink-0 text-gray-400 hover:text-gray-600">
                ✕
            </button>
        </div>

        <!-- Body con scroll -->
        <div class="flex-1 space-y-5 overflow-y-auto px-4 py-4 sm:px-6 sm:py-5">

            <!-- Datos generales -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <p class="text-xs text-gray-500 sm:text-sm">Folio</p>
                    <p class="mt-1 break-all text-sm font-semibold text-gray-900 sm:text-base">{{ $form->folio }}</p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 sm:text-sm">Fecha</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900 sm:text-base">
                        {{ $form->fecha->format('d/m/Y') }}</p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 sm:text-sm">Método de pago</p>
                    <span
                        class="mt-1 inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700 ring-1 ring-green-600/20">
                        {{ Str::title($form->metodoPago) }}
                    </span>
                </div>

                <div>
                    <p class="text-xs text-gray-500 sm:text-sm">Caja</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900 sm:text-base">Caja # {{ $form->caja }}</p>
                </div>

                <div>
                    <p class="text-xs text-gray-500 sm:text-sm">Cajero</p>
                    <p class="mt-1 text-sm font-semibold text-gray-900 sm:text-base">{{ $form->cajero }}</p>
                </div>
            </div>

            <!-- Tabla -->
            <div class="overflow-hidden rounded-lg border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                    Producto
                                </th>
                                <th
                                    class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wide text-gray-500">
                                    Cantidad
                                </th>
                                <th
                                    class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                                    Precio
                                </th>
                                <th
                                    class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">
                                    Importe
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 bg-white">
                            @foreach ($this->form->productos as $producto)
                                <tr>
                                    <td class="px-4 py-4 text-sm font-medium text-gray-900">
                                        {{ $producto['nombre_producto'] }}
                                    </td>
                                    <td class="px-4 py-4 text-center text-sm text-gray-700">{{ $producto['cantidad'] }}
                                    </td>
                                    <td class="px-4 py-4 text-right text-sm text-gray-700">
                                        ${{ format_money($producto['precio_unitario']) }}</td>
                                    <td class="px-4 py-4 text-right text-sm font-semibold text-gray-900">
                                        ${{ format_money($producto['subtotal']) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Resumen -->
            <div class="ml-auto w-full max-w-sm space-y-3 rounded-lg border border-gray-200 bg-gray-50 p-4">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Subtotal</span>
                    <span class="font-medium text-gray-900">${{ format_money($form->subtotal) }}</span>
                </div>

                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Descuento</span>
                    <span class="font-medium text-gray-900">${{ format_money($form->descuento) }}</span>
                </div>

                <div class="flex justify-between border-t border-gray-200 pt-3 text-base">
                    <span class="font-semibold text-gray-900">Total</span>
                    <span class="text-lg font-bold text-gray-900">${{ format_money($form->total) }}</span>
                </div>

                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Monto recibido</span>
                    <span class="font-medium text-gray-900">${{ format_money($form->montoRecibido) }}</span>
                </div>

                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Cambio</span>
                    <span class="font-medium text-gray-900">${{ format_money($form->cambio) }}</span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="flex justify-end border-t border-gray-200 px-4 py-4 sm:px-6">
            <button wire:click="cerrarVerDetalle"
                class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-800">
                Cerrar
            </button>
        </div>
    </div>
</div>
