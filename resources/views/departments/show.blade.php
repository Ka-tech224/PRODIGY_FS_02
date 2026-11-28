<x-layouts.app :title="$department->name">
    <div class="anim-rise">
        <nav aria-label="Breadcrumb" class="text-sm text-slate-500">
            <a href="{{ route('departments.index') }}" class="font-medium text-indigo-600 hover:underline">Departments</a>
            <span aria-hidden="true" class="mx-1.5">/</span>
            <span aria-current="page">{{ $department->name }}</span>
        </nav>

        <div class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="min-w-0">
                <h1 class="break-words text-3xl font-bold tracking-tight">{{ $department->name }}</h1>
                <p class="mt-2">
                    <span class="rounded-md bg-indigo-50 px-2 py-1 font-mono text-xs font-semibold text-indigo-700">{{ $department->code }}</span>
                </p>
            </div>

            <div class="flex shrink-0 gap-3">
                <a href="{{ route('departments.edit', $department) }}"
                   class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-hidden focus-visible:ring-4 focus-visible:ring-slate-400/30">
                    Edit
                </a>
                <form method="POST" action="{{ route('departments.destroy', $department) }}"
                      data-confirm="Delete the department “{{ $department->name }}”? Its employees will be kept but become unassigned."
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

        {{-- Details --}}
        <section aria-labelledby="details-heading" class="mt-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs">
            <h2 id="details-heading" class="text-xs font-semibold uppercase tracking-wider text-slate-500">Details</h2>
            <dl class="mt-4 grid gap-5 sm:grid-cols-3">
                <div class="sm:col-span-3">
                    <dt class="text-sm font-medium text-slate-500">Description</dt>
                    <dd class="mt-1 whitespace-pre-line break-words text-sm text-slate-900">{{ $department->description ?: 'No description provided.' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-slate-500">Employees</dt>
                    <dd class="mt-1 text-sm font-semibold text-slate-900">{{ $employees->total() }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-slate-500">Created</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ $department->created_at?->format('d M Y') }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-slate-500">Last updated</dt>
                    <dd class="mt-1 text-sm text-slate-900">{{ $department->updated_at?->format('d M Y') }}</dd>
                </div>
            </dl>
        </section>

        {{-- Employees --}}
        <section aria-labelledby="employees-heading" class="mt-8">
            <h2 id="employees-heading" class="text-lg font-semibold">Employees in this department</h2>

            @if ($employees->isEmpty())
                <div class="mt-4 rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center">
                    <p class="text-sm text-slate-500">No employees are assigned to this department yet.</p>
                </div>
            @else
                <div class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                            <caption class="sr-only">Employees in {{ $department->name }}</caption>
                            <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                                <tr>
                                    <th scope="col" class="px-5 py-3.5">Employee</th>
                                    <th scope="col" class="hidden px-5 py-3.5 sm:table-cell">Code</th>
                                    <th scope="col" class="hidden px-5 py-3.5 md:table-cell">Job title</th>
                                    <th scope="col" class="px-5 py-3.5">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($employees as $employee)
                                    @php
                                        $badge = match ($employee->status) {
                                            'active' => 'bg-emerald-50 text-emerald-700',
                                            'inactive' => 'bg-amber-50 text-amber-700',
                                            default => 'bg-red-50 text-red-700',
                                        };
                                    @endphp
                                    <tr>
                                        <td class="px-5 py-4">
                                            <p class="font-semibold text-slate-900">{{ $employee->first_name }} {{ $employee->last_name }}</p>
                                            <p class="break-all text-xs text-slate-500">{{ $employee->email }}</p>
                                        </td>
                                        <td class="hidden px-5 py-4 font-mono text-xs text-slate-600 sm:table-cell">{{ $employee->employee_code }}</td>
                                        <td class="hidden px-5 py-4 text-slate-600 md:table-cell">{{ $employee->job_title }}</td>
                                        <td class="px-5 py-4">
                                            <span class="rounded-full px-2.5 py-1 text-xs font-semibold capitalize {{ $badge }}">{{ $employee->status }}</span>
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
            @endif
        </section>
    </div>
</x-layouts.app>