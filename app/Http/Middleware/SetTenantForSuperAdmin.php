<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetTenantForSuperAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->isSuperAdmin()) {
            // Check if tenant is passed in query string
            if ($request->has('tenant')) {
                $tenantId = $request->get('tenant');
                $tenant = Tenant::find($tenantId);

                if ($tenant) {
                    Session::put('impersonated_tenant_id', $tenant->id);
                }

                // Redirect to remove query string
                return redirect()->to($request->url());
            }

            // Get tenant from session for super admin
            $tenantId = Session::get('impersonated_tenant_id');

            if ($tenantId) {
                // Temporarily set tenant_id on the user for scoping
                Auth::user()->setAttribute('tenant_id', $tenantId);
            }
        }

        return $next($request);
    }
}
