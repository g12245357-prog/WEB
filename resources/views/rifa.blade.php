<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rifa Titan 160</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #101010;
            --panel: #1b1b1b;
            --panel-soft: #242424;
            --line: #343434;
            --text: #f8f8f8;
            --muted: #b8b8b8;
            --green: #16b36e;
            --cyan: #58c7f3;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(180deg, #0f0f12 0%, #141417 100%);
            color: var(--text);
            font-family: 'Poppins', Arial, Helvetica, sans-serif;
            -webkit-font-smoothing:antialiased;
            -moz-osx-font-smoothing:grayscale;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .app {
            width: min(760px, 100%);
            min-height: 100vh;
            margin: 0 auto;
            background: #2b2b2b;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 18px;
            background: linear-gradient(90deg,#141414,#1b1b1b);
            border-radius: 10px;
            box-shadow: 0 6px 24px rgba(0,0,0,0.6);
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-weight: 800;
            font-size: 1.05rem;
            letter-spacing: 0.6px;
        }

        .brand-icon {
            display: grid;
            width: 34px;
            height: 34px;
            place-items: center;
            border-radius: 6px;
            background: var(--green);
        }

        .home-link {
            padding: 8px 16px;
            border-radius: 10px;
            background: linear-gradient(180deg,#202020,#171717);
            color: #fff;
            font-size: 0.9rem;
            font-weight: 700;
            border: 1px solid rgba(255,255,255,0.03);
        }

        .content {
            padding: 14px;
        }

        .hero {
            overflow: hidden;
            border-radius: 8px;
            background: var(--panel);
        }

        .hero-image {
            min-height: clamp(300px, 58vw, 480px);
            background:
                linear-gradient(180deg, rgba(0, 0, 0, 0.05) 40%, rgba(0, 0, 0, 0.82) 100%),
                url('{{ asset('images/home/moto-hero-1.jpg') }}') center / cover no-repeat;
        }

        .hero-body {
            padding: 18px;
        }

        .hero-body h1 {
            margin: 0;
            font-size: clamp(1.7rem, 7vw, 3rem);
            font-weight: 900;
            line-height: 1;
        }

        .hero-body p {
            margin: 10px 0 0;
            color: var(--muted);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-top: 14px;
        }

        .info-item,
        .buy-box {
            border: 1px solid var(--line);
            border-radius: 8px;
            background: var(--panel);
        }

        .info-item {
            padding: 14px 10px;
            text-align: center;
        }

        .info-item span {
            display: block;
            color: var(--muted);
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
        }

        .info-item strong {
            display: block;
            margin-top: 4px;
            font-size: 1rem;
        }

        .buy-box {
            margin-top: 14px;
            padding: 18px;
        }

        .buy-box h2 {
            margin: 0 0 16px;
            font-size: 1.05rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .quantity-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-bottom: 14px;
        }

        .quantity-btn {
            min-height: 56px;
            border: 0;
            border-radius: 10px;
            background: linear-gradient(180deg,#0f0f0f,#121212);
            color: #ddd;
            font-weight: 800;
            box-shadow: inset 0 -2px 0 rgba(0,0,0,0.6);
        }

        .quantity-btn.active {
            border-color: transparent;
            background: linear-gradient(180deg,#0ea76b,#0aa05f);
            color: #fff;
            transform: translateY(-2px);
        }

        .form-label {
            color: var(--muted);
            font-size: 0.85rem;
            font-weight: 800;
        }

        .form-control {
            min-height: 46px;
            border: 1px solid rgba(255,255,255,0.04);
            border-radius: 8px;
            background: linear-gradient(180deg,#0d0d0d,#111);
            color: #fff;
            padding: 10px 12px;
            font-weight: 600;
        }

        .form-control:focus {
            border-color: var(--green);
            background: #151515;
            color: #fff;
            box-shadow: 0 0 0 0.2rem rgba(22, 179, 110, 0.18);
        }

        .summary {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin: 16px 0;
            padding: 14px;
            border-radius: 8px;
            background: #121212;
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin: 20px 0 12px;
        }

        .stat-card {
            padding: 18px;
            border-radius: 16px;
            background: linear-gradient(180deg, rgba(20, 30, 50, 0.96), rgba(12, 15, 26, 0.96));
            border: 1px solid rgba(255, 255, 255, 0.06);
            box-shadow: 0 22px 48px rgba(0,0,0,0.14);
        }

        .stat-card strong {
            display: block;
            margin-top: 6px;
            font-size: 1.75rem;
            font-weight: 900;
            color: #fff;
        }

        .stat-card span {
            display: block;
            color: var(--muted);
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            font-weight: 800;
        }

        .stat-progress {
            margin-top: 16px;
            height: 10px;
            border-radius: 999px;
            background: rgba(255,255,255,0.06);
            overflow: hidden;
        }

        .stat-progress .fill {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, #16b36e, #58c7f3);
        }

        /* Raffle cards */
        .raffle-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-top: 14px;
        }

        .raffle-card {
            border-radius: 14px;
            overflow: hidden;
            background: linear-gradient(180deg, #0f1114 0%, #0b0d10 100%);
            border: 1px solid rgba(255,255,255,0.04);
            box-shadow: 0 20px 50px rgba(0,0,0,0.6);
            transition: transform .22s cubic-bezier(.2,.9,.3,1), box-shadow .22s ease, border-color .18s ease;
            will-change: transform;
        }

        .raffle-media {
            height: 160px;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .raffle-badges {
            position: absolute;
            top: 12px;
            left: 12px;
            display:flex;gap:8px;align-items:center;
        }

        .badge-pill { padding:6px 10px;border-radius:999px;background:rgba(0,0,0,0.4);color:#fff;font-weight:800;font-size:0.78rem }

        .raffle-body { padding:16px }
        .raffle-title { font-size:1.05rem;font-weight:900;margin:0 0 6px }
        .raffle-sub { color:var(--muted);font-size:0.9rem;margin-bottom:12px }

        .raffle-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 36px 80px rgba(6,10,16,0.6);
            border-color: rgba(88,199,243,0.12);
        }

        .raffle-card:focus-within { transform: translateY(-6px); }

        .raffle-card:hover .badge-pill {
            background: linear-gradient(90deg, rgba(22,179,110,0.95), rgba(88,199,243,0.95));
            color: #041012;
            box-shadow: 0 10px 30px rgba(11,176,107,0.12);
        }

        .price-box { display:flex;align-items:center;justify-content:space-between;gap:12px }
        .price { font-size:1.5rem;font-weight:900;color:#fff }
        .cta { background:linear-gradient(90deg,#16b36e,#58c7f3);color:#050609;padding:10px 14px;border-radius:10px;font-weight:900 }

        @media (max-width: 980px) { .raffle-grid { grid-template-columns: repeat(2,1fr) } }
        @media (max-width: 640px) { .raffle-grid { grid-template-columns: 1fr } }

        .summary span {
            color: var(--muted);
            font-weight: 800;
        }

        .summary strong {
            color: var(--cyan);
            font-size: 1.2rem;
        }

        .buy-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            min-height: 52px;
            border: 0;
            border-radius: 12px;
            background: linear-gradient(180deg,#12c07a,#0bb06b);
            color: #fff;
            font-weight: 800;
            letter-spacing: 0.6px;
            box-shadow: 0 10px 30px rgba(11,176,107,0.15);
        }

        .alert {
            border-radius: 8px;
        }

        @media (max-width: 560px) {
            .info-grid,
            .quantity-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <main class="app">
        <header class="topbar">
            <a class="brand" href="{{ route('rifa') }}">
                <span class="brand-icon"><i class="fas fa-ticket"></i></span>
                <span>Rifa Premiada</span>
            </a>
            <a class="home-link" href="{{ route('home') }}">Home</a>
        </header>

        <div class="content">
            @if(!empty($raffles) && is_array($raffles))
                <div class="raffle-grid">
                    @foreach($raffles as $r)
                        <article class="raffle-card">
                            <div class="raffle-media" style="background-image: url('{{ $r['image'] ?? 'https://via.placeholder.com/800x450' }}')">
                                <div class="raffle-badges">
                                    <div class="badge-pill">{{ $r['category'] ?? 'Geral' }}</div>
                                </div>
                            </div>
                            <div class="raffle-body">
                                <h3 class="raffle-title">{{ $r['title'] }}</h3>
                                <div class="raffle-sub">{{ $r['subtitle'] }}</div>

                                <div style="display:flex;align-items:center;justify-content:space-between;gap:12px">
                                    <div>
                                        <div style="font-weight:900">{{ number_format($r['sold'],0,',','.') }} núm.</div>
                                        <div style="color:var(--muted);font-size:0.9rem">{{ $r['soldPercent'] }}%</div>
                                        <div class="stat-progress" style="margin-top:8px"><div class="fill" style="width: {{ $r['soldPercent'] }}%;"></div></div>
                                    </div>
                                    <div style="text-align:right">
                                        <div style="color:var(--muted);font-size:0.8rem">Total arrecadado</div>
                                        <div style="font-weight:900;margin-top:6px">R$ {{ number_format($r['revenue'],2,',','.') }}</div>
                                    </div>
                                </div>

                                <div style="display:flex;align-items:center;justify-content:space-between;margin-top:12px">
                                    <div>
                                        <div style="color:var(--muted);font-size:0.82rem">Por apenas</div>
                                        <div class="price">R$ {{ number_format($r['price'],2,',','.') }}</div>
                                    </div>
                                    <div>
                                        <a class="cta" href="{{ url('/rifa/compra/' . $r['id']) }}">Participar</a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
            @if (session('erro'))
                <div class="alert alert-warning">{{ session('erro') }}</div>
            @endif

            <section class="hero">
                <div class="hero-image" role="img" aria-label="Moto da rifa"></div>
                <div class="hero-body">
                    <h1>Titan 160 0km no Pix</h1>
                    <p>Escolha quantos números deseja comprar. Após confirmar, seus números aparecem em uma página separada.</p>
                </div>
            </section>

            <div class="info-grid">
                <div class="info-item">
                    <span>Valor</span>
                    <strong>R$ 1,00</strong>
                </div>
                <div class="info-item">
                    <span>Números vendidos</span>
                    <strong>{{ number_format($soldNumbers, 0, ',', '.') }}</strong>
                </div>
                <div class="info-item">
                    <span>Total arrecadado</span>
                    <strong>R$ {{ number_format($totalRevenue, 2, ',', '.') }}</strong>
                </div>
            </div>

            <div class="summary" style="margin-bottom: 8px; padding: 14px; background: linear-gradient(180deg,#11161d,#0f121a); border-radius: 12px; border: 1px solid rgba(255,255,255,0.08);">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;">
                    <span style="color: var(--muted); font-size:0.85rem; font-weight:800; text-transform:uppercase; letter-spacing:0.08em;">Progresso do sorteio</span>
                    <strong style="font-size:0.95rem; color: #fff;">{{ $soldPercent }}%</strong>
                </div>
                <div style="margin-top:10px; width:100%; height:12px; border-radius:999px; background: rgba(255,255,255,0.08); overflow:hidden;">
                    <div style="width: {{ $soldPercent }}%; height:100%; border-radius:999px; background: linear-gradient(90deg, #16b36e, #58c7f3);"></div>
                </div>
                <div style="margin-top:10px; display:flex; justify-content:space-between; color: var(--muted); font-size:0.82rem;">
                    <span>{{ $ticketsLeft }} número{{ $ticketsLeft !== 1 ? 's' : '' }} restantes</span>
                    <span>Sorteio em {{ $daysToDraw }} dia{{ $daysToDraw !== 1 ? 's' : '' }}</span>
                </div>
            </div>

            <section class="buy-box">
                <h2>Comprar números</h2>

                @if ($errors->any())
                    <div class="alert alert-danger">Preencha os campos corretamente para continuar.</div>
                @endif

                <form action="{{ route('rifa.comprar') }}" method="POST">
                    @csrf

                    <div class="quantity-grid" aria-label="Quantidades rápidas">
                        <button class="quantity-btn" type="button" data-quantity="10">+10</button>
                        <button class="quantity-btn active" type="button" data-quantity="25">+25</button>
                        <button class="quantity-btn" type="button" data-quantity="50">+50</button>
                        <button class="quantity-btn" type="button" data-quantity="100">+100</button>
                        <button class="quantity-btn" type="button" data-quantity="250">+250</button>
                        <button class="quantity-btn" type="button" data-quantity="500">+500</button>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="quantidade">Quantidade de números</label>
                        <input class="form-control" type="number" id="quantidade" name="quantidade" min="1" max="500" value="{{ old('quantidade', 25) }}" required>
                        @error('quantidade')
                            <small class="text-warning">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="nome">Nome</label>
                        <input class="form-control" type="text" id="nome" name="nome" value="{{ old('nome') }}" placeholder="Seu nome completo" required>
                        @error('nome')
                            <small class="text-warning">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="telefone">Telefone</label>
                        <input class="form-control" type="tel" id="telefone" name="telefone" value="{{ old('telefone') }}" placeholder="(11) 99999-9999" required>
                        @error('telefone')
                            <small class="text-warning">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="payment_method">Forma de pagamento</label>
                        <select class="form-control" id="payment_method" name="payment_method" required>
                            <option value="pix" {{ old('payment_method', 'pix') === 'pix' ? 'selected' : '' }}>PIX (R$ 1,00)</option>
                            <option value="boleto" {{ old('payment_method') === 'boleto' ? 'selected' : '' }}>Boleto (R$ 1,10)</option>
                            <option value="cartao" {{ old('payment_method') === 'cartao' ? 'selected' : '' }}>Cartão (R$ 1,20)</option>
                        </select>
                        @error('payment_method')
                            <small class="text-warning">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="summary">
                        <span>Preço por número</span>
                        <strong id="unit-price">R$ 1,00</strong>
                    </div>
                    <div class="summary">
                        <span>Total</span>
                        <strong id="total">R$ 25,00</strong>
                    </div>

                    <button class="buy-button" type="submit">
                        Comprar números
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </form>
            </section>
        </div>
    </main>

    <script>
        const priceByMethod = {
            pix: 1.00,
            boleto: 1.10,
            cartao: 1.20,
        };
        const quantityInput = document.getElementById('quantidade');
        const total = document.getElementById('total');
        const unitPrice = document.getElementById('unit-price');
        const paymentMethod = document.getElementById('payment_method');
        const quantityButtons = document.querySelectorAll('.quantity-btn');

        function formatMoney(value) {
            return value.toLocaleString('pt-BR', {
                style: 'currency',
                currency: 'BRL'
            });
        }

        function updateTotal() {
            const quantity = Math.min(Math.max(parseInt(quantityInput.value || 1, 10), 1), 500);
            quantityInput.value = quantity;
            const method = paymentMethod.value || 'pix';
            const price = priceByMethod[method] || 1.00;
            unitPrice.textContent = formatMoney(price);
            total.textContent = formatMoney(quantity * price);

            quantityButtons.forEach((button) => {
                button.classList.toggle('active', Number(button.dataset.quantity) === quantity);
            });
        }

        quantityButtons.forEach((button) => {
            button.addEventListener('click', () => {
                quantityInput.value = button.dataset.quantity;
                updateTotal();
            });
        });

        paymentMethod.addEventListener('change', updateTotal);
        quantityInput.addEventListener('input', updateTotal);
        updateTotal();
    </script>
</body>
</html>
