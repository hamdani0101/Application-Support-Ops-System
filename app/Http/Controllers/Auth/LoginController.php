<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Authenticate using either the username (name) or email address.
     */
    public function login(Request $request)
    {
        $request->validate([
            'account' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $field = str_contains($request->account, '@') ? 'email' : 'name';

        $authenticated = Auth::guard('web')->attempt([
            $field => $request->account,
            'password' => $request->password,
        ], $request->boolean('remember_me'));

        if (! $authenticated) {
            return back()
                ->withInput($request->only('account'))
                ->with('error', ucfirst($field).' or password is incorrect.');
        }

        $request->session()->regenerate();

        return redirect()
            ->intended(route('dashboard'))
            ->with('success', 'Welcome back, '.$request->user()->name.'!');
    }

    /**
     * Log the current user out.
     */
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have been logged out.');
    }
}
