<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MATA FOME</title>
<link href="{{ asset('css/app.css') }}" rel="stylesheet">

</head>
<body>


<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
<div class="container">
<a class="navbar-brand" href="{{ route('home') }}">MATA FOME</a>
<div class="collapse navbar-collapse">
<ul class="navbar-nav ms-auto">
@if(session('vendedor_id'))
<li class="nav-item"><a class="nav-link" href="{{ route('painel.vendedor') }}">Painel</a></li>
<li class="nav-item">
<form action="{{ route('vendedor.logout') }}" method="POST">
@csrf
<button class="btn btn-link nav-link">Sair</button>
</form>
</li>
@else
<li class="nav-item"><a class="nav-link" href="{{ route('vendedor.login') }}">Login Vendedor</a></li>
@endif
</ul>
</div>
</div>
</nav>


<div class="container">
@if(session('sucesso'))
<div class="alert alert-success">{{ session('sucesso') }}</div>
@endif


@yield('conteudo')
</div>


</body>
</html>