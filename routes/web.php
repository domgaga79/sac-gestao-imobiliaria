<?php

use App\Http\Controllers\Workspace;
use App\Http\Controllers\LegalizaController;
use App\Http\Controllers\PlatformTenantController;
use App\Http\Controllers\TenantController;
use App\Http\Controllers\TenantProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;

Route::middleware('guest')->group(function () {
    Route::get('/entrar', fn () => view('login'))->name('login');
    Route::post('/entrar', function (Request $request) {
        $credentials = $request->validate(['email' => 'required|email', 'password' => 'required|string|max:72']);
        $credentials['email'] = strtolower($credentials['email']);
        abort_unless($request->session()->isStarted(), 419);
        if (!Auth::attempt($credentials + ['active' => true])) {
            throw ValidationException::withMessages(['email' => 'Credenciais inválidas ou conta indisponível.']);
        }
        $request->session()->regenerate();
        $memberships = DB::table('tenant_user')->join('tenants', 'tenants.id', '=', 'tenant_user.tenant_id')
            ->where('tenant_user.user_id', Auth::id())->where('tenant_user.active', true)
            ->where('tenants.status', 'active')->count();
        if ($memberships === 1) {
            $membership = DB::table('tenant_user')->join('tenants', 'tenants.id', '=', 'tenant_user.tenant_id')
                ->where('tenant_user.user_id', Auth::id())->where('tenant_user.active', true)
                ->where('tenants.status', 'active')->first(['tenant_user.tenant_id', 'tenant_user.role']);
            $request->session()->put('active_tenant_id', (int) $membership->tenant_id);
            return redirect()->intended($membership->role === 'cliente'
                ? route('client.status') : route('dashboard'));
        }
        return redirect()->route('tenant.select');
    })->middleware('throttle:8,1');

    Route::get('/senha/esqueci', fn () => view('auth.forgot-password'))->name('password.request');
    Route::post('/senha/esqueci', function (Request $request) {
        $request->validate(['email' => 'required|email:rfc|max:180']);
        Password::sendResetLink(['email' => strtolower($request->string('email')->toString())]);
        return back()->with('status', 'Se o e-mail estiver cadastrado, enviaremos um link para redefinir a senha.');
    })->middleware('throttle:5,1')->name('password.email');
    Route::get('/senha/redefinir/{token}', fn (string $token) => view('auth.reset-password', ['token' => $token]))
        ->name('password.reset');
    Route::post('/senha/redefinir', function (Request $request) {
        $data = $request->validate([
            'token' => 'required|string', 'email' => 'required|email:rfc|max:180',
            'password' => 'required|string|min:8|max:72|confirmed',
        ]);
        $data['email'] = strtolower($data['email']);
        $status = Password::reset($data, function ($user, string $password) {
            $user->forceFill(['password' => Hash::make($password)])->setRememberToken(str()->random(60));
            $user->save();
            DB::table('sessions')->where('user_id', $user->id)->delete();
        });
        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', 'Senha redefinida. Entre com sua nova senha.')
            : back()->withErrors(['email' => 'Não foi possível redefinir a senha. Solicite um novo link.']);
    })->middleware('throttle:5,1')->name('password.update');
});

Route::get('/catalogo/{tenantSlug}', [Workspace::class, 'catalog'])->middleware('throttle:60,1')->name('catalog');
Route::get('/catalogo/{tenantSlug}/pagina', [Workspace::class, 'catalogPage'])->middleware('throttle:60,1')->name('catalog.page');
Route::get('/catalogo/{tenantSlug}/imoveis/{propertyReference}/imagens/{fileId}', [Workspace::class, 'catalogPhoto'])
    ->whereNumber('fileId')->middleware('throttle:180,1')->name('catalog.photo');
