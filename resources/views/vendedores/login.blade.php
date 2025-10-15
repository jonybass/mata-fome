<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login Vendedor</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f5f5f5; display:flex; justify-content:center; align-items:center; height:100vh; }
        .form-container { background:white; padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); width:300px; }
        input { width:100%; padding:8px; margin:5px 0; border-radius:4px; border:1px solid #ccc; }
        button { padding:10px; width:100%; background:#28a745; color:white; border:none; border-radius:4px; cursor:pointer; margin-top:5px; }
        button:hover { background:#218838; }
        .erro { color:red; margin-bottom:10px; }
        .link { display:block; text-align:center; margin-top:10px; color:#007bff; text-decoration:none; }
        .link:hover { text-decoration:underline; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Login do Vendedor</h2>

        @if($errors->any())
            <div class="erro">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if(session('sucesso'))
            <p style="color:green">{{ session('sucesso') }}</p>
        @endif

        <form action="{{ route('vendedor.login') }}" method="POST">
            @csrf
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="senha" placeholder="Senha" required>
            <button type="submit">Entrar</button>
        </form>

        <p>Não tem cadastro? <a href="{{ route('vendedor.cadastrar') }}">Cadastre-se</a></p>

        <!-- Botão voltar para tela inicial -->
        <a href="{{ route('home') }}" class="link">← Voltar para a tela inicial</a>
    </div>
</body>
</html>
