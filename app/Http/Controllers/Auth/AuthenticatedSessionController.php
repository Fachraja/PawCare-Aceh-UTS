<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        try {
            $request->authenticate();
        } catch (ValidationException $e) {
            // Password tidak pernah dicatat, hanya email dan IP
            Log::channel('pawcare')->warning('Login gagal', [
                'email' => $request->input('email'),
                'ip' => $request->ip(),
            ]);

            throw $e;
        }

        $request->session()->regenerate();

        Log::channel('pawcare')->info('Login berhasil', [
            'user_id' => $request->user()->id,
            'role' => $request->user()->role,
            'ip' => $request->ip(),
        ]);

        return redirect()->intended(route($request->user()->dashboardRoute(), absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Log::channel('pawcare')->info('Logout', [
            'user_id' => Auth::id(),
        ]);

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
