<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#10263a">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}?v=sac-brand-rounded-v7-20261128">
    <link rel="icon" type="image/png" sizes="1254x1254" href="{{ asset('sac-brand.png') }}?v=sac-brand-20261128-1">
    <title>@yield('title', 'Visão geral') · SAC - Sistema Auxiliar do Corretor</title>
    <meta name="description" content="SAC - Sistema Auxiliar do Corretor. Gestão imobiliária e regularização em um só lugar.">
    <link rel="canonical" href="{{ request()->url() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="SAC - Sistema Auxiliar do Corretor">
    <meta property="og:title" content="SAC - Sistema Auxiliar do Corretor">
    <meta property="og:description" content="Gestão imobiliária e regularização para corretores.">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:image" content="{{ asset('sac-og-v2.png') }}">
    <meta property="og:image:secure_url" content="{{ asset('sac-og-v2.png') }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1734">
    <meta property="og:image:height" content="907">
    <meta property="og:image:alt" content="Marca SAC - Sistema Auxiliar do Corretor">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="SAC - Sistema Auxiliar do Corretor">
    <meta name="twitter:description" content="Gestão imobiliária e regularização para corretores.">
    <meta name="twitter:image" content="{{ asset('sac-og-v2.png') }}">
    <link rel="stylesheet" href="{{ asset('asc.css') }}?v=sac-login-mobile-v1-20261129">
</head>
<body>
<a class="skip" href="#conteudo">Ir para o conteúdo</a>
@auth
@if(auth()->user()->role === 'cliente')
<div class="client-shell">
    <header class="client-header">
        <a class="brand client-brand" href="{{ route('client.status') }}"><span class="brand-lockup sac-brand-lockup"><img class="sac-brand-image" src="{{ asset('sac-brand.png') }}" alt="Marca SAC"></span></a>
        <div class="account">@if((int) request()->attributes->get('active_tenant_count', 1) >= 2)<a class="quiet tenant-name" href="{{ route('tenant.select') }}">{{ request()->attributes->get('current_tenant_name', 'Empresa') }}</a>@else<span class="tenant-name">{{ request()->attributes->get('current_tenant_name', 'Empresa') }}</span>@endif<span>{{ auth()->user()->name }}</span><form action="{{ route('logout') }}" method="post">@csrf<button class="quiet">Sair</button></form></div>
    </header>
    <main id="conteudo" class="client-content">
        @if(session('message'))<div class="notice" role="status">{{ session('message') }}</div>@endif
        @if($errors->any())<div class="notice error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        @yield('main')
    </main>
