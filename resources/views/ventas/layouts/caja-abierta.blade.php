    <div class="min-h-screen bg-slate-100 px-8 py-8">
        <div class="mb-8 flex items-start justify-between">
            <div>
                <h1 class="text-3xl font-bold text-slate-950">
                    Apertura de caja
                </h1>
                <p class="mt-2 text-slate-600">
                    Consulta el estado actual de caja antes de comenzar operaciones.
                </p>
            </div>

            <a href=""
                class="rounded-xl bg-slate-950 px-6 py-3 font-semibold text-white shadow-sm transition hover:bg-slate-800">
                Ir a punto de venta
            </a>
        </div>

        <div class="grid grid-cols-1 gap-8 xl:grid-cols-3">
            <div class="xl:col-span-2">
                <div class="rounded-2xl border border-emerald-200 bg-white shadow-sm">
                    <div class="border-b border-emerald-100 bg-emerald-50 px-8 py-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-2xl font-bold text-emerald-900">
                                    Caja abierta actualmente
                                </h2>
                                <p class="mt-2 text-emerald-700">
                                    No puedes aperturar otra caja mientras esta siga activa.
                                </p>
                            </div>

                            <span class="rounded-full bg-emerald-100 px-4 py-2 text-sm font-bold text-emerald-700">
                                Abierta
                            </span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-6 px-8 py-8 md:grid-cols-2">
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <p class="text-sm font-medium text-slate-500">
                                Monto inicial
                            </p>
                            <p class="mt-2 text-2xl font-bold text-slate-950">
                                ${{ number_format(2500 ?? 0, 2) }}
                            </p>
                        </div>

                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <p class="text-sm font-medium text-slate-500">
                                Fecha de apertura
                            </p>
                            <p class="mt-2 text-lg font-bold text-slate-950">
                                {{ null ?? 'Sin fecha registrada' }}
                            </p>
                        </div>

                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <p class="text-sm font-medium text-slate-500">
                                Estado
                            </p>
                            <p class="mt-2 text-lg font-bold text-emerald-700">
                                {{ null ?? 'Abierta' }}
                            </p>
                        </div>

                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                            <p class="text-sm font-medium text-slate-500">
                                Observaciones
                            </p>
                            <p class="mt-2 text-slate-800">
                                {{ null ?? 'Sin observaciones' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-2xl bg-slate-950 p-6 text-white shadow-sm">
                    <h2 class="text-xl font-bold">
                        Siguiente paso
                    </h2>

                    <p class="mt-2 text-slate-300">
                        Puedes continuar registrando ventas mientras esta caja permanezca abierta.
                    </p>

                    <a href=""
                        class="mt-6 block rounded-xl bg-white px-5 py-3 text-center font-semibold text-slate-950 transition hover:bg-slate-100">
                        Ir al punto de venta
                    </a>
                </div>

                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-6 shadow-sm">
                    <h2 class="text-xl font-bold text-amber-900">
                        Importante
                    </h2>

                    <p class="mt-2 text-amber-800">
                        Para aperturar una nueva caja primero debes realizar el corte de la caja actual.
                    </p>
                </div>
            </div>
        </div>
    </div>
