
@extends('layouts.guest')

@section('title', 'Criar conta | TaskFlow')

@section('content')

    <div class="mb-8">
        <p class="mb-3 text-sm font-semibold uppercase tracking-widest text-indigo-600">
            Comece a organização
        </p>

        <h2 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
            Crie sua conta
        </h2>

        <p class="mt-3 text-slate-500">
            Cadastre-se para começar a organizar suas tarefas!
        </p>
    </div>

    {{-- Mensagem geral de validação --}}
    @if ($errors->any())
        <div
            class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700"
            role="alert"
        >
            Confira os campos abaixo e corrija os erros para continuar.
        </div>
    @endif

    <form
        action="{{ route('register.store') }}"
        method="POST"
        class="space-y-5"
        id="register-form"
    >
        @csrf

        {{-- Nome --}}
        <div>
            <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                Nome completo
            </label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Seu nome"
                autocomplete="name"
                maxlength="255"
                required
                autofocus
                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
            >

            @error('name')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- E-mail --}}
        <div>
            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">
                E-mail
            </label>

            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="voce@exemplo.com"
                    autocomplete="email"
                    maxlength="255"
                    required
                    class="w-full rounded-xl border border-slate-200 bg-white py-3.5 pl-12 pr-4 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                >
            </div>

            @error('email')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Senha --}}
        <div>
            <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">
                Senha
            </label>

            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">
                        <rect width="16" height="11" x="4" y="10" rx="2"/>
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 10V6a4 4 0 118 0v4m-4 5v2"/>
                    </svg>
                </div>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Crie uma senha"
                    autocomplete="new-password"
                    minlength="8"
                    required
                    data-password-input
                    class="w-full rounded-xl border border-slate-200 bg-white py-3.5 pl-12 pr-12 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                >

                <button
                    type="button"
                    data-toggle-password="password"
                    aria-label="Mostrar senha"
                    aria-pressed="false"
                    class="absolute inset-y-0 right-0 flex items-center px-4 text-slate-400 transition hover:text-indigo-600"
                >
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>

            <p class="mt-2 text-xs text-slate-500">
                Use pelo menos 8 caracteres.
            </p>

            @error('password')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Confirmação da senha --}}
        <div>
            <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700">
                Confirme sua senha
            </label>

            <div class="relative">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">
                        <rect width="16" height="11" x="4" y="10" rx="2"/>
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 10V6a4 4 0 118 0v4m-4 5v2"/>
                    </svg>
                </div>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Digite a senha novamente"
                    autocomplete="new-password"
                    minlength="8"
                    required
                    data-password-input
                    class="w-full rounded-xl border border-slate-200 bg-white py-3.5 pl-12 pr-12 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 hover:border-slate-300 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10"
                >

                <button
                    type="button"
                    data-toggle-password="password_confirmation"
                    aria-label="Mostrar senha"
                    aria-pressed="false"
                    class="absolute inset-y-0 right-0 flex items-center px-4 text-slate-400 transition hover:text-indigo-600"
                >
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-5 w-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Botão de cadastro --}}
        <button
            type="submit"
            class="group flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:-translate-y-0.5 hover:bg-indigo-700 hover:shadow-xl hover:shadow-indigo-600/25 focus:outline-none focus:ring-4 focus:ring-indigo-500/20 active:translate-y-0"
        >
            Criar minha conta

            <svg xmlns="http://www.w3.org/2000/svg"
                class="h-4 w-4 transition-transform group-hover:translate-x-1"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M5 12h14m-7-7 7 7-7 7"/>
            </svg>
        </button>
    </form>

    {{-- Link para login --}}
    <div class="mt-8 border-t border-slate-100 pt-6 text-center">
        <p class="text-sm text-slate-500">
            Já tem uma conta?

            <a href="{{ route('login') }}"
                class="font-semibold text-indigo-600 transition hover:text-indigo-800">
                Entrar
            </a>
        </p>
    </div>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-toggle-password]').forEach(button => {
        button.addEventListener('click', () => {
            const input = document.getElementById(
                button.dataset.togglePassword
            );

            const mostrar = input.type === 'password';

            input.type = mostrar ? 'text' : 'password';

            button.setAttribute('aria-pressed', String(mostrar));
            button.setAttribute(
                'aria-label',
                mostrar ? 'Ocultar senha' : 'Mostrar senha'
            );
        });
    });
</script>
@endpush