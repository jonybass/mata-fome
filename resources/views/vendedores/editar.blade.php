@extends('layouts.app')
@section('conteudo')
<h2>Editar Dados do Vendedor</h2>

@if($errors->any())
    <div style="color:red">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form action="{{ route('vendedor.atualizar') }}" method="POST">
    @csrf
    <input type="text" name="nome" value="{{ $vendedor->nome }}" placeholder="Nome" required><br>
    <input type="email" name="email" value="{{ $vendedor->email }}" placeholder="Email" required><br>
    <input type="text" name="telefone" value="{{ $vendedor->telefone }}" placeholder="Telefone"><br>
    <input type="text" name="pix" value="{{ $vendedor->pix }}" placeholder="Chave PIX"><br>
    <input type="password" name="senha" placeholder="Nova senha (deixe vazio para não alterar)"><br>
    <button type="submit">Atualizar</button>
</form>

<a href="{{ route('painel.vendedor') }}">← Voltar para o painel</a>
@endsection