</div>
@else
<div class="shell">
    <aside>
        <a class="brand sidebar-brand" href="{{ route('dashboard') }}"><span class="brand-lockup sac-brand-lockup"><img class="sac-brand-image" src="{{ asset('sac-brand.png') }}" alt="Marca SAC"></span></a>
        <button class="menu-toggle" type="button" aria-label="Abrir menu" aria-expanded="false" aria-controls="primary-nav">
            <span class="menu-icon" aria-hidden="true"><i></i><i></i><i></i></span>
            <span class="menu-toggle-label">Menu</span>
        </button>
        <nav id="primary-nav" aria-label="Navegação principal">
            <a @if(request()->routeIs('dashboard')) aria-current="page" @endif href="{{ route('dashboard') }}"><span>◫</span> Visão geral</a>
            <div class="nav-group">
                <div class="nav-label">Regularização</div>
                @if(in_array(auth()->user()->role, ['admin', 'atendimento'], true))
                    <a @if(request()->routeIs('legaliza.*')) aria-current="page" @endif href="{{ route('legaliza.index') }}"><span aria-hidden="true">▤</span> Regulariza <small>REURB-S</small></a>
                @endif
                <a @if(request()->route('module') === 'cases') aria-current="page" @endif href="{{ route('module.index', 'cases') }}"><span aria-hidden="true">▣</span> Legaliza</a>
            </div>
            <div class="nav-group">
                <div class="nav-label">Carteira</div>
                @foreach (['properties' => '⌂', 'people' => '◎'] as $item => $icon)
                    <a @if(request()->route('module') === $item) aria-current="page" @endif href="{{ route('module.index', $item) }}"><span aria-hidden="true">{{ $icon }}</span> {{ config("asc.$item.0") }}</a>
                @endforeach
            </div>
            <div class="nav-group">
                <div class="nav-label">Comercial</div>
                @foreach (['opportunities' => '◇', 'prospects' => '↗', 'visits' => '▦', 'proposals' => '≡'] as $item => $icon)
                    <a @if(request()->route('module') === $item) aria-current="page" @endif href="{{ route('module.index', $item) }}"><span aria-hidden="true">{{ $icon }}</span> {{ config("asc.$item.0") }}</a>
                @endforeach
            </div>
            <div class="nav-group">
                <div class="nav-label">Gestão</div>
                <a @if(request()->route('module') === 'tasks') aria-current="page" @endif href="{{ route('module.index', 'tasks') }}"><span aria-hidden="true">✓</span> {{ config('asc.tasks.0') }}</a>
                @if(auth()->user()->role === 'admin')
                    <a @if(request()->route('module') === 'users') aria-current="page" @endif href="{{ route('module.index', 'users') }}"><span aria-hidden="true">◉</span> {{ config('asc.users.0') }}</a>
                    <a @if(request()->routeIs('tenant.profile.*')) aria-current="page" @endif href="{{ route('tenant.profile.edit') }}"><span aria-hidden="true">⚙</span> Perfil da empresa</a>
                @endif
                @if(auth()->user()->platform_role === 'super_admin')
                    <a @if(request()->routeIs('platform.tenants.*')) aria-current="page" @endif href="{{ route('platform.tenants.index') }}"><span aria-hidden="true">◇</span> Empresas SAC</a>
                @endif
            </div>
        </nav>
        <footer>Bacuri Digital</footer>
    </aside>
    <div class="workspace">
        <header>
            <span class="tenant-name">{{ request()->attributes->get('current_tenant_name', 'Painel de gestão') }}</span>
            <div class="account">@if((int) request()->attributes->get('active_tenant_count', 1) >= 2)<a class="quiet" href="{{ route('tenant.select') }}">Trocar empresa</a>@endif<span>{{ auth()->user()->name }}</span><form action="{{ route('logout') }}" method="post">@csrf<button class="quiet">Sair</button></form></div>
        </header>
        <main id="conteudo">
            @if(session('message'))<div class="notice" role="status">{{ session('message') }}</div>@endif
            @if($errors->any())
                <div class="notice error" role="alert"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            @yield('main')
        </main>
    </div>
