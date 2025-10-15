@extends('layouts.app')


@section('conteudo')
<h1>Alimentos Disponíveis</h1>


<form method="GET">
<label>Filtrar por tipo:</label>
<select name="tipo" onchange="this.form.submit()">
<option value="">Todos</option>
<option value="salgado" {{ request('tipo')=='salgado'?'selected':'' }}>Salgado</option>
<option value="doce" {{ request('tipo')=='doce'?'selected':'' }}>Doce</option>
<option value="bebida" {{ request('tipo')=='bebida'?'selected':'' }}>Bebida</option>
</select>
</form>


<div class="row">
@foreach($alimentos as $alimento)
<div class="col-md-4 mb-3">
<div class="card">
<img src="{{ Storage::url($alimento->foto) }}" class="card-img-top" style="height:200px; object-fit:cover">
<div class="card-body">
<h5 class="card-title">{{ $alimento->nome }}</h5>
<p>Tipo: {{ $alimento->tipo }}</p>
<p>Preço: R$ {{ $alimento->preco_minimo }} - {{ $alimento->preco_maximo }}</p>
<p>Quantidade disponível: {{ $alimento->quantidade }}</p>
<form method="POST" action="{{ route('carrinho.adicionar', $alimento->id) }}">
@csrf
<input type="number" name="quantidade" value="1" min="1" max="{{ $alimento->quantidade }}">
<input type="number" name="preco" value="{{ $alimento->preco_minimo }}" step="0.01" min="{{ $alimento->preco_minimo }}" max="{{ $alimento->preco_maximo }}">
<button class="btn btn-primary btn-sm mt-2">Adicionar ao carrinho</button>
</form>
</div>
</div>
</div>
@endforeach
</div>


<a href="{{ route('carrinho.ver') }}" class="btn btn-success mt-3">Ver Carrinho</a>
@endsection