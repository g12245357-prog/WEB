<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bilhete de Rifa - CHECKOUT</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-p5626Xx6t8a4jRkulyV1wjvYEY8WcBMbw9bcV+fl1/1m/5LQH4Zn8FqZC0eI3ZCPZyg9RNWumXNo1kd6ONvj5g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        :root {
            --bg: #020305;
            --panel: #12141b;
            --panel-soft: #1c2230;
            --border: rgba(255,255,255,0.08);
            --text: #e9edf2;
            --muted: #9aa3b4;
            --primary: #08b0ff;
            --success: #2dd4bf;
            --warning: #f59e0b;
            --danger: #fb7185;
            --radius: 22px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Inter', 'Poppins', Arial, sans-serif;
            background: linear-gradient(180deg, #04060c 0%, #090d16 100%);
            color: var(--text);
            padding: 24px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .page-shell {
            max-width: 1120px;
            margin: 0 auto;
            display: grid;
            gap: 24px;
        }

        .card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: 0 30px 60px rgba(0,0,0,0.45);
            backdrop-filter: blur(12px);
        }

        .raffle-card {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0;
        }

        .raffle-media {
            position: relative;
            min-height: 360px;
            overflow: hidden;
        }

        .raffle-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            filter: saturate(1.1) contrast(1.05);
        }

        .media-badges {
            position: absolute;
            top: 18px;
            left: 18px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.14);
        }

        .badge.popular {
            background: rgba(251,113,133,0.22);
            color: #fff;
            border-color: rgba(251,113,133,0.35);
        }

        .badge.neutral {
            background: rgba(8,176,255,0.18);
            color: #dbeafe;
            border-color: rgba(56,189,248,0.25);
        }

        .raffle-content {
            padding: 32px;
            display: grid;
            gap: 24px;
        }

        .hero-promo {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            border-radius: 999px;
            background: rgba(8,176,255,0.12);
            border: 1px solid rgba(8,176,255,0.3);
            width: fit-content;
            color: #dbeafe;
            font-size: 0.85rem;
            letter-spacing: 0.1em;
            font-weight: 700;
            text-transform: uppercase;
        }

        .raffle-title {
            display: grid;
            gap: 18px;
        }

        .raffle-title h1 {
            margin: 0;
            font-size: clamp(2rem, 3vw, 3rem);
            line-height: 1.02;
        }

        .raffle-title p {
            margin: 0;
            color: var(--muted);
            max-width: 720px;
            line-height: 1.8;
        }

        .price-chip {
            display: inline-flex;
            align-items: baseline;
            gap: 8px;
            padding: 14px 22px;
            border-radius: 999px;
            background: rgba(8,176,255,0.14);
            border: 1px solid rgba(8,176,255,0.28);
            color: #dbeafe;
            font-weight: 800;
        }

        .price-chip small {
            color: var(--muted);
            font-size: 0.72rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .raffle-stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .stat-card {
            padding: 24px;
            border-radius: 22px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.1);
            display: grid;
            gap: 10px;
        }

        .stat-card .label {
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.16em;
            font-size: 0.72rem;
        }

        .stat-card .value {
            font-size: 2.2rem;
            font-weight: 800;
            color: #fff;
            line-height: 1.05;
        }

        .progress-block {
            display: grid;
            gap: 12px;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: var(--muted);
            font-size: 0.92rem;
        }

        .progress-bar {
            height: 14px;
            border-radius: 999px;
            background: rgba(255,255,255,0.07);
            overflow: hidden;
        }

        .progress-bar .fill {
            height: 100%;
            width: 0;
            background: linear-gradient(90deg, var(--primary), var(--success));
            border-radius: inherit;
            transition: width 0.4s ease;
        }

        .raffle-meta-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .raffle-meta-grid div {
            padding: 20px 22px;
            border-radius: 18px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.1);
        }

        .raffle-meta-grid span {
            display: block;
            color: var(--muted);
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.16em;
            margin-bottom: 8px;
        }

        .raffle-meta-grid strong {
            color: #fff;
            font-size: 1.1rem;
        }

        .detail-row {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 24px;
        }

        .info-panel,
        .ticket-panel,
        .selection-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: var(--radius);
            padding: 28px;
        }

        .info-panel h2,
        .ticket-panel h2,
        .selection-card h2 {
            margin: 0 0 18px;
            font-size: 1.1rem;
        }

        .info-list {
            display: grid;
            gap: 16px;
        }

        .info-item {
            display: grid;
            gap: 6px;
        }

        .info-item span:first-child {
            color: var(--muted);
            font-size: 0.77rem;
            text-transform: uppercase;
            letter-spacing: 0.16em;
        }

        .info-item strong {
            color: #fff;
            font-size: 0.95rem;
        }

        .info-banner {
            margin-top: 16px;
            padding: 18px 20px;
            border-radius: 16px;
            background: rgba(245,158,11,0.12);
            border: 1px solid rgba(245,158,11,0.2);
            color: #f8e7c3;
            font-size: 0.9rem;
        }

        .status-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }

        .status-box {
            padding: 18px 16px;
            border-radius: 18px;
            text-align: center;
            font-weight: 700;
            color: white;
        }

        .status-box.total { background: rgba(31,41,55,0.95); }
        .status-box.free { background: rgba(75,85,99,0.95); }
        .status-box.reserved { background: rgba(245,158,11,0.95); }
        .status-box.paid { background: rgba(16,185,129,0.95); }

        .status-box small {
            display: block;
            font-size: 0.72rem;
            color: rgba(255,255,255,0.72);
            font-weight: 600;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.14em;
        }

        .status-box strong {
            font-size: 1.6rem;
            line-height: 1;
        }

        .choice-panel {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 18px;
        }

        .choice-btn,
        .qty-btn {
            border: 1px solid rgba(255,255,255,0.12);
            background: rgba(255,255,255,0.06);
            color: #fff;
            border-radius: 16px;
            padding: 16px 0;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s ease, background 0.2s ease;
        }

        .choice-btn:hover,
        .qty-btn:hover {
            background: rgba(255,255,255,0.14);
            transform: translateY(-1px);
        }

        .quantity-controller {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 20px;
        }

        .qty-display {
            min-width: 120px;
            padding: 16px 18px;
            border-radius: 16px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.14);
            text-align: center;
            font-size: 1.15rem;
            font-weight: 800;
        }

        .ticket-panel p,
        .price-chip p {
            color: var(--muted);
        }

        .pay-button {
            width: 100%;
            border: none;
            border-radius: 16px;
            padding: 18px 0;
            background: linear-gradient(135deg, #08b0ff, #22c55e);
            color: white;
            font-size: 1rem;
            font-weight: 800;
            cursor: pointer;
            transition: transform 0.2s ease, filter 0.2s ease;
        }

        .pay-button:hover {
            transform: translateY(-1px);
            filter: brightness(1.03);
        }

        .input-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 0.85rem;
            color: var(--muted);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.12em;
        }

        input {
            width: 100%;
            border-radius: 14px;
            border: 1px solid rgba(255,255,255,0.12);
            background: rgba(255,255,255,0.06);
            color: white;
            padding: 14px 16px;
            font-size: 0.95rem;
            outline: none;
        }

        input:focus {
            border-color: rgba(8,176,255,0.6);
            box-shadow: 0 0 0 4px rgba(8,176,255,0.08);
        }

        .summary-line {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            color: var(--muted);
            font-size: 0.94rem;
            margin-bottom: 12px;
        }

        .summary-line strong {
            color: white;
            font-weight: 800;
        }

        .button-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .btn-secondary {
            border: 1px solid rgba(255,255,255,0.14);
            background: rgba(255,255,255,0.04);
            color: white;
            padding: 16px 0;
            border-radius: 16px;
            font-weight: 700;
            cursor: pointer;
        }

        .ticket-number {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            border-radius: 999px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.12);
            font-family: 'Courier New', monospace;
            letter-spacing: 0.18em;
            color: white;
            font-weight: 700;
        }

        .footer-note {
            font-size: 0.92rem;
            color: var(--muted);
            text-align: center;
            line-height: 1.7;
        }

        .ticket-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .ticket-chips .badge {
            border-radius: 999px;
            padding: 10px 14px;
            font-size: 0.78rem;
            background: rgba(255,255,255,0.06);
            border-color: rgba(255,255,255,0.12);
            color: #fff;
        }

        @media (max-width: 980px) {
            .detail-row { grid-template-columns: 1fr; }
            .status-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .choice-panel { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .input-row { grid-template-columns: 1fr; }
            .button-row { grid-template-columns: 1fr; }
        }

        @media (max-width: 640px) {
            body { padding: 16px; }
            .raffle-media { min-height: 260px; }
            .choice-panel { grid-template-columns: 1fr; }
            .media-badges { top: 14px; left: 14px; }
        }
    </style>
</head>
<body>
    <div class="page-shell">
        <div class="raffle-card card">
            <div class="raffle-media">
                <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1400&q=80" alt="Rifa MotoGP">
                <div class="media-badges">
                    <span class="badge neutral"><i class="fas fa-shield-alt"></i> Oficial</span>
                    <span class="badge popular"><i class="fas fa-star"></i> Top Rifa</span>
                </div>
            </div>
            <div class="raffle-content">
                <div class="hero-promo"><i class="fas fa-trophy"></i> Sorteio premium - bilhetes limitados</div>
                <div class="raffle-title">
                    <h1>Rifa para reforma de casa</h1>
                    <p>Entre no sorteio que financia uma reforma e concorra a uma mesa de madeira maciça de sucupira preta. Checkout prático, rápido e com visual premium.</p>
                    <div class="price-chip">
                        <span>R$ {{ number_format(($compra['valor_total'] ?? 0) / max(1, ($compra['quantidade'] ?? 1)), 2, ',', '.') }}</span>
                        <small>por bilhete</small>
                    </div>
                </div>

                <div class="raffle-stats">
                    <div class="stat-card">
                        <span class="label">bilhetes já vendidos</span>
                        <div class="value">{{ $ticketCount }}</div>
                    </div>
                    <div class="stat-card">
                        <span class="label">status de vendas</span>
                        <div class="value">{{ $soldPercent }}%</div>
                    </div>
                </div>

                <div class="progress-block">
                    <div class="progress-label"><span>Meta quase atingida</span><span>{{ $ticketLeft }} restantes</span></div>
                    <div class="progress-bar"><div class="fill" style="width: {{ $soldPercent }}%;"></div></div>
                </div>

                <div class="raffle-meta-grid">
                    <div>
                        <span>Meta de arrecadação</span>
                        <strong>R$ {{ number_format($ticketGoal * (($compra['valor_total'] ?? 0) / max(1, ($compra['quantidade'] ?? 1))), 2, ',', '.') }}</strong>
                    </div>
                    <div>
                        <span>Sorteio em</span>
                        <strong>{{ $daysLeft ?? 52 }} dias</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="detail-row">
            <section class="info-panel">
                <h2>Detalhes da rifa</h2>
                <div class="info-list">
                    <div class="info-item"><span>Criador</span><strong>Valdo De Oliveira Santos Filho</strong></div>
                    <div class="info-item"><span>Categoria</span><strong>Geral</strong></div>
                    <div class="info-item"><span>Preço por bilhete</span><strong>R$ {{ number_format(($compra['valor_total'] ?? 0) / max(1, ($compra['quantidade'] ?? 1)), 2, ',', '.') }}</strong></div>
                    <div class="info-item"><span>Local</span><strong>Minas Gerais</strong></div>
                    <div class="info-item"><span>Total de bilhetes</span><strong>{{ $ticketGoal }} bilhetes</strong></div>
                </div>

                <div class="info-banner">Sorteio agendado para 07/08/2026. Garanta seu bilhete antes de esgotar.</div>

                <div class="info-list">
                    <div class="info-item"><span>Entrega da premiação</span><strong>Retirada no local</strong></div>
                    <div class="info-item"><span>Prêmio</span><strong>Mesa de sucupira preta 2,50 x 0,84</strong></div>
                    <div class="info-item"><span>Objetivo</span><strong>Arrecadar dinheiro para reforma da casa.</strong></div>
                </div>
            </section>

            <section class="ticket-panel">
                <h2>Comprar bilhetes</h2>
                <div class="status-grid">
                    <div class="status-box total"><small>Total</small><strong>{{ $ticketGoal }}</strong></div>
                    <div class="status-box free"><small>Livres</small><strong>{{ $ticketLeft }}</strong></div>
                    <div class="status-box reserved"><small>Reservados</small><strong>{{ $reservedTickets }}</strong></div>
                    <div class="status-box paid"><small>Pagos</small><strong>{{ $paidTickets }}</strong></div>
                </div>
                <a class="select-manual" href="#"><i class="fas fa-mouse-pointer"></i> Escolher manualmente</a>
                <p style="color: var(--muted); margin: 18px 0 0;">Você também pode escolher os números manualmente ou deixar o sistema selecionar automaticamente.</p>

                <div class="choice-panel">
                    <button type="button" class="choice-btn" onclick="updateQuantity(5)">+5</button>
                    <button type="button" class="choice-btn" onclick="updateQuantity(10)">+10</button>
                    <button type="button" class="choice-btn" onclick="updateQuantity(25)">+25</button>
                    <button type="button" class="choice-btn" onclick="updateQuantity(50)">+50</button>
                </div>

                <div class="quantity-controller">
                    <button type="button" class="qty-btn" onclick="changeQuantity(-1)">-</button>
                    <div class="qty-display" id="ticketAmount">{{ $compra['quantidade'] ?? 1 }}</div>
                    <button type="button" class="qty-btn" onclick="changeQuantity(1)">+</button>
                </div>

                <button type="button" class="pay-button" onclick="document.getElementById('card_number').focus()">Continuar</button>
            </section>
        </div>

        <section class="selection-card">
            <h2>Pagamento rápido</h2>
            <div class="summary-line"><span>Bilhetes selecionados</span><strong id="summaryTickets">{{ $compra['quantidade'] ?? 1 }}</strong></div>
            <div class="summary-line"><span>Chance de ganhar</span><strong>{{ $winChance }}%</strong></div>
            <div class="summary-line total"><span>Total</span><strong>R$ <span id="summaryTotal">{{ number_format($compra['valor_total'] ?? 0, 2, ',', '.') }}</span></strong></div>

            <form method="POST" action="{{ url('/checkout/simulado/complete') }}" id="card-form">
                @csrf
                <input type="hidden" name="quantidade" id="quantidade" value="{{ $compra['quantidade'] ?? 1 }}">
                <input type="hidden" name="valor_total" id="valor_total" value="{{ $compra['valor_total'] ?? 0 }}">

                <div>
                    <label for="card_number">Número do cartão</label>
                    <input type="text" name="card_number" id="card_number" inputmode="numeric" maxlength="19" placeholder="0000 0000 0000 0000" required>
                </div>

                <div class="input-row">
                    <div>
                        <label for="card_name">Nome no cartão</label>
                        <input type="text" name="card_name" id="card_name" placeholder="NOME COMPLETO" required>
                    </div>
                    <div>
                        <label for="card_expiry">Validade (MM/AA)</label>
                        <input type="text" name="card_expiry" id="card_expiry" maxlength="5" placeholder="MM/AA" required>
                    </div>
                </div>

                <div class="input-row">
                    <div>
                        <label for="card_cvv">CVV</label>
                        <input type="password" name="card_cvv" id="card_cvv" maxlength="4" placeholder="123" required>
                    </div>
                    <div>
                        <label>Últimos 4 dígitos</label>
                        <div class="ticket-number">•••• {{ $compra['payment']['card_last4'] ?? '0000' }}</div>
                    </div>
                </div>

                <div class="button-row">
                    <button class="pay-button" type="submit">Confirmar compra</button>
                    <a class="btn-secondary" href="{{ route('rifa') }}">Voltar à rifa</a>
                </div>
            </form>

            <div class="ticket-chips" style="justify-content:flex-start; margin-top: 18px;">
                <span class="badge neutral"><i class="fas fa-check"></i> Compra segura</span>
                <span class="badge neutral"><i class="fas fa-shield-alt"></i> Fluxo real</span>
                <span class="badge neutral"><i class="fas fa-flag-checkered"></i> Estilo MotoGP</span>
            </div>

            <p class="footer-note"><strong>Atenção:</strong> Esta é uma simulação de checkout para fins de demonstração. Os dados do cartão não são salvos no sistema.</p>
        </section>
    </div>

    <script>
        const ticketAmount = document.getElementById('ticketAmount');
        const summaryTickets = document.getElementById('summaryTickets');
        const summaryTotal = document.getElementById('summaryTotal');
        const quantidadeInput = document.getElementById('quantidade');
        const valorTotalInput = document.getElementById('valor_total');

        const baseUnitPrice = parseFloat({{ ($compra['valor_total'] ?? 0) / max(1, ($compra['quantidade'] ?? 1)) }});

        function updateTotal(amount) {
            const newTotal = (baseUnitPrice * amount).toFixed(2);
            ticketAmount.textContent = amount;
            summaryTickets.textContent = amount;
            summaryTotal.textContent = newTotal.replace('.', ',');
            quantidadeInput.value = amount;
            valorTotalInput.value = newTotal;
        }

        function changeQuantity(delta) {
            let current = parseInt(ticketAmount.textContent, 10);
            current = Math.max(1, current + delta);
            updateTotal(current);
        }

        function updateQuantity(amount) {
            updateTotal(amount);
        }

        function onlyDigits(value) {
            return value.replace(/\D/g, '');
        }

        const cardInput = document.getElementById('card_number');
        const expiryInput = document.getElementById('card_expiry');

        cardInput.addEventListener('input', function (e) {
            let raw = onlyDigits(e.target.value).slice(0, 16);
            let formatted = raw.replace(/(\d{4})(?=\d)/g, '$1 ');
            e.target.value = formatted;
        });

        expiryInput.addEventListener('input', function (e) {
            let raw = onlyDigits(e.target.value).slice(0, 4);
            if (raw.length > 2) {
                e.target.value = raw.slice(0, 2) + '/' + raw.slice(2);
            } else {
                e.target.value = raw;
            }
        });
    </script>
</body>
</html>
