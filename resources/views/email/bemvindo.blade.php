<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Bem-vindo MotoGP</title>
    <style>
        /* Reset básico e fontes */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #0f0f0f; /* Preto quase puro */
            background-image: radial-gradient(circle at center, #1a1a1a 0%, #000000 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #ffffff;
        }

        /* Card Principal */
        .welcome-card {
            background: #161616;
            padding: 3rem;
            border-radius: 15px;
            border-top: 5px solid #e60000; /* Detalhe em Vermelho */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
            text-align: center;
            max-width: 400px;
            width: 90%;
            transition: transform 0.3s ease;
        }

        .welcome-card:hover {
            transform: translateY(-5px);
        }

        h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: #ffffff;
        }

        /* Destaque para o nome do usuário */
        .user-name {
            color: #ff3333;
            display: block;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        p {
            color: #b3b3b3;
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }

        /* Botão de exemplo (opcional) */
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background-color: #e60000;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: background 0.3s ease;
        }

        .btn:hover {
            background-color: #b30000;
        }
    </style>
</head>
<body>
    @php
        $nomeUsuario = $usuario->nome ?? 'Usuário';
    @endphp

    <div class="welcome-card">
        <h2>Bem-vindo, <span class="user-name">{{ $nomeUsuario }}</span>!</h2>
        <p>Obrigado por se cadastrar em nossa plataforma.</p>
        <a href="{{ route('dashboard') }}" class="btn">Acessar Painel</a>
    </div>

</body>
</html>
