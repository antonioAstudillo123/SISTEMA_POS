<div x-data="main">
    <div class="p-6 space-y-6">
        <!-- Encabezado -->
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Historial de cortes de caja</h1>
                <p class="mt-1 text-sm text-gray-500">
                    Consulta los cortes de caja cerrados y revisa sus diferencias.
                </p>
            </div>
        </div>

        <!-- Filtros -->
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Fecha desde</label>
                    <input type="date" wire:model='fechaInicio'
                        class="mt-1 w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Fecha hasta</label>
                    <input type="date" wire:model='fechaFin'
                        class="mt-1 w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div class="flex items-end">
                    <button type="button" wire:click="$refresh"
                        class="w-full rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white hover:bg-gray-800">
                        Filtrar
                    </button>
                </div>

                <div class="flex items-end">
                    <button type="button" wire:click='limpiarFiltros'
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Limpiar
                    </button>
                </div>
            </div>
        </div>

        <!-- Resumen -->
        <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Cortes cerrados</p>
                <p class="mt-2 text-2xl font-semibold text-gray-900">{{ $this->informeCajasCerras->cortes_cerrados }}
                </p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Total esperado</p>
                <p class="mt-2 text-2xl font-semibold text-gray-900">
                    ${{ format_money($this->informeCajasCerras->total_esperado) }}</p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Total contado</p>
                <p class="mt-2 text-2xl font-semibold text-gray-900">
                    ${{ format_money($this->informeCajasCerras->total_contado) }}</p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-gray-500">Diferencia acumulada</p>
                @if ($this->informeCajasCerras->diferencia_acumulada < 0.0)
                    <p class="mt-2 text-2xl font-semibold text-red-600">
                        -${{ format_money($this->informeCajasCerras->diferencia_acumulada) }}</p>
                @else
                    <p class="mt-2 text-2xl font-semibold text-green-600">
                        ${{ format_money($this->informeCajasCerras->diferencia_acumulada) }}</p>
                @endif



            </div>
        </div>

        <!-- Tabla -->
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th
                                class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Apertura
                            </th>
                            <th
                                class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Cierre
                            </th>
                            <th
                                class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Inicial
                            </th>
                            <th
                                class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Ventas
                            </th>
                            <th
                                class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Esperado
                            </th>
                            <th
                                class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Conteo físico
                            </th>
                            <th
                                class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Diferencia
                            </th>
                            <th
                                class="px-4 py-3 text-center text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Estado
                            </th>
                            <th
                                class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                Acción
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse ($this->cajasCerradas as $caja)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-4 text-sm text-gray-700">
                                    {{ date('d/m/Y h:i:s A', strtotime($caja->fecha_apertura)) }}
                                </td>
                                <td class="px-4 py-4 text-sm text-gray-700">
                                    {{ date('d/m/Y h:i:s A', strtotime($caja->fecha_cierre)) }}
                                </td>
                                <td class="px-4 py-4 text-right text-sm text-gray-700">
                                    ${{ format_money($caja->monto_inicial) }}
                                </td>
                                <td class="px-4 py-4 text-right text-sm text-gray-700">
                                    ${{ format_money($caja->monto_final_esperado - $caja->monto_inicial) }}
                                </td>
                                <td class="px-4 py-4 text-right text-sm font-medium text-gray-900">
                                    ${{ format_money($caja->monto_final_esperado) }}
                                </td>
                                <td class="px-4 py-4 text-right text-sm text-gray-700">
                                    ${{ format_money($caja->conteo_fisico) }}
                                </td>
                                @if ($caja->diferencia < 0)
                                    <td class="px-4 py-4 text-right text-sm text-red-600">
                                        ${{ format_money($caja->diferencia) }}
                                    </td>
                                @endif


                                @if ($caja->diferencia > 0)
                                    <td class="px-4 py-4 text-right text-sm  text-green-600">
                                        ${{ format_money($caja->diferencia) }}
                                    </td>
                                @endif

                                @if ($caja->diferencia == 0.0)
                                    <td class="px-4 py-4 text-right text-sm  text-blue-600">
                                        ${{ format_money($caja->diferencia) }}
                                    </td>
                                @endif




                                <td class="px-4 py-4 text-center">
                                    <span
                                        class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                        Cerrada
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-right">
                                    <button type="button" x-on:click="abrirDetalleCorte({{ $caja->id }})"
                                        class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                                        Ver detalle
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <!-- Estado vacío -->
                            <div class="rounded-xl border border-dashed border-gray-300 bg-white p-10 shadow-sm">
                                <div class="flex flex-col items-center justify-center text-center">
                                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-gray-100">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-400"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 7.5A2.5 2.5 0 015.5 5h13A2.5 2.5 0 0121 7.5v9A2.5 2.5 0 0118.5 19h-13A2.5 2.5 0 013 16.5v-9z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 9h10M7 13h6" />
                                        </svg>
                                    </div>

                                    <h2 class="mt-4 text-lg font-semibold text-gray-900">
                                        No hay cortes de caja registrados
                                    </h2>

                                    <p class="mt-2 max-w-md text-sm text-gray-500">
                                        Aún no existen cortes de caja cerrados para mostrar en el historial.
                                        Cuando se realicen cierres de caja aparecerán aquí.
                                    </p>
                                </div>
                            </div>
                        @endforelse






                    </tbody>
                </table>
            </div>

            <!-- Paginador fake -->
            <div class="flex items-center justify-between border-t border-gray-200 px-4 py-3">
                {{ $this->cajasCerradas->links('vendor.livewire.paginador-pos') }}
            </div>
        </div>
    </div>



    @include('cajas.modals.detalle-corte-caja')
