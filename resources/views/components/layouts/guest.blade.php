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
<body class="relative min-h-full overflow-x-hidden bg-slate-950 font-sans text-slate-900 antialiased">

<div class="pointer-events-none absolute inset-0" aria-hidden="true">
    <div class="absolute -left-24 -top-24 size-96 rounded-full bg-indigo-600/40 blur-3xl"></div>
    <div class="absolute -bottom-32 -right-16 size-112 rounded-full bg-violet-500/30 blur-3xl"></div>
</div>

<main class="relative flex min-h-screen items-center justify-center px-4 py-10">
    <div class="anim-rise w-full max-w-md">
        <div class="mb-8 flex items-center justify-center gap-3 text-white">
            <span class="flex size-11 items-center justify-center rounded-xl bg-white/10 ring-1 ring-white/20">
                <svg class="size-6 text-indigo-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 4 6v6c0 4.5 3.2 8.2 8 9 4.8-.8 8-4.5 8-9V6l-8-3Z"/><path d="m9 12 2 2 4-4"/></svg>
            </span>
            <span class="text-lg font-semibold tracking-tight">{{ config('app.name') }}</span>
        </div>

        <div class="rounded-3xl bg-white p-8 shadow-2xl shadow-black/30 sm:p-10">
            {{ $slot }}
        </div>

        <p class="mt-6 text-center text-xs text-slate-400">Authorised administrators only.</p>
    </div>
</main>

@stack('scripts')
</body>
</html>