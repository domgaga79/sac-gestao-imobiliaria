<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TenantController
{
    public function select(Request $request)
    {
        $tenants = DB::table('tenant_user')
            ->join('tenants', 'tenants.id', '=', 'tenant_user.tenant_id')
            ->where('tenant_user.user_id', $request->user()->id)
            ->where('tenant_user.active', true)
            ->where('tenants.status', 'active')
            ->orderBy('tenants.name')
            ->get(['tenants.id', 'tenants.name', 'tenants.slug', 'tenant_user.role']);

        abort_if($tenants->isEmpty(), 403, 'Sua conta não está vinculada a uma empresa ativa.');
        if ($tenants->count() === 1) {
            $request->session()->put('active_tenant_id', (int) $tenants->first()->id);
            return redirect()->route('dashboard');
        }

        return view('tenants.select', compact('tenants'));
    }

    public function activate(Request $request)
    {
        $data = $request->validate(['tenant_id' => 'required|integer']);
        $tenant = DB::table('tenant_user')
            ->join('tenants', 'tenants.id', '=', 'tenant_user.tenant_id')
            ->where('tenant_user.user_id', $request->user()->id)
            ->where('tenant_user.active', true)
            ->where('tenants.status', 'active')
            ->where('tenants.id', $data['tenant_id'])
            ->exists();
        abort_unless($tenant, 403);

        $request->session()->put('active_tenant_id', (int) $data['tenant_id']);
        return redirect()->intended(route('dashboard'));
    }
}
