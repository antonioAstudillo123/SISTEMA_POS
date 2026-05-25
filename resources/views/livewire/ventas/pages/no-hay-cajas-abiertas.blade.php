<div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="px-6 py-10 sm:px-10 sm:py-12">
        <div class="mx-auto flex max-w-xl flex-col items-center text-center">
            <div
                class="mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-amber-50 ring-8 ring-amber-100/60">
                <svg class="h-8 w-8 text-amber-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v3.75m0 3.75h.008v.008H12v-.008ZM10.29 3.86 1.82 18a1.875 1.875 0 0 0 1.607 2.84h17.146A1.875 1.875 0 0 0 22.18 18L13.71 3.86a1.875 1.875 0 0 0-3.42 0Z" />
                </svg>
            </div>

            <span
                class="mb-3 inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">
                Caja requerida
            </span>

            <h2 class="text-xl font-bold tracking-tight text-slate-950">
                No hay una caja abierta
            </h2>

            <p class="mt-3 max-w-md text-sm leading-6 text-slate-500">
                Para agregar productos y registrar ventas primero debes aperturar una caja. Esto permite asociar cada
                venta al turno de caja correspondiente.
            </p>

            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('cajas.aperturar') }}"
                    class="inline-flex items-center justify-center rounded-xl bg-slate-950 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:ring-offset-2">
                    Aperturar caja
                </a>

                <button type="button" wire:click="verificarCajaAbierta"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                    Actualizar estado
                </button>
            </div>
        </div>
    </div>
</div>
