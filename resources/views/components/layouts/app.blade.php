@props(['title' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' · ' : '' }}{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes rise { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
        .anim-rise { animation: rise .6s cubic-bezier(.16, 1, .3, 1) both; }
        @media (prefers-reduced-motion: reduce) { .anim-rise { animation: none; } }
    </style>
</head>
<body class="min-h-full bg-slate-50 font-sans text-slate-900 antialiased">

<header class="border-b border-slate-200 bg-white">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 font-semibold tracking-tight">
            <span class="flex size-9 items-center justify-center rounded-lg bg-indigo-600 text-white">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 4 6v6c0 4.5 3.2 8.2 8 9 4.8-.8 8-4.5 8-9V6l-8-3Z"/><path d="m9 12 2 2 4-4"/></svg>
            </span>
            {{ config('app.name') }}
        </a>

        <div class="flex items-center gap-4">
            <span class="hidden max-w-48 truncate text-sm text-slate-500 sm:block">{{ auth()->user()->name }}</span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="cursor-pointer rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-semibold text-slate-700 transition hover:border-red-300 hover:bg-red-50 hover:text-red-700 focus:outline-hidden focus-visible:ring-4 focus-visible:ring-red-500/20">
                    Log out
                </button>
            </form>
        </div>
    </div>
</header>

<main class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
    {{ $slot }}
</main>

</body>
</html>