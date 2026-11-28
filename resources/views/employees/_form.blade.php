{{--
    Shared by create and edit.
    Expects: $employee (null when creating), $departments, $employmentTypes, $statuses.
--}}
@php
    $employee = $employee ?? null;

    $inputClasses = fn (string $name) => $errors->has($name)
        ? 'border-red-400 bg-red-50/50 focus:border-red-500 focus:ring-red-500/20'
        : 'border-slate-300 bg-white hover:border-slate-400 focus:border-indigo-500 focus:ring-indigo-500/20';

    $base = 'block w-full rounded-xl border px-4 py-3 text-sm text-slate-900 shadow-xs transition placeholder:text-slate-400 focus:outline-hidden focus:ring-4';

    $aria = fn (string $name) => $errors->has($name)
        ? 'aria-invalid="true" aria-describedby="'.$name.'-error"'
        : '';
@endphp

<div class="space-y-8">

    {{-- Identity --}}
    <fieldset>
        <legend class="text-xs font-semibold uppercase tracking-wider text-slate-500">Personal details</legend>

        <div class="mt-4 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="employee_code" class="mb-1.5 block text-sm font-medium text-slate-700">Employee code</label>
                <input id="employee_code" name="employee_code" type="text" maxlength="30" required autocomplete="off"
                       value="{{ old('employee_code', $employee?->employee_code) }}" placeholder="e.g. EMP-0001"
                       {!! $aria('employee_code') !!}
                       class="{{ $base }} uppercase placeholder:normal-case {{ $inputClasses('employee_code') }}">
                @error('employee_code')
                    <p id="employee_code-error" role="alert" class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email address</label>
                <input id="email" name="email" type="email" maxlength="255" required autocomplete="off"
                       inputmode="email" autocapitalize="none" spellcheck="false"
                       value="{{ old('email', $employee?->email) }}" placeholder="name@company.com"
                       {!! $aria('email') !!}
                       class="{{ $base }} {{ $inputClasses('email') }}">
                @error('email')
                    <p id="email-error" role="alert" class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="first_name" class="mb-1.5 block text-sm font-medium text-slate-700">First name</label>
                <input id="first_name" name="first_name" type="text" maxlength="100" required autocomplete="off"
                       value="{{ old('first_name', $employee?->first_name) }}"
                       {!! $aria('first_name') !!}
                       class="{{ $base }} {{ $inputClasses('first_name') }}">
                @error('first_name')
                    <p id="first_name-error" role="alert" class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="last_name" class="mb-1.5 block text-sm font-medium text-slate-700">Last name</label>
                <input id="last_name" name="last_name" type="text" maxlength="100" required autocomplete="off"
                       value="{{ old('last_name', $employee?->last_name) }}"
                       {!! $aria('last_name') !!}
                       class="{{ $base }} {{ $inputClasses('last_name') }}">
                @error('last_name')
                    <p id="last_name-error" role="alert" class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="mb-1.5 block text-sm font-medium text-slate-700">
                    Phone <span class="font-normal text-slate-400">(optional)</span>
                </label>
                <input id="phone" name="phone" type="tel" maxlength="30" autocomplete="off" inputmode="tel"
                       value="{{ old('phone', $employee?->phone) }}" placeholder="+251 9XX XXX XXX"
                       {!! $aria('phone') !!}
                       class="{{ $base }} {{ $inputClasses('phone') }}">
                @error('phone')
                    <p id="phone-error" role="alert" class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </fieldset>

    {{-- Employment --}}
    <fieldset>
        <legend class="text-xs font-semibold uppercase tracking-wider text-slate-500">Employment</legend>

        <div class="mt-4 grid gap-5 sm:grid-cols-2">
            <div>
                <label for="job_title" class="mb-1.5 block text-sm font-medium text-slate-700">Job title</label>
                <input id="job_title" name="job_title" type="text" maxlength="100" required autocomplete="off"
                       value="{{ old('job_title', $employee?->job_title) }}" placeholder="e.g. Software Engineer"
                       {!! $aria('job_title') !!}
                       class="{{ $base }} {{ $inputClasses('job_title') }}">
                @error('job_title')
                    <p id="job_title-error" role="alert" class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="department_id" class="mb-1.5 block text-sm font-medium text-slate-700">
                    Department <span class="font-normal text-slate-400">(optional)</span>
                </label>
                <select id="department_id" name="department_id"
                        {!! $aria('department_id') !!}
                        class="{{ $base }} {{ $inputClasses('department_id') }}">
                    <option value="">No department</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}"
                                @selected((string) old('department_id', $employee?->department_id) === (string) $department->id)>
                            {{ $department->name }} ({{ $department->code }})
                        </option>
                    @endforeach
                </select>
                @error('department_id')
                    <p id="department_id-error" role="alert" class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="employment_type" class="mb-1.5 block text-sm font-medium text-slate-700">Employment type</label>
                <select id="employment_type" name="employment_type" required
                        {!! $aria('employment_type') !!}
                        class="{{ $base }} {{ $inputClasses('employment_type') }}">
                    <option value="" disabled @selected(old('employment_type', $employee?->employment_type) === null)>Choose a type</option>
                    @foreach ($employmentTypes as $type)
                        <option value="{{ $type }}" @selected(old('employment_type', $employee?->employment_type) === $type)>
                            {{ ucfirst($type) }}
                        </option>
                    @endforeach
                </select>
                @error('employment_type')
                    <p id="employment_type-error" role="alert" class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="status" class="mb-1.5 block text-sm font-medium text-slate-700">Status</label>
                <select id="status" name="status" required
                        {!! $aria('status') !!}
                        class="{{ $base }} {{ $inputClasses('status') }}">
                    <option value="" disabled @selected(old('status', $employee?->status) === null)>Choose a status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(old('status', $employee?->status) === $status)>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
                @error('status')
                    <p id="status-error" role="alert" class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="hire_date" class="mb-1.5 block text-sm font-medium text-slate-700">Hire date</label>
                <input id="hire_date" name="hire_date" type="date" required
                       value="{{ old('hire_date', $employee?->hire_date?->format('Y-m-d')) }}"
                       {!! $aria('hire_date') !!}
                       class="{{ $base }} {{ $inputClasses('hire_date') }}">
                @error('hire_date')
                    <p id="hire_date-error" role="alert" class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="salary" class="mb-1.5 block text-sm font-medium text-slate-700">Salary</label>
                <input id="salary" name="salary" type="number" min="0" step="0.01" inputmode="decimal" required
                       value="{{ old('salary', $employee?->salary) }}" placeholder="0.00"
                       aria-describedby="salary-hint{{ $errors->has('salary') ? ' salary-error' : '' }}"
                       @if ($errors->has('salary')) aria-invalid="true" @endif
                       class="{{ $base }} {{ $inputClasses('salary') }}">
                <p id="salary-hint" class="mt-1.5 text-xs text-slate-500">Up to 2 decimal places.</p>
                @error('salary')
                    <p id="salary-error" role="alert" class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </fieldset>

    {{-- Address --}}
    <fieldset>
        <legend class="text-xs font-semibold uppercase tracking-wider text-slate-500">Contact</legend>

        <div class="mt-4">
            <label for="address" class="mb-1.5 block text-sm font-medium text-slate-700">
                Address <span class="font-normal text-slate-400">(optional)</span>
            </label>
            <textarea id="address" name="address" rows="3" maxlength="2000"
                      {!! $aria('address') !!}
                      class="{{ $base }} {{ $inputClasses('address') }}">{{ old('address', $employee?->address) }}</textarea>
            @error('address')
                <p id="address-error" role="alert" class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </fieldset>
</div>