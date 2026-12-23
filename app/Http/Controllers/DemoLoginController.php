<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DemoLoginController
{
    public function __invoke(Request $request)
    {
        abort_if(Auth::check(), 403);

        $user = User::query()
            ->where('email', 'demo@sac.example')
            ->where('active', true)
            ->whereNull('platform_role')
            ->first();

        abort_unless($user, 503);

        $memberships = DB::table('tenant_user')
            ->join(
                'tenants',
                'tenants.id',
                '=',
                'tenant_user.tenant_id'
            )
            ->where('tenant_user.user_id', $user->id)
            ->get([
                'tenant_user.tenant_id',
                'tenant_user.role',
                'tenant_user.active',
                'tenants.slug',
                'tenants.status',
                'tenants.settings',
            ]);

        abort_unless(
            $memberships->count() === 1,
            503
        );

        $membership = $memberships->first();

        $settings = json_decode(
            $membership->settings ?? '{}',
            true
        );

        abort_unless(
            $membership->slug === 'sac-demo' &&
            $membership->status === 'active' &&
            (bool) $membership->active &&
            $membership->role === 'admin' &&
            ($settings['sac_demo'] ?? false) === true,
            503
        );

        $request->session()->invalidate();

        Auth::login($user, false);

        $request->session()->regenerate();
        $request->session()->regenerateToken();

        $request->session()->put(
            'active_tenant_id',
            (int) $membership->tenant_id
        );

        return redirect()
            ->route('dashboard')
            ->withHeaders([
                'Cache-Control' =>
                    'private, no-store, no-cache, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => '0',
            ]);
    }
}
