<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EnsureDemoReadOnly
{
    public const EMAIL = 'demo@sac.example';
    public const SLUG = 'sac-demo';

    public function handle(Request $request, Closure $next)
    {

        // A conta publica nao possui recuperacao de senha.
        if (
            $request->isMethod('POST') &&
            $request->routeIs('password.email', 'password.update') &&
            strtolower(trim((string) $request->input('email', '')))
                === self::EMAIL
        ) {
            return response()->json([
                'message' => 'Conta demonstrativa: operacao indisponivel.',
            ], 403);
        }

        $user = $request->user();

        if (!$user || strtolower((string) $user->email) !== self::EMAIL) {
            return $next($request);
        }

        $request->attributes->set('sac_demo', true);

        // Permite encerrar a sessao mesmo se a empresa
        // demonstrativa estiver suspensa.
        if ($request->routeIs('logout') &&
            $request->isMethod('POST')) {
            return $next($request);
        }

        abort_unless(
            $user->active && $user->platform_role === null,
            403
        );

        $memberships = DB::table('tenant_user')
            ->join('tenants', 'tenants.id', '=', 'tenant_user.tenant_id')
            ->where('tenant_user.user_id', $user->id)
            ->get([
                'tenant_user.tenant_id',
                'tenant_user.active',
                'tenant_user.role',
                'tenants.slug',
                'tenants.status',
            ]);

        abort_unless($memberships->count() === 1, 403);

        $membership = $memberships->first();

        abort_unless(
            $membership->slug === self::SLUG &&
            $membership->status === 'active' &&
            (bool) $membership->active &&
            $membership->role === 'admin',
            403
        );

        $request->session()->put(
            'active_tenant_id',
            (int) $membership->tenant_id
        );

        $allowed = [
            'dashboard',
            'module.index',
            'module.edit',
            'tenant.profile.edit',
            'legaliza.index',
            'legaliza.show',
            'legaliza.record',
            'document.download',
            'legaliza.download',
        ];

        if (
            in_array($request->method(), ['GET', 'HEAD'], true) &&
            $request->routeIs(...$allowed) &&
            !(
                $request->routeIs('legaliza.record') &&
                !$request->route('record')
            )
        ) {
            return $this->noCache($next($request));
        }

        $message = 'Ambiente demonstrativo: alterações desabilitadas.';

        if ($request->expectsJson()) {
            return $this->noCache(response()->json([
                'message' => $message,
                'demo' => true,
            ], 403));
        }

        return $this->noCache(response()->view(
            'partials.demo-blocked',
            ['message' => $message],
            403
        ));
    }

    private function noCache($response)
    {
        $response->headers->set(
            'Cache-Control',
            'private, no-store, no-cache, must-revalidate, max-age=0'
        );

        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');

        return $response;
    }
}
