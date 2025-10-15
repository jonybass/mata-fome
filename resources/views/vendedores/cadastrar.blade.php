<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cadastro Vendedor</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .form-container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        input {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        button {
            padding: 10px;
            width: 100%;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        button:hover {
            background: #0056b3;
        }

        .erro {
            color: red;
        }
    </style>
</head>

<body>
    <div class="form-container">
        <h2>Cadastro do Vendedor</h2>

        @if($errors->any())
        <div class="erro">
            @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
            @endforeach
        </div>
        @endif

        <form action="{{ route('vendedor.cadastrar') }}" method="POST">
            @csrf
            <input type="text" name="nome" placeholder="Nome" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="senha" placeholder="Senha" required>
            <input type="text" name="telefone" placeholder="Telefone">
            <input type="text" name="pix" placeholder="Chave PIX (opcional)" value="{{ old('pix') }}">
            <button type="submit">Cadastrar</button>

            <button type="submit">Cadastrar</button>
        </form>

        <p>Já tem login? <a href="{{ route('vendedor.login') }}">Entrar</a></p>
    </div>
</body>

</html>