</div>
<script>
(() => {
    const aside = document.querySelector('.shell aside');
    const toggle = document.querySelector('.menu-toggle');
    const nav = document.getElementById('primary-nav');
    if (!aside || !toggle || !nav) return;

    const mobile = window.matchMedia('(max-width: 700px)');
    aside.classList.add('menu-ready');

    const setMenuOpen = (open) => {
        const expanded = mobile.matches && open;
        aside.classList.toggle('menu-open', expanded);
        toggle.setAttribute('aria-expanded', String(expanded));
        toggle.setAttribute('aria-label', expanded ? 'Fechar menu' : 'Abrir menu');
    };

    toggle.addEventListener('click', () => setMenuOpen(!aside.classList.contains('menu-open')));
    nav.addEventListener('click', (event) => {
        if (mobile.matches && event.target.closest('a')) setMenuOpen(false);
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && aside.classList.contains('menu-open')) {
            setMenuOpen(false);
            toggle.focus();
        }
    });
    mobile.addEventListener('change', () => setMenuOpen(false));
})();
</script>
@endif
@else
<main id="conteudo" class="login">@yield('guest')</main>
@endauth
<script>
document.querySelectorAll('[data-phone-mask]').forEach((input) => {
    const formatPhone = (value) => {
        let digits = value.replace(/\D/g, '');
        if (digits.startsWith('55') && (digits.length === 12 || digits.length === 13)) digits = digits.slice(2);
        digits = digits.slice(0, 11);
        if (!digits) return '';
        if (digits.length <= 2) return `(${digits}`;
        if (digits.length <= 10) {
            return `(${digits.slice(0, 2)}) ${digits.slice(2, 6)}${digits.length > 6 ? `-${digits.slice(6)}` : ''}`;
        }
        return `(${digits.slice(0, 2)}) ${digits.slice(2, 7)}-${digits.slice(7)}`;
    };
    const digitCountBefore = (value, position) => (value.slice(0, position).match(/\d/g) || []).length;
    const positionAfterDigits = (value, count) => {
        if (count === 0) return 0;
        let seen = 0;
        for (let index = 0; index < value.length; index++) {
            if (/\d/.test(value[index]) && ++seen === count) return index + 1;
        }
        return value.length;
    };
    const applyMask = () => {
        const start = input.selectionStart ?? input.value.length;
        const digitsBefore = digitCountBefore(input.value, start);
        const formatted = formatPhone(input.value);
        if (formatted !== input.value) {
            input.value = formatted;
            const caret = positionAfterDigits(formatted, Math.min(digitsBefore, formatted.replace(/\D/g, '').length));
            input.setSelectionRange(caret, caret);
        }
    };
    input.addEventListener('input', applyMask);
    applyMask();
});
</script>
<script>
document.querySelectorAll('form[data-upload-progress]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        const input = form.querySelector('input[type="file"]');
        if (!input || !input.files || input.files.length === 0 || form.dataset.uploading === 'true') return;

        event.preventDefault();
        form.dataset.uploading = 'true';

        const submitButton = form.querySelector('button[type="submit"], button:not([type])');
        const progressBox = document.createElement('div');
        progressBox.className = 'upload-progress';
        progressBox.setAttribute('role', 'status');

        const status = document.createElement('div');
        status.className = 'upload-progress-status';
        status.setAttribute('aria-live', 'polite');
        status.textContent = 'Preparando envio: 0%';

        const bar = document.createElement('progress');
        bar.max = 100;
        bar.value = 0;
        bar.setAttribute('aria-label', 'Percentual do anexo enviado');

        progressBox.append(status, bar);
        form.insertAdjacentElement('afterend', progressBox);
        if (submitButton) submitButton.disabled = true;

        const request = new XMLHttpRequest();
        request.open('POST', form.action, true);
        request.upload.addEventListener('progress', (progressEvent) => {
            if (!progressEvent.lengthComputable) {
                status.textContent = 'Enviando arquivo…';
                return;
            }
            const percent = Math.min(100, Math.round((progressEvent.loaded / progressEvent.total) * 100));
            bar.value = percent;
            status.textContent = percent < 100
                ? `Enviando arquivo: ${percent}%`
                : 'Arquivo enviado. Finalizando…';
        });
        request.addEventListener('load', () => {
            if (request.status >= 200 && request.status < 400 && request.responseURL && request.responseURL !== form.action) {
                bar.value = 100;
                status.textContent = 'Envio concluído: 100%';
                window.location.assign(request.responseURL);
                return;
            }
            form.dataset.uploading = 'false';
            if (submitButton) submitButton.disabled = false;
            progressBox.classList.add('upload-progress-error');
            status.textContent = request.status === 413
                ? 'O servidor recusou o arquivo por exceder o limite de envio configurado.'
                : 'Não foi possível concluir o envio. Confira o arquivo e tente novamente.';
        });
        request.addEventListener('error', () => {
            form.dataset.uploading = 'false';
            if (submitButton) submitButton.disabled = false;
            progressBox.classList.add('upload-progress-error');
            status.textContent = 'Falha de conexão durante o envio. Tente novamente.';
        });
        request.send(new FormData(form));
    });
});
</script>
<script>
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('{{ asset('service-worker.js') }}').catch(() => {});
    });
}
</script>
@include('partials.demo-popup')
</body>
</html>
