<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle a sign-in request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Checks the rate limit and credentials; throws a ValidationException on failure.
        $request->authenticate();

        // A new session ID after authentication prevents session fixation.
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }
}