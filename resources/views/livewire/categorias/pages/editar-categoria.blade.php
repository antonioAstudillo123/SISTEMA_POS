<div class="px-6 py-6">
    <div class="mx-auto max-w-2xl">

        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-gray-900">Editar categoria</h1>
            <p class="mt-1 text-sm text-gray-500">
                Modifica la información de la categoria seleccionada.
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 px-6 py-4">
                <h2 class="text-base font-semibold text-gray-900">Información de la categoria</h2>
            </div>

            <div class="space-y-5 px-6 py-6">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Nombre de la categoria
                    </label>

                    <input type="text" wire:model='categoria' placeholder="Ej. Abarrotes, Lacteos..."
                        class="block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm text-gray-900 placeholder:text-gray-400 focus:border-gray-900 focus:outline-none focus:ring-1 focus:ring-gray-900">

                    <p class="mt-2 text-xs text-gray-500">
                        Puedes modificar el nombre de la categoria sin afectar los productos asociados.
                    </p>
                </div>
            </div>

            <div class="flex items-center justify-between border-t border-gray-200 bg-gray-50 px-6 py-4">
                <button type="button" wire:click='resetVistas'
                    class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50">
                    Volver
                </button>

                <button type="button" wire:click='actualizarCategoria'
                    class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-gray-800">
                    Actualizar categoria
                </button>
            </div>
        </div>

    </div>
</div>
