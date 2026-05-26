<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar senha</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #111111;
            color: #f5f5f5;
            font-family: Arial, sans-serif;
        }
        .wrapper {
            width: 100%;
            padding: 30px 15px;
            background: #111111;
        }
        .card {
            max-width: 520px;
            margin: 0 auto;
            border-radius: 18px;
            overflow: hidden;
            background: #1a1a1a;
            border: 1px solid rgba(255, 107, 0, 0.28);
        }
        .header {
            padding: 22px 28px;
            border-bottom: 2px solid #ff6b00;
        }
        .header h1 {
            margin: 0;
            color: #ffffff;
            font-size: 22px;
        }
        .body {
            padding: 28px;
        }
        .code {
            display: inline-block;
            margin: 18px 0 22px;
            padding: 16px 20px;
            border-radius: 12px;
            background: rgba(255, 107, 0, 0.16);
            color: #ffffff;
            font-size: 28px;
            letter-spacing: 6px;
            font-weight: 700;
        }
        p {
            margin: 0;
            color: #d1d5db;
            line-height: 1.7;
        }
        .footer {
            padding: 18px 28px;
            background: #141414;
            color: #9ca3af;
            font-size: 14px;
            line-height: 1.6;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="card">
            <div class="header">
                <h1>Recuperacao de senha</h1>
            </div>
            <div class="body">
                <p>Use este codigo para confirmar sua identidade e criar uma nova senha:</p>
                <div class="code">{{ $codigo }}</div>
                <p>O codigo expira em 10 minutos. Nao compartilhe este codigo com ninguem.</p>
            </div>
            <div class="footer">
                Caso voce nao tenha solicitado a recuperacao de senha, ignore este e-mail.
            </div>
        </div>
    </div>
</body>
</html>
