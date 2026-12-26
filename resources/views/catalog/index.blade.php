<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="index,follow">
    <meta name="theme-color" content="#10263a">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('sac-icon.png') }}?v=20261128-1">
    <title>{{ $brandName }} · Imóveis</title>
    <meta name="description" content="Imóveis disponíveis anunciados por {{ $brandName }}.">
    <link rel="canonical" href="{{ route('catalog.page', $tenant->slug) }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $brandName }}">
    <meta property="og:title" content="Imóveis disponíveis · {{ $brandName }}">
    <meta property="og:description" content="Consulte os imóveis anunciados por {{ $brandName }}.">
    <meta property="og:url" content="{{ route('catalog.page', $tenant->slug) }}">
    <meta property="og:image" content="{{ asset('sac-og-v2.png') }}">
    <meta property="og:image:secure_url" content="{{ asset('sac-og-v2.png') }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1734">
    <meta property="og:image:height" content="907">
    <meta property="og:image:alt" content="SAC - Sistema Auxiliar do Corretor">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Imóveis disponíveis · {{ $brandName }}">
    <meta name="twitter:description" content="Consulte os imóveis anunciados por {{ $brandName }}.">
    <meta name="twitter:image" content="{{ asset('sac-og-v2.png') }}">
    <style>
        :root{color-scheme:light;--navy:#10263a;--navy2:#19384f;--gold:#bd9552;--ink:#1d2b38;--muted:#627181;--border:#dce3e8;--canvas:#f4f6f8;--white:#fff;--success:#315f43}
        *{box-sizing:border-box}body{margin:0;color:var(--ink);background:var(--canvas);font:15px/1.55 Inter,"Segoe UI",Roboto,Arial,sans-serif;-webkit-font-smoothing:antialiased}
        a{color:inherit}.wrap{width:min(1120px,calc(100% - 32px));margin:0 auto}.top{background:var(--navy);color:white}.top-inner{display:flex;align-items:center;justify-content:space-between;gap:22px;padding:16px 0}.brand{display:flex;align-items:center;gap:14px;min-width:0}.logo{display:grid;width:76px;height:76px;flex:0 0 76px;place-items:center;overflow:hidden;border:0;border-radius:22%;background:transparent;color:white;font-size:24px;font-weight:800}.logo img{display:block;width:100%;height:100%;object-fit:contain;border:0;border-radius:22%;background:transparent}.brand h1{margin:0;color:white;font-size:clamp(20px,3vw,29px);line-height:1.2}.brand p{margin:4px 0 0;color:#d7e0e7;font-size:13px}.contact{display:flex;flex-wrap:wrap;justify-content:flex-end;gap:8px}.contact a{display:inline-flex;align-items:center;min-height:38px;padding:7px 11px;border:1px solid rgb(255 255 255 / 28%);border-radius:7px;color:white;text-decoration:none;font-size:13px}.contact a:hover{background:var(--navy2)}
        main{padding:34px 0 54px}.intro{margin-bottom:20px}.eyebrow{color:#806532;font-size:10px;font-weight:750;letter-spacing:.14em;text-transform:uppercase}.intro h2{margin:4px 0;color:var(--navy);font-size:clamp(24px,3vw,34px);letter-spacing:-.03em}.intro p{margin:0;color:var(--muted)}.grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}.card{overflow:hidden;border:1px solid var(--border);border-radius:11px;background:var(--white);box-shadow:0 2px 8px rgb(16 38 58 / 5%)}.card-top{display:flex;height:190px;align-items:center;justify-content:center;overflow:hidden;background:linear-gradient(135deg,#e9eef1,#f7f8f9);color:#8a9aa6;font-size:32px}.photo-gallery{display:flex;width:100%;height:100%;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:thin}.photo-gallery img{display:block;flex:0 0 100%;width:100%;height:100%;object-fit:cover;scroll-snap-align:start}.card-body{padding:17px}.pill{display:inline-block;padding:3px 8px;border-radius:999px;color:var(--success);background:#edf6f0;font-size:11px;font-weight:700}.card h3{margin:10px 0 5px;color:var(--navy);font-size:18px;line-height:1.35}.location{margin:0;color:var(--muted);font-size:13px}.description{margin:9px 0 0;color:var(--muted);font-size:13px;line-height:1.5;white-space:pre-line}.price{margin:12px 0 4px;color:var(--navy);font-size:21px;font-weight:750}.area{color:var(--muted);font-size:12px}.card-foot{margin-top:14px;padding-top:12px;border-top:1px solid #e8edf0}.card-foot a{color:#234d6b;font-size:13px;font-weight:700;text-decoration:none}.card-foot a:hover{text-decoration:underline}.empty{padding:32px;border:1px dashed #c7d1d8;border-radius:10px;background:white;color:var(--muted);text-align:center}.pages{display:flex;align-items:center;justify-content:center;gap:14px;margin-top:24px;color:var(--muted);font-size:13px}.pages a{padding:7px 11px;border:1px solid var(--border);border-radius:7px;background:white;color:var(--navy);text-decoration:none}.foot{padding:18px 0;border-top:1px solid var(--border);color:var(--muted);font-size:12px}.foot .wrap{display:flex;justify-content:space-between;gap:12px}
        @media(max-width:800px){.grid{grid-template-columns:repeat(2,minmax(0,1fr))}.top-inner{align-items:flex-start;flex-direction:column}.contact{justify-content:flex-start}}
        @media(max-width:540px){.wrap{width:min(100% - 24px,1120px)}.grid{grid-template-columns:1fr}.top-inner{padding:17px 0}.logo{width:54px;height:54px;flex-basis:54px}.contact a{flex:1 1 auto;justify-content:center}.foot .wrap{flex-direction:column}}
    </style>
</head>
<body>
<header class="top">
    <div class="wrap top-inner">
        <div class="brand">
            <div class="logo">
                @if($logoUrl)<img src="{{ $logoUrl }}" alt="Marca de {{ $brandName }}" referrerpolicy="no-referrer">@else{{ mb_strtoupper(mb_substr($brandName, 0, 1)) }}@endif
            </div>
            <div>
                <h1>{{ $brandName }}</h1>
                <p>Imóveis disponíveis para venda e locação</p>
            </div>
        </div>
        <nav class="contact" aria-label="Contato da empresa">
            @if(!empty($settings['contact_phone']))<a href="tel:{{ preg_replace('/\D+/', '', $settings['contact_phone']) }}">{{ $settings['contact_phone'] }}</a>@endif
            @if(!empty($settings['contact_email']))<a href="mailto:{{ $settings['contact_email'] }}">Enviar e-mail</a>@endif
            @if($website)<a href="{{ $website }}" target="_blank" rel="noopener noreferrer">Site da empresa</a>@endif
        </nav>
    </div>
</header>
<main class="wrap">
    <div class="intro">
        <span class="eyebrow">{{ $catalogCity }}</span>
        <h2>Imóveis disponíveis</h2>
        <p>Consulte os imóveis anunciados por {{ $brandName }}.</p>
    </div>

    @if($properties->count())
        <section class="grid" aria-label="Imóveis anunciados">
            @foreach($properties as $property)
                @php
                    $purposeLabel = $property->purpose === 'venda' ? 'À venda' : 'Para locação';
                    $contactSubject = rawurlencode('Tenho interesse no imóvel '.$property->reference);
                @endphp
                <article class="card">
                    <div class="card-top">
                        @if(count($property->photos))
                            <div class="photo-gallery" role="group" aria-label="Fotos de {{ $property->title }}">
                                @foreach($property->photos as $photo)
                                    <img src="{{ $photo['url'] }}" alt="{{ $photo['name'] }} — {{ $property->title }}" loading="lazy" decoding="async">
                                @endforeach
                            </div>
                        @else
                            <span aria-hidden="true">⌂</span>
                        @endif
                    </div>
                    <div class="card-body">
                        <span class="pill">{{ $purposeLabel }}</span>
                        <h3>{{ $property->title }}</h3>
                        <p class="location">{{ $property->district }} · {{ $property->city }}</p>
                        @if($property->description)<p class="description">{{ $property->description }}</p>@endif
                        <p class="price">R$ {{ number_format((float) $property->price, 2, ',', '.') }}{{ $property->purpose === 'locacao' ? ' / mês' : '' }}</p>
                        @if($property->area_m2)<span class="area">{{ number_format((float) $property->area_m2, 0, ',', '.') }} m²</span>@endif
                        <div class="card-foot">
                            @if(!empty($settings['contact_email']))
                                <a href="mailto:{{ $settings['contact_email'] }}?subject={{ $contactSubject }}">Consultar imóvel · {{ $property->reference }}</a>
                            @elseif(!empty($settings['contact_phone']))
                                <a href="tel:{{ preg_replace('/\D+/', '', $settings['contact_phone']) }}">Ligue e informe {{ $property->reference }}</a>
                            @else
                                <span class="area">Referência {{ $property->reference }}</span>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </section>
        @if($properties->hasPages())
            <nav class="pages" aria-label="Paginação dos imóveis">
                @if($properties->previousPageUrl())<a href="{{ $properties->previousPageUrl() }}">← Anterior</a>@endif
                <span>Página {{ $properties->currentPage() }} de {{ $properties->lastPage() }}</span>
                @if($properties->nextPageUrl())<a href="{{ $properties->nextPageUrl() }}">Próxima →</a>@endif
            </nav>
        @endif
    @else
        <div class="empty">Nenhum imóvel anunciado está disponível neste momento.</div>
    @endif
</main>
<footer class="foot"><div class="wrap"><span>{{ $brandName }}</span><span>Catálogo de imóveis · SAC - Sistema Auxiliar do Corretor</span></div></footer>
</body>
</html>
