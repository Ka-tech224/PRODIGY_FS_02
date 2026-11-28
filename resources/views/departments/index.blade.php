<x-layouts.app title="Departments">
    <div class="anim-rise">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <nav aria-label="Breadcrumb" class="text-sm text-slate-500">
                    <a href="{{ route('dashboard') }}" class="font-medium text-indigo-600 hover:underline">Dashboard</a>
                    <span aria-hidden="true" class="mx-1.5">/</span>
                    <span aria-current="page">Departments</span>
                </nav>
                <h1 class="mt-3 text-3xl font-bold tracking-tight">Departments</h1>
                <p class="mt-1.5 text-slate-500">Manage the departments your employees belong to.</p>
            </div>

            <a href="{{ route('departments.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 transition hover:bg-indigo-700 focus:outline-hidden focus-visible:ring-4 focus-visible:ring-indigo-500/40">
                <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 3a1 1 0 0 1 1 1v5h5a1 1 0 1 1 0 2h-5v5a1 1 0 1 1-2 0v-5H4a1 1 0 1 1 0-2h5V4a1 1 0 0 1 1-1Z"/></svg>
                New department
            </a>
        </div>

        @if (session('status'))
            <div role="status" class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        {{-- Search --}}
        <form method="GET" action="{{ route('departments.index') }}" role="search" class="mt-6 flex flex-col gap-3 sm:flex-row">
            <div class="grow">
                <label for="q" class="sr-only">Search departments by name or code</label>
                <input id="q" name="q" type="search" value="{{ $search }}" maxlength="100"
                       placeholder="Search by name or code…"
                       class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 shadow-xs transition placeholder:text-slate-400 hover:border-slate-400 focus:border-indigo-500 focus:outline-hidden focus:ring-4 focus:ring-indigo-500/20">
            </div>
            <div class="flex gap-3">
                <button type="submit"
                        class="cursor-pointer rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700 focus:outline-hidden focus-visible:ring-4 focus-visible:ring-slate-500/30">
                    Search
                </button>
                @if ($search !== '')
                    <a href="{{ route('departments.index') }}"
                       class="inline-flex items-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-hidden focus-visible:ring-4 focus-visible:ring-slate-400/30">
                        Clear
                    </a>
                @endif
            </div>
        </form>

        @if ($departments->isEmpty())
            {{-- Empty states --}}
            <div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                @if ($search !== '')
                    <h2 class="text-lg font-semibold">No departments found</h2>
                    <p class="mt-1.5 text-sm text-slate-500">Nothing matches “{{ $search }}”. Try a different name or code.</p>
                    <a href="{{ route('departments.index') }}" class="mt-4 inline-block text-sm font-semibold text-indigo-600 hover:underline">Show all departments</a>
                @else
                    <h2 class="text-lg font-semibold">No departments yet</h2>
                    <p class="mt-1.5 text-sm text-slate-500">Create your first department to start organising employees.</p>
                    <a href="{{ route('departments.create') }}"
                       class="mt-5 inline-flex rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 transition hover:bg-indigo-700 focus:outline-hidden focus-visible:ring-4 focus-visible:ring-indigo-500/40">
                        Create department
                    </a>
                @endif
            </div>
        @else
            <div class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xs">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <caption class="sr-only">List of departments</caption>
                        <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th scope="col" class="px-5 py-3.5">Department</th>
                                <th scope="col" class="px-5 py-3.5">Code</th>
                                <th scope="col" class="hidden px-5 py-3.5 md:table-cell">Description</th>
                                <th scope="col" class="px-5 py-3.5 text-right">Employees</th>
                                <th scope="col" class="px-5 py-3.5 text-right"><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($departments as $department)
                                <tr class="transition hover:bg-slate-50/60">
                                    <td class="px-5 py-4 font-semibold text-slate-900">
                                        <a href="{{ route('departments.show', $department) }}" class="hover:text-indigo-600 hover:underline">{{ $department->name }}</a>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="rounded-md bg-indigo-50 px-2 py-1 font-mono text-xs font-semibold text-indigo-700">{{ $department->code }}</span>
                                    </td>
                                    <td class="hidden max-w-xs px-5 py-4 text-slate-500 md:table-cell">
                                        {{ \Illuminate\Support\Str::limit($department->description, 80) ?: '—' }}
                                    </td>
                                    <td class="px-5 py-4 text-right tabular-nums text-slate-700">{{ $department->employees_count }}</td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-end gap-3 whitespace-nowrap">
                                            <a href="{{ route('departments.show', $department) }}" class="font-medium text-indigo-600 hover:underline">
                                                View<span class="sr-only"> {{ $department->name }}</span>
                                            </a>
                                            <a href="{{ route('departments.edit', $department) }}" class="font-medium text-slate-600 hover:text-slate-900 hover:underline">
                                                Edit<span class="sr-only"> {{ $department->name }}</span>
                                            </a>
                                            <form method="POST" action="{{ route('departments.destroy', $department) }}"
                                                  data-confirm="Delete the department “{{ $department->name }}”? Its employees will be kept but become unassigned."
                                                  onsubmit="return confirm(this.dataset.confirm)">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="cursor-pointer font-medium text-red-600 hover:text-red-700 hover:underline focus:outline-hidden focus-visible:underline">
                                                    Delete<span class="sr-only"> {{ $department->name }}</span>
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

            @if ($departments->hasPages())
                <div class="mt-6">{{ $departments->links() }}</div>
            @endif

            <p class="mt-4 text-xs text-slate-500">
                Showing {{ $departments->firstItem() }}–{{ $departments->lastItem() }} of {{ $departments->total() }}
                {{ \Illuminate\Support\Str::plural('department', $departments->total()) }}.
            </p>
        @endif
    </div>
</x-layouts.app>