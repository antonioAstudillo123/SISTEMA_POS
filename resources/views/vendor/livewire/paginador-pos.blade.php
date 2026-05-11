<div
    class="flex w-full flex-col gap-4 border-t border-slate-200 px-4 py-5 sm:px-8 lg:flex-row lg:items-center lg:justify-between">
    <p class="text-sm text-slate-500">
        Mostrando {{ $paginator->firstItem() }}-{{ $paginator->lastItem() }}
        de {{ $paginator->total() }} productos
    </p>

    <div
        class="flex w-full items-center gap-2 overflow-x-auto pb-1 lg:w-auto lg:justify-end lg:overflow-visible lg:pb-0">
        {{-- Anterior --}}
        @if ($paginator->onFirstPage())
            <span
                class="shrink-0 rounded-xl border border-slate-200 bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-400">
                Anterior
            </span>
        @else
            <button type="button" wire:click="previousPage" wire:loading.attr="disabled"
                class="shrink-0 rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                Anterior
            </button>
        @endif

        {{-- Números --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="shrink-0 px-3 py-2 text-sm text-slate-400">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="shrink-0 rounded-xl bg-slate-950 px-4 py-2 text-sm font-semibold text-white">
                            {{ $page }}
                        </span>
                    @else
                        <button type="button" wire:click="gotoPage({{ $page }})"
                            class="shrink-0 rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                            {{ $page }}
                        </button>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Siguiente --}}
        @if ($paginator->hasMorePages())
            <button type="button" wire:click="nextPage" wire:loading.attr="disabled"
                class="shrink-0 rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                Siguiente
            </button>
        @else
            <span
                class="shrink-0 rounded-xl border border-slate-200 bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-400">
                Siguiente
            </span>
        @endif
    </div>
</div>
