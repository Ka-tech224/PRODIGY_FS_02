@php
    $fieldClasses = fn (string $name) => $errors->has($name)
        ? 'border-red-400 bg-red-50/50 focus:border-red-500 focus:ring-red-500/20'
        : 'border-slate-300 bg-white hover:border-slate-400 focus:border-indigo-500 focus:ring-indigo-500/20';
@endphp

<div class="space-y-5">
    {{-- Name --}}
    <div>
        <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">Department name</label>
        <input id="name" name="name" type="text" value="{{ old('name', $department?->name) }}"
               maxlength="100" required autocomplete="off" placeholder="e.g. Engineering"
               @if ($errors->has('name')) aria-invalid="true" aria-describedby="name-error" @endif
               class="block w-full rounded-xl border px-4 py-3 text-sm text-slate-900 shadow-xs transition placeholder:text-slate-400 focus:outline-hidden focus:ring-4 {{ $fieldClasses('name') }}">
        @error('name')
            <p id="name-error" role="alert" class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Code --}}
    <div>
        <label for="code" class="mb-1.5 block text-sm font-medium text-slate-700">Department code</label>
        <input id="code" name="code" type="text" value="{{ old('code', $department?->code) }}"
               maxlength="20" required autocomplete="off" placeholder="e.g. ENG"
               aria-describedby="code-hint{{ $errors->has('code') ? ' code-error' : '' }}"
               @if ($errors->has('code')) aria-invalid="true" @endif
               class="block w-full rounded-xl border px-4 py-3 text-sm uppercase text-slate-900 shadow-xs transition placeholder:text-slate-400 placeholder:normal-case focus:outline-hidden focus:ring-4 {{ $fieldClasses('code') }}">
        <p id="code-hint" class="mt-1.5 text-xs text-slate-500">A short unique identifier, up to 20 characters. Saved in capitals.</p>
        @error('code')
            <p id="code-error" role="alert" class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- Description --}}
    <div>
        <label for="description" class="mb-1.5 block text-sm font-medium text-slate-700">
            Description <span class="font-normal text-slate-400">(optional)</span>
        </label>
        <textarea id="description" name="description" rows="4" maxlength="1000"
                  placeholder="What does this department do?"
                  @if ($errors->has('description')) aria-invalid="true" aria-describedby="description-error" @endif
                  class="block w-full rounded-xl border px-4 py-3 text-sm text-slate-900 shadow-xs transition placeholder:text-slate-400 focus:outline-hidden focus:ring-4 {{ $fieldClasses('description') }}">{{ old('description', $department?->description) }}</textarea>
        @error('description')
            <p id="description-error" role="alert" class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>