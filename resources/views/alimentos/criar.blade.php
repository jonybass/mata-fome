@extends('layouts.app')


@section('conteudo')
<h1>Cadastrar Alimento</h1>
<form method="POST" action="{{ route('alimentos.armazenar') }}" enctype="multipart/form-data">
@csrf
<div class="mb-2">
<label>Nome</label>
<input type="text" name="nome" class="form-control" required>
</div>
<div class="mb-2">
<label>Tipo</label>
<select name="tipo" class="form-control" required>
<option value="salgado">Salgado</option>
<option value="doce">Doce</option>
<option value="bebida">Bebida</option>
</select>
</div>
<div class="mb-2">
<label>Descrição</label>
<textarea name="descricao" class="form-control"></textarea>
</div>
<div class="mb-2">
<label>Foto</label>
<input type="file" name="foto" class="form-control" required>
</div>
<div class="mb-2">
<label>Preço Mínimo</label>
<input type="number" step="0.01" name="preco_minimo" class="form-control" required>
</div>
<div class="mb-2">
<label>Preço Máximo</label>
<input type="number" step="0.01" name="preco_maximo" class="form-control" required>
</div>
<div class="mb-2">
<label>Quantidade</label>
<input type="number" name="quantidade" class="form-control" min="1" required>
</div>
<button class="btn btn-primary">Cadastrar</button>
</form>
@endsection