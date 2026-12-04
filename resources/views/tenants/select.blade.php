<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Escolher empresa · SAC - Sistema Auxiliar do Corretor</title>
    <meta name="description" content="SAC - Sistema Auxiliar do Corretor. Gestão imobiliária e regularização para corretores.">
    <meta property="og:type" content="website"><meta property="og:site_name" content="SAC - Sistema Auxiliar do Corretor">
    <meta property="og:title" content="SAC - Sistema Auxiliar do Corretor"><meta property="og:description" content="Gestão imobiliária e regularização para corretores.">
    <meta property="og:url" content="{{ request()->url() }}"><meta property="og:image" content="{{ asset('sac-og-v2.png') }}">
    <meta property="og:image:secure_url" content="{{ asset('sac-og-v2.png') }}"><meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1734"><meta property="og:image:height" content="907"><meta property="og:image:alt" content="Marca SAC - Sistema Auxiliar do Corretor">
    <meta name="twitter:card" content="summary_large_image"><meta name="twitter:image" content="{{ asset('sac-og-v2.png') }}">
    <link rel="icon" type="image/png" sizes="1254x1254" href="{{ asset('sac-brand.png') }}?v=sac-brand-20261128-1">
    <link rel="stylesheet" href="{{ asset('asc.css') }}?v=sac-brand-rounded-v7-20261128">
</head>
<body class="auth-page">
<main class="auth-card">
    <span class="brand-lockup sac-brand-lockup"><img class="sac-brand-image" src="{{ asset('sac-brand.png') }}" alt="Marca SAC"></span>
    <p class="eyebrow">SAC - Sistema Auxiliar do Corretor</p>
    <h1>Escolha a empresa</h1>
    <p>Selecione o espaço de trabalho que deseja acessar.</p>
    <form method="post" action="{{ route('tenant.activate') }}">
        @csrf
        <label for="tenant_id">Empresa</label>
        <select name="tenant_id" id="tenant_id" required>
            @foreach ($tenants as $tenant)
                <option value="{{ $tenant->id }}">{{ $tenant->name }}</option>
            @endforeach
        </select>
        <button class="button button-primary" type="submit">Continuar</button>
    </form>
</main>
</body>
</html>
