<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Handles the username/password session flow.
 *
 * Authentication replaces the default Laravel email flow: the credentials
 * array contains only `username` and `password`, which Auth::attempt() matches
 * against the users table.
 */
class AuthController extends Controller
{
    /**
     * Render the public login screen.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Validate credentials and start an authenticated session.
     *
     * On success the session ID is regenerated to prevent session fixation.
     * On failure the error is attached to the `username` field and only that
     * field is flashed back, so the password is never repopulated.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withErrors(['username' => 'These credentials do not match our records.'])
            ->onlyInput('username');
    }

    /**
     * Destroy the authenticated session and return to the login screen.
     *
     * Invalidating the session and regenerating the CSRF token ensures the old
     * session cannot be replayed after logout.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Goodbye! You have been logged out.');
    }
}
