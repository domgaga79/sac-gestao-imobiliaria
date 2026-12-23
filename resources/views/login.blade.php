@extends('layout')
@section('title', 'Entrar')
@section('guest')

<style id="sac-login-v6c2">
.login-panel .sac-login-card {
    box-sizing: border-box;
    width: min(100%, 410px);
    padding: 28px;
    border: 1px solid var(--border, #dce3ea);
    border-radius: 12px;
    background: var(--white, #fff);
    box-shadow: 0 12px 36px rgb(16 38 58 / 8%);
}

.login-panel .sac-login-card form {
    width: 100%;
    padding: 0;
    margin: 0;
    border: 0;
    border-radius: 0;
    box-shadow: none;
    background: transparent;
}

.sac-login-demo {
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px solid #dce3ea;
}

.sac-login-demo .sac-demo-button {
    width: 100%;
    min-height: 42px;
    padding: 10px 12px;
    border: 1px solid #17324d;
    border-radius: 7px;
    background: #fff;
    color: #17324d;
    font: inherit;
    font-weight: 600;
    cursor: pointer;
}

.sac-login-demo .sac-demo-button:hover {
    background: #eff5fa;
}

.sac-login-demo p {
    margin: 9px 0 0;
    font-size: 12px;
    line-height: 1.4;
    text-align: center;
    color: #526171;
}

@media (max-width: 700px) {
    .login:has(.sac-login-card) {
        min-height: 100svh;
        grid-template-columns: 1fr;
        grid-template-rows: auto 1fr;
    }

    .login:has(.sac-login-card) .login-art {
        min-height: 0;
        gap: 5px;
        padding: 12px;
    }

    .login:has(.sac-login-card)
    .login-art .login-brand .sac-brand-image {
        width: 82px;
        height: 82px;
    }

    .login:has(.sac-login-card) .login-art p {
        margin: 4px auto;
        padding: 0;
        font-size: 18px;
        line-height: 1.2;
    }

    .login:has(.sac-login-card) .login-panel {
        padding: 12px 14px;
    }

    .login-panel .sac-login-card {
        padding: 18px;
    }

    .sac-login-demo {
        margin-top: 12px;
        padding-top: 12px;
    }
}

@media (max-width: 700px) and (max-height: 700px) {
    .login:has(.sac-login-card)
    .login-art .login-brand .sac-brand-image {
        width: 64px;
        height: 64px;
    }

    .login-panel .sac-login-card {
        padding: 14px 16px;
    }

    .sac-login-demo {
        margin-top: 9px;
        padding-top: 9px;
    }
}
</style>

<section class="login-art">
    <div class="brand login-brand"><span class="brand-lockup sac-brand-lockup"><img class="sac-brand-image" src="{{ asset('sac-brand.png') }}" alt="Marca SAC"></span></div>
    <p>Gestão imobiliária para corretores</p>
    <span>Bacuri Digital</span>
</section>
<section class="login-panel">
<div class="sac-login-card">
    <form method="post" action="{{ route('login') }}">
        @csrf
        <h1>Acesse seu painel</h1>
        @if(session('status'))<div class="notice" role="status">{{ session('status') }}</div>@endif
        @if($errors->any())<div class="notice error" role="alert">{{ $errors->first() }}</div>@endif
        <label>E-mail<input type="email" name="email" autocomplete="username" value="{{ old('email') }}" required autofocus></label>
        <label>Senha<div class="password-entry"><input id="login-password" type="password" name="password" autocomplete="current-password" required><button class="secondary password-toggle" type="button" data-password-target="login-password" aria-pressed="false">Mostrar</button></div></label>
        <button class="primary">Entrar</button>
        <p class="password-help"><a href="{{ route('password.request') }}">Esqueceu a senha?</a></p>
    </form>


<div class="sac-login-demo">
    <form method="POST"
          action="{{ route('demo.login') }}">
        @csrf
        <button type="submit" class="sac-demo-button">
            Experimentar demonstração
        </button>
    </form>
    <p>Explore o sistema sem cadastro.<br>
       Dados fictícios · Somente consulta.</p>
</div>
</div>
</section>
<script>
document.querySelectorAll('[data-password-target]').forEach((button) => button.addEventListener('click', () => {
    const input = document.getElementById(button.dataset.passwordTarget);
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    button.textContent = show ? 'Ocultar' : 'Mostrar';
    button.setAttribute('aria-pressed', String(show));
}));
</script>
@endsection
