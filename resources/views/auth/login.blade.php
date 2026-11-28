<x-layouts.guest title="Sign in">
    <header>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Administrator sign in</h1>
        <p class="mt-1.5 text-sm text-slate-500">Enter your credentials to manage employees and departments.</p>
    </header>

    @if (session('status'))
        <div role="status" class="anim-rise mt-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-800">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="anim-rise mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700">
            We couldn’t sign you in. Please review the details below.
        </div>
    @endif

    <form id="login-form" method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5" novalidate>
        @csrf

        {{-- Email --}}
        <div>
            <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email address</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}"
                   placeholder="admin@example.com" autocomplete="username" inputmode="email"
                   autocapitalize="none" spellcheck="false" required autofocus
                   @if ($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @endif
                   class="block w-full rounded-xl border px-4 py-3 text-sm text-slate-900 shadow-xs transition placeholder:text-slate-400 focus:outline-hidden focus:ring-4
                          {{ $errors->has('email') ? 'border-red-400 bg-red-50/50 focus:border-red-500 focus:ring-red-500/20' : 'border-slate-300 bg-white hover:border-slate-400 focus:border-indigo-500 focus:ring-indigo-500/20' }}">
            @error('email')
                <p id="email-error" role="alert" class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Password</label>
            <div class="relative">
                {{-- Passwords are never re-filled with old() --}}
                <input id="password" name="password" type="password"
                       placeholder="Enter your password" autocomplete="current-password" required
                       @if ($errors->has('password')) aria-invalid="true" aria-describedby="password-error" @endif
                       class="block w-full rounded-xl border py-3 pl-4 pr-12 text-sm text-slate-900 shadow-xs transition placeholder:text-slate-400 focus:outline-hidden focus:ring-4
                              {{ $errors->has('password') ? 'border-red-400 bg-red-50/50 focus:border-red-500 focus:ring-red-500/20' : 'border-slate-300 bg-white hover:border-slate-400 focus:border-indigo-500 focus:ring-indigo-500/20' }}">

                <button type="button" id="toggle-password" aria-controls="password" aria-pressed="false" aria-label="Show password"
                        class="absolute inset-y-0 right-0 flex w-12 cursor-pointer items-center justify-center rounded-r-xl text-slate-400 transition hover:text-slate-700 focus-visible:text-indigo-600 focus-visible:outline-hidden focus-visible:ring-4 focus-visible:ring-inset focus-visible:ring-indigo-500/20">
                    <svg data-icon-show class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                    <svg data-icon-hide class="hidden size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.9 17.9A10.7 10.7 0 0 1 12 19c-6.5 0-10-7-10-7a18.5 18.5 0 0 1 5.1-5.9M9.9 5.2A9.9 9.9 0 0 1 12 5c6.5 0 10 7 10 7a18.6 18.6 0 0 1-2.2 3.2M1 1l22 22"/><path d="M14.1 14.1a3 3 0 1 1-4.2-4.2"/></svg>
                </button>
            </div>
            @error('password')
                <p id="password-error" role="alert" class="mt-1.5 text-sm font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Remember me --}}
        <label class="flex cursor-pointer items-center gap-3 text-sm text-slate-600">
            <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                   class="size-4.5 shrink-0 cursor-pointer rounded-sm border-slate-300 accent-indigo-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
            <span>Keep me signed in on this device</span>
        </label>

        {{-- Submit --}}
        <button type="submit" id="login-submit"
                class="group inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 transition duration-200 hover:-translate-y-0.5 hover:bg-indigo-700 hover:shadow-xl hover:shadow-indigo-600/30 focus:outline-hidden focus-visible:ring-4 focus-visible:ring-indigo-500/40 active:translate-y-0 active:scale-[.98] data-[loading=true]:pointer-events-none data-[loading=true]:opacity-80">
            <svg class="hidden size-4 animate-spin group-data-[loading=true]:block" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4Z"/>
            </svg>
            <span class="group-data-[loading=true]:hidden">Sign in</span>
            <span class="hidden group-data-[loading=true]:inline">Signing you in…</span>
        </button>
    </form>

    @push('scripts')
        <script>
            (() => {
                const form = document.getElementById('login-form');
                const password = document.getElementById('password');
                const toggle = document.getElementById('toggle-password');
                const submit = document.getElementById('login-submit');

                /* Password visibility */
                toggle.addEventListener('click', () => {
                    const reveal = password.type === 'password';
                    password.type = reveal ? 'text' : 'password';
                    toggle.setAttribute('aria-pressed', String(reveal));
                    toggle.setAttribute('aria-label', reveal ? 'Hide password' : 'Show password');
                    toggle.querySelector('[data-icon-show]').classList.toggle('hidden', reveal);
                    toggle.querySelector('[data-icon-hide]').classList.toggle('hidden', !reveal);
                });

                /* Loading state + double-submit protection */
                let submitting = false;
                form.addEventListener('submit', (event) => {
                    if (submitting) { event.preventDefault(); return; }
                    submitting = true;
                    submit.dataset.loading = 'true';
                    submit.setAttribute('aria-busy', 'true');
                });

                // Restore the button when returning via the back/forward cache.
                window.addEventListener('pageshow', (event) => {
                    if (!event.persisted) return;
                    submitting = false;
                    delete submit.dataset.loading;
                    submit.removeAttribute('aria-busy');
                });

                /* Move focus to the first invalid field after a failed attempt */
                form.querySelector('[aria-invalid="true"]')?.focus();
            })();
        </script>
    @endpush
</x-layouts.guest>