<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
    <script src="/autenticacao_dupla.js"></script>
    <title>Digitar Código</title>
    <style>
        :root {
            --motogp-red: #E3000B;
            --motogp-dark: #111111;
            --motogp-gray: #2C2C2C;
            --motogp-light: #F5F5F5;
            --motogp-accent: #FFD700;
        }
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: radial-gradient(circle at top, rgba(227, 0, 11, 0.18), transparent 22%),
                        linear-gradient(180deg, #0c0c0c 0%, #181818 100%);
            color: var(--motogp-light);
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        .page-shell {
            width: min(100%, 470px);
            padding: 36px;
            border-radius: 28px;
            background: linear-gradient(180deg, rgba(20,20,20,0.98) 0%, rgba(16,16,16,0.96) 100%);
            box-shadow: 0 30px 80px rgba(0,0,0,0.45);
            border: 1px solid rgba(227, 0, 11, 0.32);
            position: relative;
            overflow: hidden;
        }
        .page-shell::before {
            content: '';
            position: absolute;
            top: -35px;
            right: -70px;
            width: 220px;
            height: 220px;
            background: rgba(227, 0, 11, 0.12);
            border-radius: 50%;
            filter: blur(28px);
        }
        .page-shell::after {
            content: '';
            position: absolute;
            bottom: -40px;
            left: -50px;
            width: 180px;
            height: 180px;
            background: rgba(255, 223, 0, 0.08);
            border-radius: 50%;
            filter: blur(22px);
        }
        .logo-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 24px;
            position: relative;
            z-index: 1;
        }
        .logo-mark {
            font-size: 1rem;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            font-weight: 800;
            color: var(--motogp-light);
        }
        .logo-mark span {
            color: var(--motogp-red);
        }
        .racing-tag {
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(227,0,11,0.16);
            color: var(--motogp-light);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.08em;
            font-weight: 700;
        }
        .brand {
            text-align: left;
            margin-bottom: 22px;
            position: relative;
            z-index: 1;
        }
        .brand h1 {
            font-size: 2.1rem;
            margin: 0;
            letter-spacing: -0.04em;
            color: var(--motogp-light);
        }
        .brand p {
            margin: 12px 0 0;
            max-width: 360px;
            color: #d1d5db;
            line-height: 1.65;
            font-size: 0.96rem;
        }
        .form-group {
            display: grid;
            gap: 18px;
            margin-top: 20px;
            position: relative;
            z-index: 1;
        }
        .field-wrap {
            display: grid;
            gap: 10px;
        }
        label {
            font-size: 0.92rem;
            color: #cbd5e1;
            font-weight: 600;
        }
        input[type="text"] {
            width: 100%;
            padding: 16px 18px;
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 16px;
            background: rgba(255,255,255,0.05);
            color: #f8fafc;
            font-size: 1rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        }
        input[type="text"]::placeholder {
            color: rgba(255,255,255,0.55);
        }
        input[type="text"]:focus {
            outline: none;
            border-color: rgba(227,0,11,0.9);
            box-shadow: 0 0 0 4px rgba(227,0,11,0.12);
            background: rgba(255,255,255,0.1);
            transform: translateY(-1px);
        }
        .button-row {
            margin-top: 28px;
            display: flex;
            justify-content: center;
            position: relative;
            z-index: 1;
        }
        button {
            cursor: pointer;
            border: none;
            border-radius: 18px;
            padding: 16px 28px;
            width: 100%;
            max-width: 280px;
            color: var(--motogp-light);
            font-size: 1rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--motogp-red) 0%, #be0a0f 100%);
            transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
            box-shadow: 0 16px 35px rgba(227, 0, 11, 0.24);
        }
        button:hover {
            transform: translateY(-2px);
            filter: brightness(1.05);
        }
        .note {
            margin-top: 22px;
            text-align: center;
            color: #cbd5e1;
            font-size: 0.95rem;
            line-height: 1.7;
            position: relative;
            z-index: 1;
        }
        .highlight {
            display: block;
            margin: 20px auto 0;
            padding: 14px 16px;
            border-radius: 16px;
            background: rgba(255, 215, 0, 0.12);
            color: var(--motogp-accent);
            font-size: 0.95rem;
            font-weight: 700;
            text-align: center;
            max-width: 360px;
            position: relative;
            z-index: 1;
        }
        .stripe-bar {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 12px;
            background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.15) 25%, rgba(255,255,255,0.15) 50%, transparent 75%);
            opacity: 0.25;
        }
    </style>
</head>
<body>
    <section class="page-shell">
        <div class="stripe-bar"></div>
        <div class="logo-bar">
            <div class="logo-mark"><span>MOTO</span>GP</div>
            <div class="racing-tag">Autenticação</div>
        </div>

        <div class="brand">
            <h1>Verificação de código</h1>
            <p>Digite o código de segurança enviado para seu email para entrar no sistema MotoGP Racing.</p>
        </div>

        <div class="form-group">
            <div class="field-wrap">
                <label for="codigo">Código de autenticação</label>
                <input type="text" id="codigo" name="codigo" placeholder="000000">
            </div>
            <div class="field-wrap">
                <label for="email">Seu email</label>
                <input type="text" id="email" name="email" placeholder="seunome@provedor.com">
            </div>
        </div>

        <div class="button-row">
            <button id="enviar_codigo">Confirmar código</button>
        </div>

        <p class="note">Caso não tenha recebido o código, verifique sua caixa de spam e aguarde alguns instantes. Se quiser, retorne à etapa anterior para solicitar um novo código.</p>
        <div class="highlight">MotoGP Racing: auto autenticidade e velocidade em cada acesso.</div>
    </section>
</body>
</html>
