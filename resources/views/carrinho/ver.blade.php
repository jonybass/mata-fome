@extends('layouts.app')

@section('conteudo')
<div class="container my-4">
    <h1 class="mb-4 text-center">🛒 Seu Carrinho</h1>

    @if(empty($carrinho))
        <div class="alert alert-info text-center">
            <p>O carrinho está vazio.</p>
            <a href="{{ route('home') }}" class="btn btn-primary mt-2">Voltar às Compras</a>
        </div>
    @else
        <table class="table table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Imagem</th>
                    <th>Nome</th>
                    <th>Quantidade</th>
                    <th>Preço Unitário</th>
                    <th>Total</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($carrinho as $id => $item)
                    <tr>
                        <td style="width:120px;">
                            @if(!empty($item['imagem']))
                                <img src="{{ asset('storage/'.$item['imagem']) }}" alt="Imagem do produto" style="width:100px; height:100px; object-fit:cover; border-radius:8px;">
                            @else
                                <img src="{{ asset('imagens/sem-foto.png') }}" alt="Sem imagem" style="width:100px; height:100px; object-fit:cover; border-radius:8px;">
                            @endif
                        </td>
                        <td>{{ $item['nome'] }}</td>
                        <td>{{ $item['quantidade'] }}</td>
                        <td>R$ {{ number_format($item['preco'], 2, ',', '.') }}</td>
                        <td>R$ {{ number_format($item['preco'] * $item['quantidade'], 2, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('carrinho.remover', $id) }}" class="btn btn-danger btn-sm">
                                🗑️ Remover
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center mt-4">
            <a href="{{ route('home') }}" class="btn btn-secondary">
                ⬅️ Continuar Comprando
            </a>
            <a href="{{ route('carrinho.checkout') }}" class="btn btn-success">
                💳 Finalizar Pedido
            </a>
        </div>
    @endif
</div>
@endsection
