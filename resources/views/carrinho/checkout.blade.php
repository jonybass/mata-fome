@extends('layouts.app')

@section('conteudo')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-3xl font-bold text-center mb-6 text-orange-600">Finalizar Pedido</h1>

    @if(empty($carrinho) || count($carrinho) === 0)
        <p class="text-center text-gray-600">Seu carrinho está vazio.</p>
        <div class="text-center mt-4">
            <a href="{{ route('home') }}" class="inline-block bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded transition">⬅️ Voltar à Loja</a>
        </div>
    @else
        <div class="overflow-x-auto shadow-lg rounded-lg mb-6">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-orange-500 text-white">
                    <tr>
                        <th class="px-4 py-2 text-left">Imagem</th>
                        <th class="px-4 py-2 text-left">Nome</th>
                        <th class="px-4 py-2 text-center">Qtd</th>
                        <th class="px-4 py-2 text-right">Preço Unit.</th>
                        <th class="px-4 py-2 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @php $totalCarrinho = 0; @endphp
                    @foreach($carrinho as $item)
                        @php $totalItem = $item['preco'] * $item['quantidade']; $totalCarrinho += $totalItem; @endphp
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-2">
                                <img src="{{ $item['imagem'] ? asset('storage/'.$item['imagem']) : asset('imagens/sem-foto.png') }}" 
                                     alt="Produto" class="w-20 h-20 object-cover rounded-lg mx-auto">
                            </td>
                            <td class="px-4 py-2">{{ $item['nome'] }}</td>
                            <td class="px-4 py-2 text-center">{{ $item['quantidade'] }}</td>
                            <td class="px-4 py-2 text-right">R$ {{ number_format($item['preco'],2,',','.') }}</td>
                            <td class="px-4 py-2 text-right">R$ {{ number_format($totalItem,2,',','.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-100 font-bold">
                    <tr>
                        <td colspan="4" class="px-4 py-2 text-right">Total do Carrinho:</td>
                        <td class="px-4 py-2 text-right">R$ {{ number_format($totalCarrinho,2,',','.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <h2 class="text-2xl font-semibold text-orange-600 mb-4">Pagamento via PIX</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($totais as $vendedor_id => $total)
                <div class="bg-white rounded-lg shadow p-4 hover:shadow-lg transition">
                    <h3 class="font-bold text-lg mb-2">Vendedor #{{ $vendedor_id }}</h3>
                    <p class="mb-3"><strong>Total a pagar:</strong> R$ {{ number_format($total, 2, ',', '.') }}</p>
                    
                    @if(isset($pixs[$vendedor_id]) && $pixs[$vendedor_id])
                        <div class="text-center my-2">
                            {!! $pixs[$vendedor_id] !!}
                        </div>
                        <p class="text-gray-500 text-sm text-center">Escaneie o QR Code com o app do seu banco.</p>
                    @else
                        <p class="text-red-500 font-semibold">⚠️ PIX não configurado para este vendedor.</p>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="flex flex-col md:flex-row justify-between mt-6 gap-4">
            <a href="{{ route('carrinho.ver') }}" class="btn bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded transition text-center">⬅️ Voltar ao Carrinho</a>
            <a href="{{ route('carrinho.confirmarPagamento') }}" class="btn bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded transition text-center">✅ Confirmar Pagamento</a>
        </div>
    @endif
</div>
@endsection
