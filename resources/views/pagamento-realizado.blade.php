@extends('layouts.app')
@section('conteudo')
<h1>Pagamento Realizado!</h1>
<p>Obrigado pela compra! O vendedor foi notificado e o estoque foi atualizado.</p>
<a href="{{ route('home') }}" class="btn btn-success">Voltar para a home</a>
@endsection
