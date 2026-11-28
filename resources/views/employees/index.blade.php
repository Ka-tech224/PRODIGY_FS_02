@php
    $fieldBase = 'block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-xs transition placeholder:text-slate-400 hover:border-slate-400 focus:border-indigo-500 focus:outline-hidden focus:ring-4 focus:ring-indigo-500/20';
@endphp

<x-layouts.app title="Employees">
    <div class="anim-rise">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <nav aria-label="Breadcrumb" class="text-sm text-slate-500">
                    <a href="{{ route('dashboard') }}" class="font-medium text-indigo-600 hover:underline">Dashboard</a>
                    <span aria-hidden="true" class="mx-1.5">/</span>
                    <span aria-current="page">Employees</span>
                </nav>
                <h1 class="mt-3 text-3xl font-bold tracking-tight">Employees</h1>
                <p class="mt-1.5 text-slate-500">Search, filter and manage your team.</p>
            </div>

            <a href="{{ route('employees.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 transition hover:bg-indigo-700 focus:outline-hidden focus-visible:ring-4 focus-visible:ring-indigo-500/40">
                <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 3a1 1 0 0 1 1 1v5h5a1 1 0 1 1 0 2h-5v5a1 1 0 1 1-2 0v-5H4a1 1 0 1 1 0-2h5V4a1 1 0 0 1 1-1Z"/></svg>
                New employee
            </a>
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

        {{-- Search and filters --}}
        <form method="GET" action="{{ route('employees.index') }}" role="search"
              class="mt-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-xs sm:p-5">
            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                <div class="md:col-span-2 xl:col-span-4">
                    <label for="q" class="mb-1.5 block text-sm font-medium text-slate-700">Search</label>
                    <input id="q" name="q" type="search" value="{{ $search }}" maxlength="100"
                           placeholder="Code, name, email or job title…" class="{{ $fieldBase }}">
                </div>

                <div>
                    <label for="department" class="mb-1.5 block text-sm font-medium text-slate-700">Department</label>
                    <select id="department" name="department" class="{{ $fieldBase }}">
                        <option value="">All departments</option>
                        <option value="none" @selected($filters['department'] === 'none')>No department</option>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" @selected($filters['department'] === $department->id)>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="type" class="mb-1.5 block text-sm font-medium text-slate-700">Employment type</label>
                    <select id="type" name="type" class="{{ $fieldBase }}">
                        <option value="">All types</option>
                        @foreach ($employmentTypes as $type)
                            <option value="{{ $type }}" @selected($filters['type'] === $type)>{{ ucfirst($type) }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status" class="mb-1.5 block text-sm font-medium text-slate-700">Status</label>
                    <select id="status" name="status" class="{{ $fieldBase }}">
                        <option value="">All statuses</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" @selected($filters['status'] === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end gap-3">
                    <button type="submit"
                            class="cursor-pointer rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700 focus:outline-hidden focus-visible:ring-4 focus-visible:ring-slate-500/30">
                        Apply
                    </button>
                    @if ($hasActiveFilters)
                        <a href="{{ route('employees.index') }}"
                           class="inline-flex items-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-hidden focus-visible:ring-4 focus-visible:ring-slate-400/30">
                            Clear filters
                        </a>
                    @endif
                </div>
            </div>
        </form>

        @if ($employees->isEmpty())
            <div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                @if ($hasActiveFilters)
                    <h2 class="text-lg font-semibold">No employees found</h2>
                    <p class="mt-1.5 text-sm text-slate-500">Nothing matches your search or filters. Try changing or clearing them.</p>
                    <a href="{{ route('employees.index') }}" class="mt-4 inline-block text-sm font-semibold text-indigo-600 hover:underline">Clear filters</a>
                @else
                    <h2 class="text-lg font-semibold">No employees yet</h2>
                    <p class="mt-1.5 text-sm text-slate-500">Add your first employee to get started.</p>
                    <a href="{{ route('employees.create') }}"
                       class="mt-5 inline-flex rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 transition hover:bg-indigo-700 focus:outline-hidden focus-visible:ring-4 focus-visible:ring-indigo-500/40">
                        Create employee
                    </a>
                @endif
            </div>
        @else
            <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <caption class="sr-only">List of employees</caption>
                        <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th scope="col" class="px-5 py-3.5">Employee</th>
                                <th scope="col" class="hidden px-5 py-3.5 sm:table-cell">Code</th>
                                <th scope="col" class="hidden px-5 py-3.5 lg:table-cell">Department</th>
                                <th scope="col" class="hidden px-5 py-3.5 md:table-cell">Job title</th>
                                <th scope="col" class="hidden px-5 py-3.5 xl:table-cell">Type</th>
                                <th scope="col" class="px-5 py-3.5">Status</th>
                                <th scope="col" class="px-5 py-3.5 text-right"><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($employees as $employee)
                                @php
                                    $fullName = trim($employee->first_name.' '.$employee->last_name);
                                    $badge = match ($employee->status) {
                                        'active' => 'bg-emerald-50 text-emerald-700',
                                        'inactive' => 'bg-amber-50 text-amber-700',
                                        default => 'bg-red-50 text-red-700',
                                    };
                                @endphp
                                <tr class="transition hover:bg-slate-50/60">
                                    <td class="px-5 py-4">
                                        <a href="{{ route('employees.show', $employee) }}" class="font-semibold text-slate-900 hover:text-indigo-600 hover:underline">{{ $fullName }}</a>
                                        <p class="break-all text-xs text-slate-500">{{ $employee->email }}</p>
                                    </td>
                                    <td class="hidden px-5 py-4 font-mono text-xs text-slate-600 sm:table-cell">{{ $employee->employee_code }}</td>
                                    <td class="hidden px-5 py-4 text-slate-600 lg:table-cell">
                                        @if ($employee->department)
                                            {{ $employee->department->name }}
                                        @else
                                            <span class="text-slate-400">—</span>
                                        @endif
                                    </td>
                                    <td class="hidden px-5 py-4 text-slate-600 md:table-cell">{{ $employee->job_title }}</td>
                                    <td class="hidden px-5 py-4 capitalize text-slate-600 xl:table-cell">{{ $employee->employment_type }}</td>
                                    <td class="px-5 py-4">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold capitalize {{ $badge }}">{{ $employee->status }}</span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-end gap-3 whitespace-nowrap">
                                            <a href="{{ route('employees.show', $employee) }}" class="font-medium text-indigo-600 hover:underline">
                                                View<span class="sr-only"> {{ $fullName }}</span>
                                            </a>
                                            <a href="{{ route('employees.edit', $employee) }}" class="font-medium text-slate-600 hover:text-slate-900 hover:underline">
                                                Edit<span class="sr-only"> {{ $fullName }}</span>
                                            </a>
                                            <form method="POST" action="{{ route('employees.destroy', $employee) }}"
                                                  data-confirm="Delete {{ $fullName }}? This permanently removes the employee record and cannot be undone."
                                                  onsubmit="return confirm(this.dataset.confirm)">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="cursor-pointer font-medium text-red-600 hover:text-red-700 hover:underline focus:outline-hidden focus-visible:underline">
                                                    Delete<span class="sr-only"> {{ $fullName }}</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($employees->hasPages())
                <div class="mt-6">{{ $employees->links() }}</div>
            @endif

            <p class="mt-4 text-xs text-slate-500">
                Showing {{ $employees->firstItem() }}–{{ $employees->lastItem() }} of {{ $employees->total() }}
                {{ \Illuminate\Support\Str::plural('employee', $employees->total()) }}.
            </p>
        @endif
    </div>
</x-layouts.app>