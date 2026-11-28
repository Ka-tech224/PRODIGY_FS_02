@php
    $user = auth()->user();
    $firstName = \Illuminate\Support\Str::before(\Illuminate\Support\Str::squish($user->name), ' ');

    $stats = [
        ['label' => 'Employees', 'value' => \App\Models\Employee::count()],
        ['label' => 'Departments', 'value' => \App\Models\Department::count()],
    ];
@endphp

<x-layouts.app title="Dashboard">
    <section class="anim-rise">
        <h1 class="text-3xl font-bold tracking-tight">Welcome back, {{ $firstName }}!</h1>
        <p class="mt-2 text-slate-500">You are signed in as <span class="font-medium text-slate-700">{{ $user->email }}</span>.</p>
    </section>

    @if (session('status'))
        <div role="status" class="anim-rise mt-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    <section aria-label="Overview" class="mt-8 grid gap-4 sm:grid-cols-2">
        @foreach ($stats as $stat)
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <p class="text-sm font-medium text-slate-500">{{ $stat['label'] }}</p>
                <p class="mt-2 text-4xl font-bold tracking-tight text-indigo-600">{{ $stat['value'] }}</p>
            </div>
        @endforeach
    </section>

    <section aria-labelledby="manage-heading" class="mt-8">
        <h2 id="manage-heading" class="text-xs font-semibold uppercase tracking-wider text-slate-500">Manage</h2>

        <div class="mt-3 grid gap-4 sm:grid-cols-2">
            <a href="{{ route('departments.index') }}"
               class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-xs transition hover:-translate-y-0.5 hover:border-indigo-300 hover:shadow-md focus:outline-hidden focus-visible:ring-4 focus-visible:ring-indigo-500/30">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-slate-900">Department management</h3>
                    <svg class="size-5 text-slate-400 transition group-hover:translate-x-0.5 group-hover:text-indigo-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M7.3 4.3a1 1 0 0 1 1.4 0l5 5a1 1 0 0 1 0 1.4l-5 5a1 1 0 0 1-1.4-1.4L11.6 10 7.3 5.7a1 1 0 0 1 0-1.4Z" clip-rule="evenodd"/></svg>
                </div>
                <p class="mt-1.5 text-sm text-slate-500">Create, edit and organise departments.</p>
            </a>

            <a href="{{ route('employees.index') }}"
               class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-xs transition hover:-translate-y-0.5 hover:border-indigo-300 hover:shadow-md focus:outline-hidden focus-visible:ring-4 focus-visible:ring-indigo-500/30">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-slate-900">Employee management</h3>
                    <svg class="size-5 text-slate-400 transition group-hover:translate-x-0.5 group-hover:text-indigo-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M7.3 4.3a1 1 0 0 1 1.4 0l5 5a1 1 0 0 1 0 1.4l-5 5a1 1 0 0 1-1.4-1.4L11.6 10 7.3 5.7a1 1 0 0 1 0-1.4Z" clip-rule="evenodd"/></svg>
                </div>
                <p class="mt-1.5 text-sm text-slate-500">Create, view, update and manage employee records.</p>
            </a>
        </div>
    </section>
</x-layouts.app>