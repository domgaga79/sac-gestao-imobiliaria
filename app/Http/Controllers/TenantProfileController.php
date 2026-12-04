<?php

namespace App\Http\Controllers;

use App\Tenancy\CurrentTenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TenantProfileController
{
    public function edit(Request $request)
    {
        abort_unless($request->user()->role === 'admin', 403);

        $tenant = DB::table('tenants')->where('id', app(CurrentTenant::class)->id())->first();
        abort_unless($tenant, 404);
        $settings = json_decode($tenant->settings ?? '{}', true) ?: [];
        $settings = is_array($settings) ? $settings : [];

        return view('tenant.profile', compact('tenant', 'settings'));
    }

    public function update(Request $request)
    {
        abort_unless($request->user()->role === 'admin', 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'brand_name' => ['nullable', 'string', 'max:180'],
            'logo_url' => ['nullable', 'url', 'max:500', function ($attribute, $value, $fail) {
                if ($value && strtolower((string) parse_url($value, PHP_URL_SCHEME)) !== 'https') {
                    $fail('O endereço do logotipo deve usar HTTPS.');
                }
            }],
            'city' => ['nullable', 'string', 'max:100'],
            'contact_email' => ['nullable', 'email:rfc', 'max:180'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'website' => ['nullable', 'url', 'max:255', function ($attribute, $value, $fail) {
                $scheme = strtolower((string) parse_url((string) $value, PHP_URL_SCHEME));
                if ($value && !in_array($scheme, ['http', 'https'], true)) {
                    $fail('O endereço do site deve usar HTTP ou HTTPS.');
                }
            }],
            'timezone' => ['required', 'timezone'],
        ]);

        $tenantId = app(CurrentTenant::class)->id();
        $settings = json_decode(DB::table('tenants')->where('id', $tenantId)->value('settings') ?? '{}', true) ?: [];
        $settings = is_array($settings) ? $settings : [];
        $settings = array_merge($settings, [
            'brand_name' => trim((string) ($data['brand_name'] ?? '')),
            'logo_url' => trim((string) ($data['logo_url'] ?? '')),
            'city' => trim((string) ($data['city'] ?? '')),
            'contact_email' => mb_strtolower(trim((string) ($data['contact_email'] ?? ''))),
            'contact_phone' => trim((string) ($data['contact_phone'] ?? '')),
            'website' => trim((string) ($data['website'] ?? '')),
        ]);
        DB::table('tenants')->where('id', $tenantId)->update([
            'name' => trim($data['name']),
            'timezone' => $data['timezone'],
            'settings' => json_encode($settings, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            'updated_at' => now(),
        ]);

        return redirect()->route('tenant.profile.edit')->with('message', 'Perfil da empresa atualizado.');
    }
}
