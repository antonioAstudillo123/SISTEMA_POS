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
    <div class="min-h-screen overflow-hidden relative">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950"></div>
        <div class="absolute -top-32 -right-32 h-96 w-96 rounded-full bg-blue-500/20 blur-3xl"></div>
        <div class="absolute -bottom-32 -left-32 h-96 w-96 rounded-full bg-emerald-500/20 blur-3xl"></div>

        <header class="relative z-10 mx-auto flex max-w-7xl items-center justify-between px-6 py-6">
            <div>
                <h1 class="text-xl font-extrabold tracking-tight">
                    POS Antonio Astudillo
                </h1>
                <p class="text-sm text-slate-400">
                    Punto de venta Básico
                </p>
            </div>

            <a href="{{ route('login') }}"
                class="rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-slate-950 shadow-lg transition hover:bg-slate-200">
                Iniciar sesión
            </a>
        </header>

        <main
            class="relative z-10 mx-auto grid min-h-[calc(100vh-96px)] max-w-7xl items-center gap-12 px-6 py-12 lg:grid-cols-2">
            <section>
                <span
                    class="inline-flex items-center rounded-full border border-white/10 bg-white/10 px-4 py-2 text-sm font-medium text-slate-200 backdrop-blur">
                    Sistema para tiendas, negocios y puntos de venta
                </span>

                <h2 class="mt-6 max-w-3xl text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl">
                    Controla tus ventas, inventario y reportes desde un solo lugar.
                </h2>

                <p class="mt-6 max-w-xl text-lg leading-8 text-slate-300">
                    Administra productos, registra ventas, consulta existencias, controla cortes de caja y analiza el
                    rendimiento de tu negocio con reportes claros.
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('reportes.index') }}"
                        class="rounded-2xl bg-blue-500 px-7 py-3.5 text-center text-sm font-bold text-white shadow-lg shadow-blue-500/25 transition hover:bg-blue-400">
                        Entrar al sistema
                    </a>

                    <a href="/funciones"
                        class="rounded-2xl border border-white/10 bg-white/10 px-7 py-3.5 text-center text-sm font-bold text-white backdrop-blur transition hover:bg-white/20">
                        Ver funciones
                    </a>
                </div>
            </section>

            <section class="rounded-[2rem] border border-white/10 bg-white/10 p-5 shadow-2xl backdrop-blur">
                <div class="rounded-[1.5rem] bg-white p-6 text-slate-950">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Dashboard de hoy</p>
                            <h3 class="mt-1 text-2xl font-extrabold">Resumen general</h3>
                        </div>

                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-sm font-bold text-emerald-700">
                            Caja abierta
                        </span>
                    </div>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl bg-slate-100 p-4">
                            <p class="text-sm text-slate-500">Ventas del día</p>
                            <p class="mt-2 text-2xl font-extrabold">$8,420.50</p>
                        </div>

                        <div class="rounded-2xl bg-slate-100 p-4">
                            <p class="text-sm text-slate-500">Tickets</p>
                            <p class="mt-2 text-2xl font-extrabold">32</p>
                        </div>

                        <div class="rounded-2xl bg-slate-100 p-4">
                            <p class="text-sm text-slate-500">Productos vendidos</p>
                            <p class="mt-2 text-2xl font-extrabold">118</p>
                        </div>

                        <div class="rounded-2xl bg-slate-100 p-4">
                            <p class="text-sm text-slate-500">Stock bajo</p>
                            <p class="mt-2 text-2xl font-extrabold">7</p>
                        </div>
                    </div>

                    <div class="mt-6 rounded-2xl border border-slate-200 p-4">
                        <div class="mb-4 flex items-center justify-between">
                            <p class="font-bold">Ventas por día</p>
                            <p class="text-sm text-slate-500">Últimos 7 días</p>
                        </div>

                        <div class="flex h-36 items-end gap-3">
                            <div class="h-[35%] flex-1 rounded-t-xl bg-blue-200"></div>
                            <div class="h-[50%] flex-1 rounded-t-xl bg-blue-300"></div>
                            <div class="h-[42%] flex-1 rounded-t-xl bg-blue-200"></div>
                            <div class="h-[70%] flex-1 rounded-t-xl bg-blue-400"></div>
                            <div class="h-[58%] flex-1 rounded-t-xl bg-blue-300"></div>
                            <div class="h-[85%] flex-1 rounded-t-xl bg-blue-500"></div>
                            <div class="h-full flex-1 rounded-t-xl bg-blue-600"></div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <section id="funciones" class="relative z-10 mx-auto max-w-7xl px-6 pb-20">
            <div class="grid gap-6 md:grid-cols-3">
                <article class="rounded-3xl border border-white/10 bg-white/10 p-6 backdrop-blur">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-500/20">
                        <span class="text-2xl">🧾</span>
                    </div>
                    <h3 class="text-lg font-bold">Ventas rápidas</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-300">
                        Registra tickets, métodos de pago y ventas de forma sencilla.
                    </p>
                </article>

                <article class="rounded-3xl border border-white/10 bg-white/10 p-6 backdrop-blur">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-500/20">
                        <span class="text-2xl">📦</span>
                    </div>
                    <h3 class="text-lg font-bold">Inventario controlado</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-300">
                        Consulta existencias, entradas, salidas y productos con stock bajo.
                    </p>
                </article>

                <article class="rounded-3xl border border-white/10 bg-white/10 p-6 backdrop-blur">
                    <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-purple-500/20">
                        <span class="text-2xl">📊</span>
                    </div>
                    <h3 class="text-lg font-bold">Reportes claros</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-300">
                        Visualiza ventas, ticket promedio, productos vendidos y rendimiento general.
                    </p>
                </article>
            </div>
        </section>
    </div>
</body>

</html>
