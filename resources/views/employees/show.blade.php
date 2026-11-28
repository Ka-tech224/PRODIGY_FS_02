@php
    $fullName = trim($employee->first_name.' '.$employee->last_name);

    $badge = match ($employee->status) {
        'active' => 'bg-emerald-50 text-emerald-700',
        'inactive' => 'bg-amber-50 text-amber-700',
        default => 'bg-red-50 text-red-700',
    };
@endphp

<x-layouts.app :title="$fullName">
    <div class="anim-rise">
        <nav aria-label="Breadcrumb" class="text-sm text-slate-500">
            <a href="{{ route('employees.index') }}" class="font-medium text-indigo-600 hover:underline">Employees</a>
            <span aria-hidden="true" class="mx-1.5">/</span>
            <span aria-current="page">{{ $fullName }}</span>
        </nav>

        <div class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="min-w-0">
                <h1 class="break-words text-3xl font-bold tracking-tight">{{ $fullName }}</h1>
                <p class="mt-2 flex flex-wrap items-center gap-2 text-sm text-slate-500">
                    <span>{{ $employee->job_title }}</span>
                    <span aria-hidden="true">·</span>
                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold capitalize {{ $badge }}">{{ $employee->status }}</span>
                </p>
            </div>

            <div class="flex shrink-0 flex-wrap gap-3">
                <a href="{{ route('employees.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-hidden focus-visible:ring-4 focus-visible:ring-slate-400/30">
                    Back
                </a>
                <a href="{{ route('employees.edit', $employee) }}"
                   class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 transition hover:bg-indigo-700 focus:outline-hidden focus-visible:ring-4 focus-visible:ring-indigo-500/40">
                    Edit
                </a>
                <form method="POST" action="{{ route('employees.destroy', $employee) }}"
                      data-confirm="Delete {{ $fullName }}? This permanently removes the employee record and cannot be undone."
                      onsubmit="return confirm(this.dataset.confirm)">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="cursor-pointer rounded-xl border border-red-200 bg-white px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50 focus:outline-hidden focus-visible:ring-4 focus-visible:ring-red-500/20">
                        Delete
                    </button>
                </form>
            </div>
        </div>

        @if (session('status'))
            <div role="status" class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div role="alert" class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700">
                {{ session('error') }}
            </div>
        @endif

        <div class="mt-8 grid gap-6 lg:grid-cols-2">
            <section aria-labelledby="personal-heading" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <h2 id="personal-heading" class="text-xs font-semibold uppercase tracking-wider text-slate-500">Personal details</h2>
                <dl class="mt-4 space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Employee code</dt>
                        <dd class="mt-1 font-mono text-sm font-semibold text-slate-900">{{ $employee->employee_code }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Full name</dt>
                        <dd class="mt-1 break-words text-sm text-slate-900">{{ $fullName }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Email address</dt>
                        <dd class="mt-1 break-all text-sm text-slate-900">
                            <a href="mailto:{{ $employee->email }}" class="text-indigo-600 hover:underline">{{ $employee->email }}</a>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Phone</dt>
                        <dd class="mt-1 text-sm text-slate-900">{{ $employee->phone ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Address</dt>
                        <dd class="mt-1 whitespace-pre-line break-words text-sm text-slate-900">{{ $employee->address ?: '—' }}</dd>
                    </div>
                </dl>
            </section>

            <section aria-labelledby="employment-heading" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
                <h2 id="employment-heading" class="text-xs font-semibold uppercase tracking-wider text-slate-500">Employment</h2>
                <dl class="mt-4 space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Department</dt>
                        <dd class="mt-1 text-sm text-slate-900">
                            @if ($employee->department)
                                <a href="{{ route('departments.show', $employee->department) }}" class="font-medium text-indigo-600 hover:underline">{{ $employee->department->name }}</a>
                                <span class="ml-1 rounded-md bg-indigo-50 px-2 py-0.5 font-mono text-xs font-semibold text-indigo-700">{{ $employee->department->code }}</span>
                            @else
                                <span class="text-slate-500">No department</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Job title</dt>
                        <dd class="mt-1 text-sm text-slate-900">{{ $employee->job_title }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Employment type</dt>
                        <dd class="mt-1 text-sm capitalize text-slate-900">{{ $employee->employment_type }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Status</dt>
                        <dd class="mt-1">
                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold capitalize {{ $badge }}">{{ $employee->status }}</span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Hire date</dt>
                        <dd class="mt-1 text-sm text-slate-900">{{ $employee->hire_date?->format('d M Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-slate-500">Salary</dt>
                        <dd class="mt-1 text-sm font-semibold tabular-nums text-slate-900">{{ number_format((float) $employee->salary, 2) }}</dd>
                    </div>
                </dl>
            </section>
        </div>

        <p class="mt-6 text-xs text-slate-500">
            Created {{ $employee->created_at?->format('d M Y, H:i') }} · Last updated {{ $employee->updated_at?->format('d M Y, H:i') }}
        </p>
    </div>
</x-layouts.app>