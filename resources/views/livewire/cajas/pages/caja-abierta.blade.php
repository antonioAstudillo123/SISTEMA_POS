<div class="min-h-screen bg-slate-100 px-8 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-950">
            Estado de caja
        </h1>

        <p class="mt-2 text-slate-600">
            Ya existe una caja abierta. Puedes continuar operando desde el punto de venta.
        </p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="px-8 py-10 text-center">
            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-emerald-50">
                <svg class="h-10 w-10 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>

            <h2 class="mt-6 text-3xl font-bold text-slate-950">
                Caja abierta
            </h2>

            <p class="mx-auto mt-3 max-w-2xl text-slate-600">
                Ya existe una caja abierta en este momento. Puedes continuar con las operaciones desde el punto de
                venta.
            </p>
        </div>

        <div class="border-t border-slate-200 px-8 py-8">
            <h3 class="text-xl font-bold text-slate-950">
                Información de la caja activa
            </h3>

            <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-4">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-sm font-medium text-slate-500">
                        Monto inicial
                    </p>

                    <p class="mt-2 text-2xl font-bold text-slate-950">
                        ${{ format_money($this->montoInicial) }}
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-sm font-medium text-slate-500">
                        Estado
                    </p>

                    <p class="mt-2">
                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-sm font-semibold text-emerald-700">
                            Abierta
                        </span>
                    </p>
                </div>


                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-sm font-medium text-slate-500">
                        Usuario apertura
                    </p>

                    <span class="block font-semibold text-slate-900">
                        Antonio Astudillo
                    </span>
                    <span class="text-sm text-slate-500">
                        Cajero
                    </span>
                </div>



                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-sm font-medium text-slate-500">
                        Fecha de apertura
                    </p>

                    <p class="mt-2 text-xl font-bold text-slate-950">
                        {{ $this->fechaApertura }}
                    </p>
                </div>
            </div>

            {{-- Observaciones --}}
            <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-6">
                <div class="flex items-start gap-3">
                    <div class="mt-1 flex h-10 w-10 items-center justify-center rounded-full bg-slate-200">
                        <svg class="h-5 w-5 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M7.5 8.25h9m-9 3h5.25M6.75 3.75h10.5A2.25 2.25 0 0 1 19.5 6v12a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 18V6a2.25 2.25 0 0 1 2.25-2.25Z" />
                        </svg>
                    </div>

                    <div class="flex-1">
                        <p class="text-sm font-semibold uppercase tracking-wide text-slate-500">
                            Observaciones de apertura
                        </p>

                        <p class="mt-2 leading-relaxed text-slate-700">
                            {{ $this->observacionesApertura }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-8">
                <a href="{{ route('ventas.registrar') }}"
                    class="flex w-full items-center justify-center gap-3 rounded-xl bg-slate-950 px-6 py-4 text-lg font-bold text-white shadow-sm transition hover:bg-slate-800">
                    Ir a punto de venta

                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <div class="mt-6 rounded-2xl border border-blue-200 bg-blue-50 p-5">
        <p class="font-bold text-blue-900">
            Importante
        </p>

        <p class="mt-1 text-blue-800">
            Solo puede existir una caja abierta a la vez. Para iniciar una nueva apertura,
            primero será necesario cerrar la caja actual.
        </p>
    </div>
</div>
