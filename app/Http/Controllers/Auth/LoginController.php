<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function show(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => __('auth.failed')]);
        }

        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();

            return back()->withErrors(['email' => __('auth.inactive')]);
        }

        $request->session()->regenerate();

        if ($user->preferred_language) {
            session(['locale' => $user->preferred_language]);
            app()->setLocale($user->preferred_language);
        }

        return redirect()->intended($this->homeFor($user));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    protected function homeFor($user): string
    {
        return match (true) {
            $user->isSuperAdmin() => route('superadmin.dashboard'),
            $user->isAdmin() => route('admin.dashboard'),
            $user->isStaff() => route('staff.dashboard'),
            default => route('student.dashboard'),
        };
    }
}
