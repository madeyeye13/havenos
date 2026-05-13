<?php

// app/Http/Middleware/ScopeBranch.php
namespace App\Http\Middleware;

use App\Support\Tenancy\TenantContext;
use Closure;
use Illuminate\Http\Request;

class ScopeBranch
{
    public function handle(Request $request, Closure $next): mixed
    {
        $tenant = TenantContext::require();

        $branchId = $request->route('branch')
            ?? $request->input('branch_id')
            ?? session('active_branch_id');

        if ($branchId) {
            // Verify this branch actually belongs to this tenant
            $branch = \App\Models\Tenant\Branch::where('id', $branchId)
                ->where('tenant_id', $tenant->id)
                ->where('is_active', true)
                ->first();

            if (! $branch) {
                abort(403, 'Branch not found or does not belong to your organisation.');
            }

            // Store in session so subsequent requests remember it
            session(['active_branch_id' => $branch->id]);
            app()->instance(\App\Models\Tenant\Branch::class, $branch);
            $request->merge(['resolved_branch' => $branch]);
        }

        return $next($request);
    }
}