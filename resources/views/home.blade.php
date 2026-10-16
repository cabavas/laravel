<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TaskFlow | Organize suas tarefas</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">

    <!-- Cabeçalho -->
    <header class="border-b border-slate-200 bg-white">
        <nav class="mx-auto flex h-20 max-w-6xl items-center justify-between px-6">

            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-white">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="m5 12 4 4L19 6"
                        />
                    </svg>
                </span>

                <span class="text-xl font-bold tracking-tight text-slate-900">
                    Task<span class="text-indigo-600">Flow</span>
                </span>
            </a>

            <div class="flex items-center gap-3">
                <a
                    href="{{ route('login') }}"
                    class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:text-indigo-600"
                >
                    Entrar
                </a>

                <a
                    href="{{ route('register') }}"
                    class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700"
                >
                    Criar conta
                </a>
            </div>

        </nav>
    </header>

    <!-- Apresentação -->
    <main class="flex min-h-[calc(100vh-145px)] items-center justify-center px-6 py-16">

        <section class="w-full max-w-3xl text-center">

            <span class="inline-flex items-center gap-2 rounded-full border border-indigo-100 bg-indigo-50 px-4 py-2 text-sm font-medium text-indigo-700">
                <span class="h-2 w-2 rounded-full bg-indigo-600"></span>
                Sua rotina mais organizada
            </span>

            <h1 class="mt-8 text-4xl font-bold leading-tight tracking-tight text-slate-900 sm:text-6xl">
                Organize suas tarefas.
                <span class="block text-indigo-600">
                    Conquiste seus objetivos.
                </span>
            </h1>

            <p class="mx-auto mt-6 max-w-xl text-base leading-7 text-slate-500 sm:text-lg">
                Com o TaskFlow, você pode organizar suas atividades,
                definir prioridades e acompanhar seu progresso em um só lugar.
            </p>

            <!-- Ações principais -->
            <div class="mt-9 flex flex-col justify-center gap-3 sm:flex-row">

                <a
                    href="{{ route('register') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-7 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:-translate-y-0.5 hover:bg-indigo-700"
                >
                    Criar minha conta

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M5 12h14m-7-7 7 7-7 7"
                        />
                    </svg>
                </a>

                <a
                    href="{{ route('login') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-7 py-3.5 text-sm font-semibold text-slate-700 transition hover:border-indigo-300 hover:text-indigo-600"
                >
                    Já tenho uma conta
                </a>

            </div>

            <!-- Benefícios -->
            <div class="mt-16 grid grid-cols-1 gap-4 text-left sm:grid-cols-3">

                <article class="rounded-2xl border border-slate-200 bg-white p-5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8">
                            <rect x="4" y="4" width="16" height="17" rx="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 2v4m8-4v4M8 11h8m-8 4h5"/>
                        </svg>
                    </span>

                    <h2 class="mt-4 font-bold text-slate-900">
                        Organize tarefas
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Mantenha suas atividades reunidas e organizadas.
                    </p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 text-violet-600">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3z"/>
                        </svg>
                    </span>

                    <h2 class="mt-4 font-bold text-slate-900">
                        Defina prioridades
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Saiba quais atividades merecem sua atenção primeiro.
                    </p>
                </article>

                <article class="rounded-2xl border border-slate-200 bg-white p-5">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m8 12 2.5 2.5L16 9"/>
                        </svg>
                    </span>

                    <h2 class="mt-4 font-bold text-slate-900">
                        Acompanhe seu progresso
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Visualize suas conquistas e avance no seu ritmo.
                    </p>
                </article>

            </div>

        </section>

    </main>

    <!-- Rodapé -->
    <footer class="border-t border-slate-200 bg-white px-6 py-5">
        <p class="text-center text-sm text-slate-400">
            © {{ date('Y') }} TaskFlow. Organize seu dia, um passo de cada vez.
        </p>
    </footer>

</body>
</html>