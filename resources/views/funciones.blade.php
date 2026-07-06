<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Punto de Venta | Bienvenido</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>

<body class="font-sans bg-slate-950 text-white">
    <div class="mx-auto max-w-7xl px-6 py-10">

        <div class="mb-12">
            <span class="inline-flex rounded-full bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700">
                Sistema de Punto de Venta
            </span>

            <h1 class="mt-4 text-4xl font-bold tracking-tight text-slate-900">
                Bienvenido al sistema
            </h1>

            <p class="mt-4 max-w-3xl text-lg leading-8 text-slate-600">
                Este sistema fue diseñado para ayudar a pequeñas y medianas
                empresas a gestionar sus operaciones comerciales desde un solo
                lugar, permitiendo controlar productos, inventario, ventas,
                movimientos de caja y consultar reportes que faciliten la toma
                de decisiones.
            </p>
        </div>

        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">

            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-100 text-3xl">
                    🏪
                </div>

                <h2 class="text-lg font-bold text-slate-900">
                    Punto de venta
                </h2>

                <p class="mt-3 text-sm leading-7 text-slate-600">
                    Registra ventas de manera rápida, consulta información
                    relevante del negocio y centraliza las operaciones diarias
                    desde un único panel.
                </p>
            </article>

            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-3xl">
                    📦
                </div>

                <h2 class="text-lg font-bold text-slate-900">
                    Productos
                </h2>

                <p class="mt-3 text-sm leading-7 text-slate-600">
                    Administra el catálogo de productos, categorías, marcas y
                    presentaciones para mantener la información comercial
                    organizada y actualizada.
                </p>
            </article>

            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-orange-100 text-3xl">
                    🏬
                </div>

                <h2 class="text-lg font-bold text-slate-900">
                    Almacén
                </h2>

                <p class="mt-3 text-sm leading-7 text-slate-600">
                    Controla las entradas, salidas y ajustes de inventario,
                    consulta existencias y da seguimiento a los movimientos
                    realizados en el almacén.
                </p>
            </article>

            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-100 text-3xl">
                    🧾
                </div>

                <h2 class="text-lg font-bold text-slate-900">
                    Ventas
                </h2>

                <p class="mt-3 text-sm leading-7 text-slate-600">
                    Consulta el historial de ventas, revisa el detalle de cada
                    ticket y obtén información importante sobre las operaciones
                    realizadas.
                </p>
            </article>

            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-purple-100 text-3xl">
                    💵
                </div>

                <h2 class="text-lg font-bold text-slate-900">
                    Caja
                </h2>

                <p class="mt-3 text-sm leading-7 text-slate-600">
                    Administra aperturas, cierres y movimientos de caja,
                    permitiendo llevar un mejor control del flujo de efectivo
                    del negocio.
                </p>
            </article>

            <article class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-pink-100 text-3xl">
                    📊
                </div>

                <h2 class="text-lg font-bold text-slate-900">
                    Reportes
                </h2>

                <p class="mt-3 text-sm leading-7 text-slate-600">
                    Visualiza indicadores de ventas, productos más vendidos,
                    movimientos de inventario y métricas que ayuden a la toma
                    de decisiones estratégicas.
                </p>
            </article>

        </div>

        <div class="mt-12 rounded-3xl bg-slate-900 p-8 text-white shadow-xl">

            <h2 class="text-2xl font-bold">
                Objetivo del sistema
            </h2>

            <p class="mt-4 max-w-4xl leading-8 text-slate-300">
                El objetivo principal de este sistema es proporcionar una
                herramienta sencilla y eficiente para la administración de un
                negocio, permitiendo centralizar la información de productos,
                inventario, ventas, caja y reportes en un solo lugar, facilitando
                el control operativo y la toma de decisiones basada en datos.
            </p>
        </div>

    </div>
</body>

</html>
