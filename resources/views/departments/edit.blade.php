<x-layouts.app title="Edit department">
    <div class="anim-rise mx-auto max-w-2xl">
        <nav aria-label="Breadcrumb" class="text-sm text-slate-500">
            <a href="{{ route('departments.index') }}" class="font-medium text-indigo-600 hover:underline">Departments</a>
            <span aria-hidden="true" class="mx-1.5">/</span>
            <a href="{{ route('departments.show', $department) }}" class="font-medium text-indigo-600 hover:underline">{{ $department->name }}</a>
            <span aria-hidden="true" class="mx-1.5">/</span>
            <span aria-current="page">Edit</span>
        </nav>

        <h1 class="mt-3 text-3xl font-bold tracking-tight">Edit department</h1>
        <p class="mt-1.5 text-slate-500">Update the details for this department.</p>

        @if ($errors->any())
            <div role="alert" class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700">
                The changes couldn’t be saved. Please review the highlighted fields.
            </div>
        @endif

        <form method="POST" action="{{ route('departments.update', $department) }}" novalidate
              class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            @csrf
            @method('PUT')

            @include('departments._form', ['department' => $department])

            <div class="mt-8 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('departments.show', $department) }}"
                   class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-hidden focus-visible:ring-4 focus-visible:ring-slate-400/30">
                    Cancel
                </a>
                <button type="submit"
                        class="inline-flex cursor-pointer items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 transition hover:bg-indigo-700 focus:outline-hidden focus-visible:ring-4 focus-visible:ring-indigo-500/40">
                    Save changes
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>