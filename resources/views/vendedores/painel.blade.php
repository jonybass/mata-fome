@extends('layouts.app')
@section('conteudo')

<h1>Painel do Vendedor</h1>

@if(session('sucesso'))
    <div style="color:green">{{ session('sucesso') }}</div>
@endif

<h2>Seus Dados</h2>
<p><strong>Nome:</strong> {{ $vendedor->nome }}</p>
<p><strong>Email:</strong> {{ $vendedor->email }}</p>
<p><strong>Telefone:</strong> {{ $vendedor->telefone ?? 'Não informado' }}</p>
<p><strong>Chave PIX:</strong> {{ $vendedor->pix ?? 'Não cadastrada' }}</p>
<a href="{{ route('vendedor.editar') }}" class="btn btn-primary">Editar Dados</a>

<hr>

<h2>Seus Alimentos</h2>
<a href="{{ route('alimentos.criar') }}" class="btn btn-success">Cadastrar Novo Alimento</a>
<table class="table" style="margin-top:10px;">
    <thead>
        <tr>
            <th>Nome</th>
            <th>Tipo</th>
            <th>Preço Mínimo</th>
            <th>Preço Máximo</th>
            <th>Quantidade</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        @foreach($vendedor->alimentos as $alimento)
            <tr>
                <td>{{ $alimento->nome }}</td>
                <td>{{ $alimento->tipo }}</td>
                <td>R$ {{ number_format($alimento->preco_minimo,2,',','.') }}</td>
                <td>R$ {{ number_format($alimento->preco_maximo,2,',','.') }}</td>
                <td>{{ $alimento->quantidade }}</td>
                <td>
                    <form action="{{ route('alimentos.excluir', $alimento->id) }}" method="POST" onsubmit="return confirm('Deseja realmente excluir?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Excluir</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<form action="{{ route('vendedor.logout') }}" method="POST" style="margin-top:20px;">
    @csrf
    <button type="submit" class="btn btn-warning">Sair</button>
</form>

@endsection
