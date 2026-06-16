<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Comprar números - Rifa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background:#0b0b0d;color:#fff;font-family:Arial,Helvetica,sans-serif;padding:20px }
        .card { background:#111;padding:18px;border-radius:12px;max-width:720px;margin:0 auto }
        .muted{color:#9aa6bf}
        .buy-button{background:#0ea76b;padding:12px 18px;border-radius:8px;color:#fff;border:0;font-weight:800}
    </style>
    </head>
<body>
    <div class="card" style="display:grid;grid-template-columns:2fr 1fr;gap:18px;align-items:start;">
        <div>
            <div style="height:220px;border-radius:10px;background-size:cover;background-position:center;background-image:url('{{ $raffle['image'] ?? 'https://via.placeholder.com/800x450' }}')"></div>
            <h2 style="margin-top:12px">{{ $raffle['title'] }}</h2>
            <p class="muted">{{ $raffle['subtitle'] }}</p>
            <p style="margin-top:12px;">Prêmio: <strong>{{ $raffle['prize'] }}</strong></p>

            <form action="{{ route('rifa.comprar') }}" method="POST">
                @csrf
                <input type="hidden" name="rifa_id" value="{{ $raffle['id'] }}">
                <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:12px">
                    <div style="flex:1;min-width:200px">
                        <label for="nome">Nome</label>
                        <input id="nome" name="nome" required style="width:100%;padding:8px;margin-top:6px;border-radius:6px;border:1px solid #222;background:#0f1113;color:#fff">
                    </div>
                    <div style="min-width:180px">
                        <label for="telefone">Telefone</label>
                        <input id="telefone" name="telefone" required style="width:100%;padding:8px;margin-top:6px;border-radius:6px;border:1px solid #222;background:#0f1113;color:#fff">
                    </div>
                </div>

                <div style="display:flex;gap:12px;align-items:center;margin-top:12px">
                    <div>
                        <label for="quantidade">Quantidade</label>
                        <input id="quantidade" name="quantidade" type="number" value="1" min="1" max="500" style="width:120px;padding:8px;margin-top:6px;border-radius:6px;border:1px solid #222;background:#0f1113;color:#fff">
                    </div>
                    <div>
                        <label for="payment_method">Pagamento</label>
                        <select id="payment_method" name="payment_method" style="margin-top:6px;padding:8px;border-radius:6px;border:1px solid #222;background:#0f1113;color:#fff">
                            <option value="pix">PIX</option>
                            <option value="boleto">Boleto</option>
                            <option value="cartao">Cartão</option>
                        </select>
                    </div>
                </div>

                <div style="margin-top:18px;display:flex;gap:12px;align-items:center;">
                    <button class="buy-button" type="submit">Comprar por R$ {{ number_format($raffle['price'],2,',','.') }}</button>
                    <a href="{{ route('rifa') }}" class="link-button" style="background:transparent;border:1px solid rgba(255,255,255,0.06);color:#fff;padding:8px 12px;border-radius:8px;text-decoration:none">Voltar</a>
                </div>
            </form>
        </div>

        <aside style="background:#0b0b0d;padding:14px;border-radius:10px">
            <div style="color:var(--muted);font-weight:800">Resumo</div>
            <div style="margin-top:12px;font-weight:900;font-size:1.2rem">R$ {{ number_format($raffle['price'],2,',','.') }}</div>
            <div style="margin-top:10px;color:var(--muted)">Meta: {{ number_format($raffle['goal'],0,',','.') }} bilhetes</div>
            <div style="margin-top:8px;color:var(--muted)">Vendidos: {{ number_format($raffle['sold'],0,',','.') }}</div>
            <div style="margin-top:8px;color:var(--muted)">Sorteio em: {{ $raffle['daysToDraw'] }} dia(s)</div>
            <div style="margin-top:12px"><a class="link-button" href="#" style="display:inline-block">Mais informações</a></div>
        </aside>
    </div>
</body>
</html>
