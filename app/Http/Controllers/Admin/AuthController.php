<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Admin\AuthenticateAdmin;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('admin.auth.login');
    }

    public function login(LoginRequest $request, AuthenticateAdmin $authenticate): RedirectResponse
    {
        $validated = $request->safe()->only(['email', 'password']);

        if ($authenticate->handle($validated, true)) {
            $user = auth()->user();

            if ($user && $user->isSuperadmin()) {
                $target = Route::has('superadmin.dashboard')
                    ? route('superadmin.dashboard')
                    : '/superadmin';

                return redirect()->intended($target);
            }

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        auth()->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
