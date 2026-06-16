<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Números da Rifa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg: #070814;
            --panel: rgba(15, 18, 36, 0.96);
            --panel-soft: rgba(24, 30, 60, 0.96);
            --line: rgba(255, 255, 255, 0.08);
            --text: #f5f7ff;
            --muted: #8da1c7;
            --green: #3ce48d;
            --cyan: #7ce7ff;
            --gold: #ffc85a;
            --pink: #ff73c3;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background: radial-gradient(circle at top left, rgba(124, 231, 255, .12), transparent 30%),
                        radial-gradient(circle at bottom right, rgba(255, 120, 186, .12), transparent 25%),
                        linear-gradient(180deg, #05060f 0%, #090c18 100%);
            color: var(--text);
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .app {
            width: min(1040px, 100%);
            min-height: 100vh;
            margin: 0 auto;
            padding: 18px;
            background: linear-gradient(180deg, rgba(7, 8, 20, 0.95), rgba(10, 12, 26, 0.99));
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 30px;
            box-shadow: 0 40px 120px rgba(0, 0, 0, 0.28);
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 18px 24px;
            border-radius: 24px;
            background: rgba(16, 23, 48, 0.88);
            border: 1px solid rgba(255, 255, 255, 0.06);
            margin-bottom: 18px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-weight: 900;
            letter-spacing: -0.03em;
            font-size: 1.1rem;
        }

        .brand-icon {
            display: grid;
            width: 44px;
            height: 44px;
            place-items: center;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--green), var(--cyan));
            color: #050609;
            box-shadow: 0 18px 40px rgba(60, 228, 141, 0.22);
        }

        .link-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 44px;
            padding: 0 18px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: #f5f7ff;
            font-weight: 700;
            transition: transform .2s ease, background .2s ease, border-color .2s ease;
        }

        .link-button:hover {
            transform: translateY(-1px);
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.18);
        }

        .primary {
            background: linear-gradient(135deg, var(--green), var(--cyan));
            color: #050609;
            border-color: transparent;
            box-shadow: 0 16px 30px rgba(60, 228, 141, 0.22);
        }

        .hero {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 22px;
            align-items: stretch;
            margin-bottom: 24px;
        }

        .hero-copy {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 16px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(124, 231, 255, 0.11);
            color: var(--cyan);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.16em;
            font-size: 0.8rem;
        }

        .hero-copy h1 {
            margin: 0;
            font-size: clamp(2.8rem, 4vw, 4.6rem);
            line-height: 0.95;
            letter-spacing: -0.05em;
        }

        .hero-copy p.lead {
            margin: 0;
            max-width: 560px;
            color: var(--muted);
            line-height: 1.75;
            font-size: 1rem;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .hero-card {
            position: relative;
            min-height: 420px;
            padding: 30px;
            border-radius: 32px;
            overflow: hidden;
            background: rgba(8, 11, 27, 0.96);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: inset 0 0 0 1px rgba(255,255,255,0.03);
        }

        .hero-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at top right, rgba(255, 200, 80, 0.15), transparent 24%),
                        radial-gradient(circle at bottom left, rgba(124, 231, 255, 0.12), transparent 22%);
            pointer-events: none;
        }

        .hero-card .hero-badge {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            z-index: 1;
        }

        .hero-card .draw-visual {
            position: relative;
            display: grid;
            place-items: center;
            margin: 34px 0 22px;
            min-height: 210px;
        }

        .draw-ring {
            position: absolute;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: radial-gradient(circle at center, rgba(124, 231, 255, 0.15), transparent 55%);
            filter: blur(12px);
        }

        .draw-number {
            position: relative;
            z-index: 1;
            min-width: 230px;
            padding: 24px 28px;
            border-radius: 24px;
            background: linear-gradient(180deg, rgba(255,255,255,0.08), rgba(255,255,255,0.03));
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 24px 70px rgba(0, 0, 0, 0.2);
            color: #fff;
            font-size: 3.2rem;
            font-weight: 900;
            letter-spacing: 0.2em;
            text-align: center;
        }

        .draw-number.animate {
            letter-spacing: 0.28em;
        }

        .draw-status {
            margin: 0;
            color: var(--muted);
            font-size: 1rem;
            text-align: center;
            z-index: 1;
        }

        .draw-meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-top: 22px;
        }

        .draw-meta span {
            color: var(--muted);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.12em;
        }

        .draw-meta strong {
            display: block;
            margin-top: 7px;
            color: #fff;
            font-size: 1.15rem;
            font-weight: 900;
        }

        .celebration {
            position: absolute;
            inset: 0;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .celebration.active {
            opacity: 1;
        }

        .confetti-piece {
            position: absolute;
            width: 10px;
            height: 22px;
            background: linear-gradient(180deg, rgba(255, 238, 143, 1), rgba(255, 98, 139, 1));
            border-radius: 4px;
            opacity: 0.85;
            animation: confetti 1.8s ease infinite;
        }

        .confetti-piece:nth-child(1) { left: 18%; top: 20%; animation-delay: .1s; transform: rotate(8deg); }
        .confetti-piece:nth-child(2) { left: 72%; top: 22%; animation-delay: .2s; transform: rotate(-10deg); }
        .confetti-piece:nth-child(3) { left: 38%; top: 14%; animation-delay: .25s; transform: rotate(6deg); }
        .confetti-piece:nth-child(4) { left: 52%; top: 18%; animation-delay: .18s; transform: rotate(-12deg); }
        .confetti-piece:nth-child(5) { left: 62%; top: 40%; animation-delay: .05s; transform: rotate(4deg); }
        .confetti-piece:nth-child(6) { left: 25%; top: 38%; animation-delay: .15s; transform: rotate(-8deg); }

        @keyframes confetti {
            0% { transform: translateY(0) rotate(0deg); opacity: 0.85; }
            100% { transform: translateY(240px) rotate(360deg); opacity: 0; }
        }

        .panel {
            margin-top: 20px;
            padding: 24px;
            border-radius: 26px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(10, 14, 28, 0.92);
        }

        .ticket-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-top: 20px;
        }

        .ticket-section h2,
        .panel h2 {
            margin: 0 0 14px;
            font-size: 1.35rem;
            font-weight: 900;
        }

        .numbers-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(96px, 1fr));
            gap: 10px;
        }

        .number {
            position: relative;
            min-height: 62px;
            border-radius: 18px;
            border: 1px solid rgba(255, 255, 255, 0.06);
            background: rgba(255, 255, 255, 0.04);
            color: var(--muted);
            font-weight: 800;
            font-size: 1.05rem;
            display: grid;
            place-items: center;
            transition: transform .2s ease, border-color .2s ease, background .2s ease;
        }

        .number:hover {
            transform: translateY(-2px);
        }

        .number.winner {
            border-color: rgba(60, 228, 141, 0.95);
            background: linear-gradient(180deg, rgba(60, 228, 141, 0.18), rgba(7, 24, 19, 0.96));
            color: #eafbf2;
            box-shadow: 0 30px 60px rgba(60, 228, 141, 0.14);
            transform: translateY(-4px);
            transition: transform .22s ease, box-shadow .22s ease, background .22s ease;
        }

        .number.winner::after {
            content: '';
            position: absolute;
            inset: -8px;
            border-radius: 20px;
            background: radial-gradient(circle at center, rgba(60,228,141,0.06), transparent 30%);
            z-index: -1;
            filter: blur(8px);
        }

        .hero-badge.winner {
            background: linear-gradient(90deg, rgba(60,228,141,0.95), rgba(124,231,255,0.9));
            color: #050609;
            box-shadow: 0 12px 30px rgba(60,228,141,0.12);
        }

        @keyframes pulseGlow {
            0% { box-shadow: 0 8px 24px rgba(60,228,141,0.10); transform: scale(1); }
            50% { box-shadow: 0 28px 80px rgba(60,228,141,0.16); transform: scale(1.02); }
            100% { box-shadow: 0 8px 24px rgba(60,228,141,0.10); transform: scale(1); }
        }

        .draw-number.winner {
            background: linear-gradient(180deg, rgba(255,255,255,0.06), rgba(60,228,141,0.08));
            border: 1px solid rgba(60,228,141,0.18);
            color: #e9fff6;
            text-shadow: 0 6px 22px rgba(60,228,141,0.08);
            animation: pulseGlow 1.6s ease-in-out infinite;
        }

        .number + .number {
            margin-top: 0;
        }

        .status-card {
            padding: 20px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.06);
            display: grid;
            gap: 10px;
        }

        .status-card strong {
            font-size: 1.1rem;
            font-weight: 800;
            color: #fff;
        }

        .status-card span {
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.12em;
            font-size: 0.78rem;
        }

        .actions {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
            margin-top: 12px;
        }

        @media (max-width: 960px) {
            .hero {
                grid-template-columns: 1fr;
            }

            .ticket-section {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .app {
                padding: 14px;
                border-radius: 20px;
            }

            .topbar {
                flex-direction: column;
                align-items: stretch;
            }

            .hero-copy h1 {
                font-size: 2.6rem;
            }

            .hero-card {
                min-height: 360px;
                padding: 22px;
            }

            .draw-number {
                min-width: auto;
                padding: 20px 20px;
                font-size: 2.8rem;
            }
        }
    </style>
</head>
<body>
    <main class="app">
        <header class="topbar">
            <a class="brand" href="{{ route('rifa') }}">
                <span class="brand-icon"><i class="fas fa-ticket-alt"></i></span>
                <span>Rifa Premiada</span>
            </a>
            <div class="actions">
                <a class="link-button" href="{{ route('home') }}"><i class="fas fa-home"></i> Home</a>
                <a class="link-button" href="{{ route('rifa') }}"><i class="fas fa-shopping-cart"></i> Nova compra</a>
            </div>
        </header>

        <section class="hero">
            <div class="hero-copy">
                <span class="eyebrow"><i class="fas fa-star"></i> Sorteio ao vivo</span>
                <h1>Seu sorteio ficou mais bonito</h1>
                <p class="lead">Acompanhe o resultado em tempo real, veja seu bilhete destacado e receba um retorno claro com o número sorteado.</p>
                <div class="hero-actions">
                    <a class="link-button primary" href="{{ route('rifa') }}"><i class="fas fa-plus"></i> Comprar mais números</a>
                    <a class="link-button" href="{{ route('home') }}"><i class="fas fa-arrow-left"></i> Voltar ao início</a>
                </div>
            </div>

            <section class="hero-card">
                <div class="hero-badge {{ $ganhou ? 'winner' : '' }}">
                    <i class="fas fa-award"></i>
                    {{ $ganhou ? 'GANHADOR' : 'RESULTADO' }}
                </div>

                <div class="draw-visual">
                    <div class="draw-ring"></div>
                    <div class="draw-number animate {{ $ganhou ? 'winner' : '' }}" id="drawTarget">00000</div>
                    <div class="celebration{{ $ganhou ? ' active' : '' }}">
                        <span class="confetti-piece"></span>
                        <span class="confetti-piece"></span>
                        <span class="confetti-piece"></span>
                        <span class="confetti-piece"></span>
                        <span class="confetti-piece"></span>
                        <span class="confetti-piece"></span>
                    </div>
                </div>

                <p class="draw-status">{{ $ganhou ? 'Parabéns! Seu número saiu.' : 'O sorteio já foi realizado. Fique de olho no próximo.' }}</p>

                <div class="draw-meta">
                    <div>
                        <span>Número sorteado</span>
                        <strong>{{ $numeroSorteado }}</strong>
                    </div>
                    <div>
                        <span>Seus bilhetes</span>
                        <strong>{{ $compra['quantidade'] }} número{{ $compra['quantidade'] > 1 ? 's' : '' }}</strong>
                    </div>
                </div>
            </section>
        </section>

        <section class="panel">
            <div class="status-card">
                <span>Seu status</span>
                <strong>{{ $ganhou ? 'Vencedor da rodada' : 'Participante confirmado' }}</strong>
                <span>Nome</span>
                <strong>{{ $compra['nome'] }}</strong>
                <span>Pagamento</span>
                <strong>{{ $compra['pagamento'] ?? ($compra['payment']['tipo'] ?? ucfirst($compra['payment_method'] ?? '—')) }}</strong>
                <span>Total</span>
                <strong>R$ {{ number_format($compra['valor_total'], 2, ',', '.') }}</strong>
            </div>
        </section>

        <section class="panel ticket-section">
            <div>
                <h2>Seus números</h2>
                <div class="numbers-grid">
                    @foreach ($compra['numeros'] as $numero)
                        <span class="number {{ ($ganhou && ($numero === $numeroSorteado)) ? 'winner' : '' }}">{{ $numero }}</span>
                    @endforeach
                </div>
            </div>

            <div>
                <h2>Últimos compradores</h2>
                @if(!empty($compradores))
                    <div class="numbers-grid" style="grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap:12px;">
                        @foreach($compradores as $c)
                            <div class="status-card" style="padding:16px;">
                                <strong>{{ $c['nome'] }}</strong>
                                <div class="muted">{{ $c['quantidade'] }} número{{ $c['quantidade'] > 1 ? 's' : '' }}</div>
                                <div class="muted">{{ isset($c['created_at']) ? date('d/m/Y H:i', strtotime($c['created_at'])) : '' }}</div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="muted">Nenhum comprador recente encontrado.</p>
                @endif

                <div class="actions" style="margin-top:18px;">
                    <a class="link-button primary" href="{{ route('rifa') }}"><i class="fas fa-ticket-alt"></i> Comprar mais</a>
                    <a class="link-button" href="https://wa.me/5511999999999?text={{ urlencode('Olá, comprei ' . $compra['quantidade'] . ' números da rifa Titan 160. Meus números são: ' . implode(', ', $compra['numeros'])) }}" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> Compartilhar no WhatsApp</a>
                </div>

                @if(!empty($compra['payment']['card_last4']) || !empty($compra['id']))
                    <div class="actions" style="margin-top:10px;">
                        <a class="link-button" href="{{ route('receipt.view', ['id' => $compra['id']]) }}" target="_blank"><i class="fas fa-file-invoice"></i> Ver recibo</a>
                        <a class="link-button" href="{{ url('/receipt/' . $compra['id'] . '/download') }}"><i class="fas fa-download"></i> Baixar recibo</a>
                    </div>
                @endif
            </div>
        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const display = document.getElementById('drawTarget');
            const finalNumber = '{{ $numeroSorteado }}';
            const drawRing = document.querySelector('.draw-visual');
            const confetti = document.querySelector('.celebration');
            const isWinner = {{ $ganhou ? 'true' : 'false' }};

            let count = 0;
            const interval = setInterval(() => {
                const randomValue = String(Math.floor(Math.random() * 100000)).padStart(5, '0');
                display.textContent = randomValue;
                count += 1;
                if (count > 18) {
                    clearInterval(interval);
                    display.textContent = finalNumber;
                    display.classList.remove('animate');
                    if (isWinner && confetti) {
                        confetti.classList.add('active');
                    }
                }
            }, 70);

            if (isWinner && confetti) {
                setTimeout(() => {
                    confetti.classList.add('active');
                }, 1600);
            }
        });
    </script>
</body>
</html>
