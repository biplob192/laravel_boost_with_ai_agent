<?php

namespace Modules\AuthModule\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('authmodule::login');
    }

    /**
     * Handle a login request.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        // Determine tenant context (if any)
        $tenantId = $request->input('tenant_id', null);

        // If tenant_id is provided, we need to scope the user lookup to that tenant
        $user = User::where('email', $credentials['email'])
            ->when($tenantId, function ($query) use ($tenantId) {
                return $query->where('tenant_id', $tenantId);
            })
            ->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        // Ensure the user belongs to the current tenant (if tenant context is set)
        // This is a simple check; you may need more sophisticated logic for multi-tenant login
        if ($tenantId && $user->tenant_id != $tenantId) {
            throw ValidationException::withMessages([
                'email' => __('auth.tenant_mismatch'),
            ]);
        }

        Auth::login($user, $request->boolean('remember'));

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Log the user out.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
