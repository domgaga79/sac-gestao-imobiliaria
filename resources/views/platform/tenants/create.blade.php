@extends('layout')

@section('title', 'Nova empresa')

@section('main')
<div class="page-head">
    <div>
        <span class="eyebrow">Administração da plataforma</span>
        <h1>Nova empresa</h1>
        <p>A empresa receberá um espaço isolado e uma conta administradora.</p>
    </div>
    <a class="secondary" href="{{ route('platform.tenants.index') }}">Voltar às empresas</a>
</div>

<form class="panel" method="post" action="{{ route('platform.tenants.store') }}">
    @csrf
    <h2>Dados da empresa</h2>
    <div class="form-grid">
        <label class="wide" for="name">Nome da empresa
            <input id="name" name="name" value="{{ old('name') }}" maxlength="180" required autocomplete="organization">
        </label>
        <label for="admin_name">Nome da administradora
            <input id="admin_name" name="admin_name" value="{{ old('admin_name') }}" maxlength="255" required autocomplete="name">
        </label>
        <label for="admin_email">E-mail da administradora
            <input id="admin_email" name="admin_email" type="email" value="{{ old('admin_email') }}" maxlength="180" required autocomplete="email">
        </label>
    </div>
    <p class="field-hint">Se o e-mail já tiver uma conta no SAC, ela será vinculada à nova empresa. Caso contrário, uma conta será criada e receberá um link para definir a senha.</p>
    <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:16px">
        <button class="primary" type="submit">Criar empresa</button>
        <a class="secondary" href="{{ route('platform.tenants.index') }}">Cancelar</a>
    </div>
</form>
@endsection