Route::middleware('auth')->group(function () {
    Route::get('/empresas', [TenantController::class, 'select'])->name('tenant.select');
    Route::post('/empresas/ativar', [TenantController::class, 'activate'])->name('tenant.activate');
    Route::post('/sair', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    })->name('logout');
});
Route::middleware(['auth', 'platform.admin'])->prefix('plataforma')->name('platform.')->group(function () {
    Route::get('/empresas', [PlatformTenantController::class, 'index'])->name('tenants.index');
    Route::get('/empresas/nova', [PlatformTenantController::class, 'create'])->name('tenants.create');
    Route::post('/empresas', [PlatformTenantController::class, 'store'])->name('tenants.store');
    Route::post('/empresas/{tenant}/status', [PlatformTenantController::class, 'updateStatus'])
        ->whereNumber('tenant')->name('tenants.status');
});
Route::middleware(['auth', 'tenant.context'])->group(function () {
    Route::get('/empresa/perfil', [TenantProfileController::class, 'edit'])->name('tenant.profile.edit');
    Route::put('/empresa/perfil', [TenantProfileController::class, 'update'])->name('tenant.profile.update');
    Route::get('/cliente/procedimento', [Workspace::class, 'clientStatus'])->name('client.status');
    Route::get('/', [Workspace::class, 'dashboard'])->name('dashboard');
    Route::get('/painel/{module}', [Workspace::class, 'index'])->name('module.index');
    Route::get('/painel/{module}/novo', [Workspace::class, 'form'])->name('module.new');
    Route::get('/painel/{module}/{id}', [Workspace::class, 'form'])->whereNumber('id')->name('module.edit');
    Route::post('/painel/{module}/{id?}', [Workspace::class, 'save'])->whereNumber('id')->name('module.save');
    Route::post('/radar', [Workspace::class, 'saveSearch'])->name('radar.save');
    Route::post('/radar/{id}/remover', [Workspace::class, 'deleteSearch'])->whereNumber('id')->name('radar.delete');
    Route::post('/captacoes/{id}/converter', [Workspace::class, 'convert'])->whereNumber('id')->name('prospect.convert');
    Route::post('/arquivos/{module}/{id}', [Workspace::class, 'upload'])->whereNumber('id')->name('document.upload');
    Route::get('/arquivos/{id}', [Workspace::class, 'download'])->whereNumber('id')->name('document.download');
    Route::post('/arquivos/{id}/remover', [Workspace::class, 'deleteDocument'])->whereNumber('id')->name('document.delete');
});

Route::middleware(['auth', 'tenant.context', 'legaliza.access'])->prefix('regulariza')->name('legaliza.')->group(function () {
    Route::get('/', [LegalizaController::class, 'index'])->name('index');
    Route::post('/', [LegalizaController::class, 'create'])->name('create');
    Route::get('/{case}', [LegalizaController::class, 'show'])->whereNumber('case')->name('show');
    Route::get('/{case}/registros/{type}/{record?}', [LegalizaController::class, 'recordForm'])
        ->whereNumber(['case', 'record'])->name('record');
    Route::post('/{case}/registros/{type}/{record?}', [LegalizaController::class, 'saveRecord'])
        ->whereNumber(['case', 'record'])->name('save');
    Route::post('/{case}/avancar', [LegalizaController::class, 'advance'])->whereNumber('case')->name('advance');
    Route::post('/{case}/documentos/{record}', [LegalizaController::class, 'upload'])
        ->whereNumber(['case', 'record'])->name('upload');
    Route::post('/{case}/documentos/{file}/remover', [LegalizaController::class, 'deleteFile'])
        ->whereNumber(['case', 'file'])->name('delete');
    Route::get('/{case}/documentos/{file}', [LegalizaController::class, 'download'])
        ->whereNumber(['case', 'file'])->name('download');
    Route::get('/{case}/exportar/{format}', [LegalizaController::class, 'export'])
        ->whereNumber('case')->whereIn('format', ['json', 'geojson', 'minuta-crf', 'minutas-notificacao', 'tar'])->name('export');
});


// Compatibilidade com links antigos do fluxo de núcleos REURB.
Route::get('/legaliza', fn () => redirect('/regulariza', 301));
Route::get('/legaliza/{path}', fn (string $path) => redirect('/regulariza/'.$path, 301))->where('path', '.*');


// Acesso publico exclusivo ao ambiente demonstrativo.
Route::post(
    '/demonstracao',
    \App\Http\Controllers\DemoLoginController::class
)->middleware(['guest', 'throttle:10,1'])
  ->name('demo.login');
