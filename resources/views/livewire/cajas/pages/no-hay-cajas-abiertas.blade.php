<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-950">Cerrar caja</h1>
        <p class="mt-1 text-sm text-slate-600">
            Para realizar un cierre, primero debe existir una caja abierta.
        </p>
    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="px-8 py-14 text-center">
            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-amber-50">
                <svg class="h-10 w-10 text-amber-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                </svg>
            </div>

            <h2 class="mt-5 text-2xl font-bold text-slate-950">
                No hay caja abierta
            </h2>

            <p class="mx-auto mt-3 max-w-2xl text-sm leading-6 text-slate-600">
                Actualmente no existe una caja activa para realizar el cierre.
                Primero debes aperturar una caja para poder registrar ventas y posteriormente cerrarla.
            </p>

            <div class="mx-auto mt-8 max-w-3xl rounded-2xl border border-amber-200 bg-amber-50 px-6 py-5 text-left">
                <div class="flex gap-3">
                    <div class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-amber-100">
                        <svg class="h-5 w-5 text-amber-700" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v6h4.5M21 12A9 9 0 1 1 3 12a9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>

                    <div>
                        <h3 class="font-bold text-amber-950">
                            Acción requerida
                        </h3>
                        <p class="mt-1 text-sm leading-6 text-amber-800">
                            Apertura una caja antes de intentar realizar un cierre. El cierre solo puede ejecutarse
                            sobre una caja activa.
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:justify-center">
                <a href="{{ route('cajas.aperturar') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-950 px-6 py-3 text-sm font-bold text-white transition hover:bg-slate-800">
                    Aperturar caja
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>

                <a href="{{ route('ventas.registrar') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50">
                    Ir al punto de venta
                </a>
            </div>
        </div>
    </section>
</div>
