@extends('layout')

@section('title', 'Perfil da empresa')

@section('main')
<div class="page-head">
    <div>
        <span class="eyebrow">Configurações do tenant</span>
        <h1>Perfil da empresa</h1>
        <p>Atualize os dados de identificação e contato desta empresa.</p>
    </div>
</div>

<form class="panel" method="post" action="{{ route('tenant.profile.update') }}">
    @csrf
    @method('PUT')
    <h2>Identificação</h2>
    <div class="form-grid">
        <label class="wide" for="name">Nome da empresa
            <input id="name" name="name" value="{{ old('name', $tenant->name) }}" maxlength="180" required autocomplete="organization">
        </label>
        <label for="brand_name">Nome exibido na vitrine
            <input id="brand_name" name="brand_name" value="{{ old('brand_name', $settings['brand_name'] ?? '') }}" maxlength="180" placeholder="{{ $tenant->name }}">
        </label>
        <label for="logo_url">Endereço HTTPS do logotipo
            <input id="logo_url" name="logo_url" type="url" value="{{ old('logo_url', $settings['logo_url'] ?? '') }}" maxlength="500" placeholder="https://">
        </label>
        <label for="city">Cidade
            <input id="city" name="city" value="{{ old('city', $settings['city'] ?? '') }}" maxlength="100" autocomplete="address-level2">
        </label>
        <label for="timezone">Fuso horário
            <select id="timezone" name="timezone" required>
                @php($timezones = \DateTimeZone::listIdentifiers(\DateTimeZone::PER_COUNTRY, 'BR'))
                @if(!in_array($tenant->timezone, $timezones, true))
                    @php($timezones[] = $tenant->timezone)
                @endif
                @foreach($timezones as $value)
                    <option value="{{ $value }}" @selected(old('timezone', $tenant->timezone) === $value)>{{ str_replace(['America/', '_'], ['', ' '], $value) }}</option>
                @endforeach
            </select>
        </label>
    </div>

    <h2 style="margin-top:22px">Contato</h2>
    <div class="form-grid">
        <label for="contact_email">E-mail de contato
            <input id="contact_email" name="contact_email" type="email" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}" maxlength="180" autocomplete="email">
        </label>
        <label for="contact_phone">Telefone
            <input id="contact_phone" name="contact_phone" type="tel" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}" maxlength="15" autocomplete="tel" inputmode="tel" placeholder="(71) 99999-9999" data-phone-mask>
        </label>
        <label class="wide" for="website">Site
            <input id="website" name="website" type="url" value="{{ old('website', $settings['website'] ?? '') }}" maxlength="255" placeholder="https://">
        </label>
    </div>
    <p class="field-hint">O nome, logotipo e contatos aparecem na vitrine pública. O logotipo precisa estar em um endereço HTTPS acessível publicamente. Sem URL informada, a vitrine usa a marca padrão do SAC.</p>
    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:16px">
        <button class="primary" type="submit">Salvar perfil</button>
        <a class="secondary" href="{{ route('catalog.page', $tenant->slug) }}" target="_blank" rel="noopener noreferrer">Visualizar vitrine</a>
    </div>
</form>
@endsection