</div>


@script
    <script>
        Alpine.data('main', () => ({
            abrirDetalleCorte(corteId) {

                this.$dispatch('abrir-modal-detalle', {
                    id: corteId
                });
            }
        }));



        Alpine.data('modal_detalle', () => ({
            open: false,
            spinner: true,
            corteSeleccionadoId: 0,
            fechaApertura: '',
            fechaCierre: '',
            usuarioApertura: '',
            usuarioCierre: '',
            montoInicial: '',
            ventas: '',
            totalEsperado: '',
            conteoFisico: '',
            diferencia: '',
            comentariosApertura: '',
            comentariosCierre: '',
            diferenciaValor: '',

            async configurarYMostrar(event) {
                this.spinner = true;
                //Cachamos los datos que vienen desde Main usando event.detail
                this.corteSeleccionadoId = event.detail.id;
                this.open = true;
                resultado = await $wire.establecerDataCajaDetalle(this.corteSeleccionadoId);



                this.usuarioApertura = (resultado.usuario_apertura !== null) ? resultado.usuario_apertura
                    .name : 'N/D';
                this.usuarioCierre = (resultado.usuario_cierre !== null) ? resultado.usuario_cierre.name :
                    'N/D';


                this.diferenciaValor = Number(resultado.diferencia);

                this.fechaApertura = new Date(resultado.fecha_apertura).toLocaleString('es-MX', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                });

                this.fechaCierre = new Date(resultado.fecha_cierre).toLocaleString('es-MX', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                });


                this.montoInicial = Number(resultado.monto_inicial).toLocaleString('es-MX', {
                    style: 'currency',
                    currency: 'MXN',
                });

                this.ventas = Number(resultado.monto_final_esperado - resultado.monto_inicial)
                    .toLocaleString('es-MX', {
                        style: 'currency',
                        currency: 'MXN',
                    });

                this.totalEsperado = Number(resultado.monto_final_esperado).toLocaleString('es-MX', {
                    style: 'currency',
                    currency: 'MXN',
                });

                this.conteoFisico = Number(resultado.conteo_fisico).toLocaleString('es-MX', {
                    style: 'currency',
                    currency: 'MXN',
                });

                this.diferencia = Number(resultado.diferencia).toLocaleString('es-MX', {
                    style: 'currency',
                    currency: 'MXN',
                });

                this.comentariosApertura = resultado.observaciones_apertura ?? 'Sin observaciones';
                this.comentariosCierre = resultado.observaciones_cierre ?? 'Sin observaciones';

                this.spinner = false;
            },
            cerrarModal() {
                this.open = false;
            }
        }))
    </script>
@endscript
