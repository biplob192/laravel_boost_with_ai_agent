<?php

namespace Modules\AuthModule\app\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stancl\Tenancy\Tenancy;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        \Log::info('TenantMiddleware executed', [
            'auth' => auth()->check(),
            'tenant_id' => tenant('id'),
            'tenancy_initialized' => tenancy()->initialized,
        ]);

        // Initialize tenancy based on authenticated user's tenant_id if not already initialized
        if (auth()->check() && ! tenancy()->initialized) {
            $user = auth()->user();
            if ($user->tenant_id) {
                $tenant = Tenant::find($user->tenant_id);
                if ($tenant) {
                    tenancy()->initialize($tenant);
                    \Log::info('Tenant initialized', ['tenant_id' => $tenant->id]);
                }
            }
        }

        // Ensure the user's tenant_id matches the current tenant
        if (auth()->check() && tenancy()->initialized) {
            $user = auth()->user();
            $tenantId = tenant('id');

            if ($user->tenant_id !== $tenantId) {
                // If the user's tenant_id does not match the current tenant,
                // we can either abort or log them out.
                // For security, we'll log them out and redirect to login.
                auth()->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors([
                    'tenant' => 'You are not authorized to access this tenant.',
                ]);
            }
        }

        return $next($request);
    }
}
