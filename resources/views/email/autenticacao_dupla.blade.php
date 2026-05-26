<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Autenticacao Dupla</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #111111;
            color: #f5f5f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .email-wrapper {
            width: 100%;
            padding: 30px 15px;
            background: #111111;
        }
        .email-card {
            max-width: 520px;
            margin: 0 auto;
            border-radius: 22px;
            overflow: hidden;
            background: linear-gradient(180deg, #161616 0%, #1f1f1f 100%);
            border: 1px solid rgba(227, 0, 11, 0.22);
            box-shadow: 0 24px 70px rgba(0, 0, 0, 0.35);
        }
        .email-header {
            padding: 20px 28px;
            background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%);
            border-bottom: 2px solid #e3000b;
        }
        .email-header h1 {
            margin: 0;
            font-size: 1.35rem;
            letter-spacing: 0.12em;
            color: #f5f5f5;
        }
        .email-header p {
            margin: 8px 0 0;
            color: #cbd5e1;
            font-size: 0.95rem;
        }
        .email-body {
            padding: 28px 28px 32px;
        }
        .code-box {
            display: inline-block;
            margin: 18px 0 24px;
            padding: 18px 22px;
            border-radius: 18px;
            background: rgba(227, 0, 11, 0.14);
            color: #ffffff;
            font-size: 1.6rem;
            letter-spacing: 0.18em;
            font-weight: 700;
        }
        .email-body p {
            font-size: 1rem;
            line-height: 1.7;
            margin: 0;
            color: #d1d5db;
        }
        .email-footer {
            margin-top: 26px;
            padding: 18px 22px;
            background: #141414;
            border-top: 1px solid rgba(255,255,255,0.06);
            color: #9ca3af;
            font-size: 0.92rem;
            line-height: 1.6;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            color: #ffffff;
            background: #e3000b;
            font-size: 0.85rem;
            font-weight: 700;
            margin-top: 18px;
        }
        .badge::before {
            content: '🏁';
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="email-card">
            <div class="email-header">
                <h1>Autenticação MotoGP</h1>
                <p>Use o código abaixo para completar sua autenticação em duas etapas.</p>
            </div>
            <div class="email-body">
                <p>Seu código de autenticação é:</p>
                <div class="code-box">{{ $codigo }}</div>
                <p>Não compartilhe este código. Ele expira em poucos minutos.</p>
                <div class="badge">MotoGP Racing</div>
            </div>
            <div class="email-footer">
                Caso não tenha solicitado essa autenticação, ignore este e-mail ou entre em contato com o suporte.
            </div>
        </div>
    </div>
</body>
</html>