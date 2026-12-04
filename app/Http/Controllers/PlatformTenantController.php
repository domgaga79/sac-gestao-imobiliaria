<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class PlatformTenantController
{
    public function index()
    {
        $tenants = DB::table('tenants')
            ->leftJoin('tenant_user', 'tenant_user.tenant_id', '=', 'tenants.id')
            ->select('tenants.id', 'tenants.name', 'tenants.slug', 'tenants.status', 'tenants.created_at')
            ->selectRaw('COUNT(tenant_user.id) AS members_count')
            ->groupBy('tenants.id', 'tenants.name', 'tenants.slug', 'tenants.status', 'tenants.created_at')
            ->orderBy('tenants.name')
            ->get();

        return view('platform.tenants.index', compact('tenants'));
    }

    public function create()
    {
        return view('platform.tenants.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'admin_name' => ['required', 'string', 'max:255'],
            'admin_email' => ['required', 'email:rfc', 'max:180'],
        ]);

        $email = Str::lower(trim($data['admin_email']));
        $name = trim($data['name']);
        $slugBase = substr(Str::slug($name), 0, 64) ?: 'empresa';
        $slug = $slugBase;
        $suffix = 2;
        while (DB::table('tenants')->where('slug', $slug)->exists()) {
            $slug = $slugBase.'-'.$suffix++;
        }

        [$tenantId, $createdUser] = DB::transaction(function () use ($data, $email, $name, $slug) {
            $user = DB::table('users')->whereRaw('LOWER(email) = ?', [$email])->first();
            if ($user && !(bool) $user->active) {
                throw ValidationException::withMessages([
                    'admin_email' => 'A conta informada está desativada. Reative-a antes de vinculá-la à empresa.',
                ]);
            }

            $now = now();
            $tenantId = DB::table('tenants')->insertGetId([
                'name' => $name,
                'slug' => $slug,
                'status' => 'active',
                'timezone' => 'America/Sao_Paulo',
                'settings' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $createdUser = !$user;
            $userId = $user?->id;
            if ($createdUser) {
                $userId = DB::table('users')->insertGetId([
                    'name' => trim($data['admin_name']),
                    'email' => $email,
                    'password' => Hash::make(Str::random(48)),
                    'role' => 'admin',
                    'active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            DB::table('tenant_user')->insert([
                'tenant_id' => $tenantId,
                'user_id' => $userId,
                'person_id' => null,
                'role' => 'admin',
                'active' => true,
                'joined_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            return [$tenantId, $createdUser];
        });

        $message = 'Empresa criada e administradora vinculada.';
        if ($createdUser) {
            try {
                $status = Password::sendResetLink(['email' => $email]);
                $message .= $status === Password::RESET_LINK_SENT
                    ? ' Enviamos um link para definir a senha inicial.'
                    : ' A conta foi criada; solicite a redefinição de senha pela tela de entrada se o e-mail não chegar.';
            } catch (Throwable $exception) {
                report($exception);
                $message .= ' A conta foi criada, mas não foi possível enviar o e-mail. A administradora poderá usar “Esqueci minha senha” na tela de entrada.';
            }
        }

        return redirect()->route('platform.tenants.index')->with('message', $message);
    }

    public function updateStatus(Request $request, int $tenant)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['active', 'suspended'])],
        ]);

        abort_unless(DB::table('tenants')->where('id', $tenant)->exists(), 404);
        DB::table('tenants')->where('id', $tenant)->update([
            'status' => $data['status'],
            'updated_at' => now(),
        ]);

        $message = $data['status'] === 'suspended'
            ? 'Empresa suspensa. Seus dados foram preservados.'
            : 'Empresa reativada.';

        return redirect()->route('platform.tenants.index')->with('message', $message);
    }
}
