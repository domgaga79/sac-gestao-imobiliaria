<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Ambiente demonstrativo - SAC</title>
<style>
body{margin:0;background:#f1f5f9;color:#172033;
font:16px system-ui,sans-serif;min-height:100vh;
display:grid;place-items:center}
main{background:white;padding:32px;border-radius:18px;
width:min(400px,calc(100% - 96px));text-align:center;
box-shadow:0 12px 40px #0001}
img{max-width:180px;max-height:90px}
h1{font-size:23px}
p{line-height:1.6;color:#475569}
a,button{display:block;padding:12px;margin-top:12px;
border-radius:9px;text-decoration:none}
a{background:#1e40af;color:white}
button{width:100%;border:1px solid #cbd5e1;
background:white;color:#172033;cursor:pointer}
</style>
</head>
<body>
<main>
<img src="{{ asset('sac-brand.png') }}" alt="SAC">
<h1>Ambiente demonstrativo</h1>
<p>{{ $message }}</p>
<p>Explore os recursos do SAC sem alterar os registros.</p>
<a href="{{ route('dashboard') }}">Continuar explorando</a>
<form method="post" action="{{ route('logout') }}">
@csrf
<button type="submit">Sair da demonstração</button>
</form>
</main>
</body>
</html>
