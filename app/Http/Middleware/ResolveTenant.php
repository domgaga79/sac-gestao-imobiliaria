<?php

namespace App\Http\Middleware;

use App\Tenancy\CurrentTenant;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResolveTenant
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        abort_unless($user && $user->active, 403);

        $memberships = DB::table('tenant_user')
            ->join('tenants', 'tenants.id', '=', 'tenant_user.tenant_id')
            ->where('tenant_user.user_id', $user->id)
            ->where('tenant_user.active', true)
            ->where('tenants.status', 'active');

        $request->attributes->set('active_tenant_count', (clone $memberships)->count());

        $membership = null;
        $selectedId = $request->session()->get('active_tenant_id');
        if ($selectedId) {
            $membership = (clone $memberships)->where('tenant_user.tenant_id', $selectedId)
                ->first(['tenant_user.tenant_id', 'tenant_user.role', 'tenant_user.person_id', 'tenants.name', 'tenants.timezone']);
        }

        if (!$membership) {
            $available = (clone $memberships)->get([
                'tenant_user.tenant_id', 'tenant_user.role', 'tenant_user.person_id', 'tenants.name', 'tenants.slug', 'tenants.timezone',
            ]);
            $request->session()->forget('active_tenant_id');
            if ($available->count() === 1) {
                $membership = $available->first();
                $request->session()->put('active_tenant_id', (int) $membership->tenant_id);
            } else {
                abort_if($available->isEmpty(), 403, 'Sua conta não está vinculada a uma empresa ativa.');
                return redirect()->route('tenant.select');
            }
        }

        $request->session()->put('active_tenant_id', (int) $membership->tenant_id);
        $user->setAttribute('role', $membership->role);
        $user->setAttribute('person_id', $membership->person_id);
        $request->attributes->set('current_tenant_name', $membership->name ?? 'Empresa');
        app(CurrentTenant::class)->set((int) $membership->tenant_id, (string) ($membership->timezone ?? 'America/Sao_Paulo'));

        return $next($request);
    }
}
