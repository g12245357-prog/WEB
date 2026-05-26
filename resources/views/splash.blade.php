<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> MotoGP | Bem-vindo</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    @vite('resources/css/site-theme.css')
</head>
<body class="site-theme">
    <main class="splash-shell">
        <div class="splash-backdrop">
            <div class="backdrop-orb orb-one"></div>
            <div class="backdrop-orb orb-two"></div>
            <div class="backdrop-grid"></div>
            <svg class="track-lines" viewBox="0 0 1200 200" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                    <linearGradient id="g" x1="0" x2="1">
                        <stop offset="0%" stop-color="rgba(255,107,0,0)" />
                        <stop offset="50%" stop-color="rgba(255,107,0,0.12)" />
                        <stop offset="100%" stop-color="rgba(255,107,0,0)" />
                    </linearGradient>
                </defs>
                <path d="M0,160 C200,40 400,40 600,160 C800,280 1000,280 1200,160" stroke="url(#g)" stroke-width="8" fill="none" stroke-linecap="round"/>
            </svg>
        </div>

        <section class="splash-card">
            <p class="eyebrow">Performance • Exclusividade • Emoção</p>
            <h1 class="speed-line">MotoGP <span class="sub">Brasil</span></h1>
            <p class="lead">
                Uma entrada à altura da experiência premium de pista — sinta a velocidade.
            </p>

            <div class="splash-actions">
                <a href="/home" class="enter-button" id="enterSite">Entrar no site</a>
                <a href="/sobre" class="btn-reserve" style="margin-left:12px">Saiba mais</a>
            </div>

            <div class="status-row">
                <span class="status-pill">Próxima corrida</span>
                <span class="status-pill">Atendimento VIP</span>
                <span class="countdown-text">Redirecionando em <strong id="countdown">5</strong>s</span>
            </div>

            <div class="motorcycle-silhouette" aria-hidden="true">
                <svg viewBox="0 0 800 240" preserveAspectRatio="xMidYMid meet">
                    <path d="M10 170 C120 40 240 40 360 170 C420 220 580 220 740 170" fill="none" stroke="rgba(255,107,0,0.12)" stroke-width="6" stroke-linecap="round"/>
                </svg>
            </div>
        </section>
    </main>

<script>
    (function(){
        var sec = 5;
        var el = document.getElementById('countdown');
        var enter = document.getElementById('enterSite');
        function tick(){
            sec--;
            if(el) el.textContent = sec;
            if(sec<=0){ window.location = enter ? enter.getAttribute('href') : '/home'; }
        }
        setInterval(tick, 1000);
        document.addEventListener('keydown', function(e){ if(e.key==="Enter"){ if(enter) window.location = enter.getAttribute('href'); }});
    })();
</script>
    </body>
</html>
