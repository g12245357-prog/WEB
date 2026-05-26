<!DOCTYPE html>
<html lang="PT-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frota - WL Motors MOTO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite('resources/css/site-theme.css')
   
    <style>
        :root {
            --accent: #d6a96c;
            --accent-dark: #9b6d39;
            --shadow: 0 24px 60px rgba(2, 8, 20, 0.35);
        }

        body.site-theme {
            font-family: 'Montserrat', sans-serif;
            background:
                radial-gradient(circle at top, rgba(214, 169, 108, 0.15), transparent 26%),
                linear-gradient(180deg, #050c17 0%, #08101d 45%, #f3efe7 45%, #f7f4ef 100%);
            color: #182235;
        }

        .navbar {
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .logo-text {
            font-family: 'Playfair Display', serif;
            letter-spacing: 0.18em;
            font-size: 1.4rem;
        }

        .nav-link {
            font-weight: 500;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            left: 0.5rem;
            right: 0.5rem;
            bottom: 0.2rem;
            height: 2px;
            background: var(--accent);
            transform: scaleX(0);
            transform-origin: center;
            transition: transform 0.25s ease;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            transform: scaleX(1);
        }

        .btn-reserva {
            border-radius: 999px;
            padding: 0.8rem 1.4rem;
            font-weight: 700;
            box-shadow: 0 12px 28px rgba(214, 169, 108, 0.2);
        }

        .frota-hero {
            position: relative;
            overflow: hidden;
        }

        .frota-hero::before,
        .frota-hero::after {
            content: '';
            position: absolute;
            border-radius: 999px;
            pointer-events: none;
        }

        .frota-hero::before {
            width: 420px;
            height: 420px;
            background: radial-gradient(circle, rgba(214, 169, 108, 0.28), transparent 65%);
            top: -180px;
            right: -80px;
        }

        .frota-hero::after {
            width: 360px;
            height: 360px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.08), transparent 70%);
            bottom: -160px;
            left: -100px;
        }

        .frota-hero-content {
            position: relative;
            z-index: 1;
            max-width: 780px;
        }

        .hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            text-transform: uppercase;
            letter-spacing: 0.22em;
            font-size: 0.78rem;
            font-weight: 700;
        }

        .hero-kicker::before {
            content: '';
            width: 46px;
            height: 1px;
            background: currentColor;
        }

        .hero-highlights {
            flex-wrap: wrap;
        }

        .hero-highlight {
            min-width: 150px;
            padding: 1rem 1.2rem;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(10px);
        }

        .hero-highlight strong,
        .hero-highlight span {
            display: block;
        }

        .hero-highlight span {
            margin-top: 0.25rem;
            color: rgba(255, 255, 255, 0.72);
        }

        /* Estilos adicionais para manter o visual */
        .carros-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
            padding: 24px;
        }
        
        .carro-card {
            background: linear-gradient(180deg, #ffffff 0%, #f3ede3 100%);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 18px 38px rgba(18, 28, 45, 0.14);
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid rgba(155, 109, 57, 0.12);
        }
        
        .carro-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 24px 42px rgba(18, 28, 45, 0.18);
        }
        
        .carro-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .carro-info {
            padding: 20px;
        }
        
        .carro-info h3 {
            margin: 0 0 8px 0;
            font-size: 20px;
            color: #172338;
            font-family: 'Playfair Display', serif;
        }
        
        .carro-info p {
            margin: 5px 0;
            color: #666;
            font-size: 14px;
        }
        
        .carro-preco {
            font-size: 24px;
            font-weight: bold;
            color: var(--accent-dark);
            margin: 14px 0;
        }
        
        .btn-reservar {
            background: linear-gradient(135deg, var(--accent) 0%, #bb8547 100%);
            color: white;
            border: none;
            padding: 12px 16px;
            border-radius: 14px;
            width: 100%;
            cursor: pointer;
            transition: transform 0.25s, box-shadow 0.25s;
            font-weight: 700;
        }
        
        .btn-reservar:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(187, 133, 71, 0.28);
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(4,0,0,0.72);
            backdrop-filter: blur(8px);
        }
        
        .modal-content {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.97), rgba(246, 241, 233, 0.97));
            margin: 5% auto;
            padding: 0;
            border-radius: 30px;
            width: 90%;
            max-width: 1200px;
            max-height: 85%;
            overflow-y: auto;
            box-shadow: var(--shadow);
        }
        
        .modal-header {
            padding: 24px 28px;
            border-bottom: 1px solid rgba(23, 35, 56, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            background: rgba(255, 255, 255, 0.86);
            backdrop-filter: blur(12px);
            z-index: 2;
        }

        .modal-header h2 {
            margin: 0;
            color: #172338;
            font-family: 'Playfair Display', serif;
        }
        
        .close {
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: rgba(23, 35, 56, 0.06);
        }
        
        .loading-spinner {
            text-align: center;
            padding: 40px;
        }
        
        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #c49a6c;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .carros-container-hidden {
            display: none;
        }
        
        /* Estilos do carrossel */
        .marcas-section {
            padding: 80px 0;
            background:
                radial-gradient(circle at top left, rgba(214, 169, 108, 0.18), transparent 20%),
                linear-gradient(180deg, #f4efe6 0%, #f9f7f2 100%);
        }
        
        .carrossel-container {
            position: relative;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 52px;
        }
        
        .carrossel-wrapper {
            overflow: hidden;
        }
        
        .carrossel-slides {
            display: flex;
            transition: transform 0.5s ease;
            gap: 20px;
        }
        
        .carrossel-slide {
            flex: 0 0 200px;
        }
        
        .marca-card {
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            display: block;
            padding: 24px 18px;
            background: rgba(255, 255, 255, 0.86);
            border-radius: 24px;
            transition: all 0.3s;
            border: 1px solid rgba(255, 255, 255, 0.7);
            box-shadow: 0 20px 36px rgba(17, 27, 46, 0.08);
        }
        
        .marca-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 22px 40px rgba(17, 27, 46, 0.14);
        }
        
        .marca-avatar {
            width: 120px;
            height: 120px;
            margin: 0 auto 15px;
            border-radius: 50%;
            overflow: hidden;
        }
        
        .marca-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .marca-card h3 {
            font-size: 18px;
            margin: 10px 0 5px;
            color: #182235;
            font-family: 'Playfair Display', serif;
        }
        
        .marca-card span {
            color: #617086;
            font-size: 14px;
        }
        
        .carrossel-control {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: linear-gradient(135deg, var(--accent) 0%, #bb8547 100%);
            color: white;
            border: none;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            cursor: pointer;
            z-index: 10;
        }
        
        .carrossel-control.prev {
            left: 0;
        }
        
        .carrossel-control.next {
            right: 0;
        }
        
        .carrossel-indicators {
            text-align: center;
            margin-top: 20px;
        }
        
        .indicator {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(24, 34, 53, 0.18);
            margin: 0 5px;
            cursor: pointer;
        }
        
        .indicator.active {
            background: var(--accent);
        }

        .section-title h2 {
            font-family: 'Playfair Display', serif;
            color: #182235;
            font-size: 2.5rem;
        }

        .section-title p {
            max-width: 720px;
            margin: 0 auto;
        }

        footer {
            background:
                radial-gradient(circle at top right, rgba(214, 169, 108, 0.15), transparent 22%),
                linear-gradient(180deg, #0a1524 0%, #07111f 100%);
        }

        footer h4,
        footer h5 {
            font-family: 'Playfair Display', serif;
            margin-bottom: 1rem;
        }

        footer p,
        footer li,
        footer a {
            color: rgba(247, 244, 239, 0.72) !important;
            text-decoration: none;
        }

        footer a:hover {
            color: #fff !important;
        }

        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 50%;
            margin-right: 10px;
        }

        @media (max-width: 991px) {
            .frota-hero {
                padding-top: 130px !important;
            }
        }

        @media (max-width: 768px) {
            .frota-hero h1 {
                font-size: 2.4rem !important;
            }

            .hero-highlights {
                gap: 16px !important;
            }

            .carrossel-container {
                padding: 0 30px;
            }

            .modal-content {
                width: calc(100% - 24px);
                margin: 12px;
                max-height: calc(100% - 24px);
            }
        }

        @media (max-width: 576px) {
            .hero-highlight {
                width: 100%;
            }
        }

        /* Polimento visual mantendo IDs, classes de JS e comportamento intactos */
        :root {
            --premium-bg: #070809;
            --premium-ink: #f8f3ea;
            --premium-muted: #c7bdaf;
            --premium-card: rgba(18, 22, 24, 0.94);
            --premium-card-soft: rgba(255, 255, 255, 0.055);
            --premium-line: rgba(255, 255, 255, 0.09);
            --premium-gold: #f0c978;
            --premium-gold-deep: #c89539;
            --premium-blue: #0b1524;
            --premium-shadow: 0 24px 60px rgba(0, 0, 0, 0.3);
        }

        body.site-theme {
            background:
                radial-gradient(circle at 16% 0%, rgba(240, 201, 120, 0.16), transparent 26%),
                linear-gradient(180deg, #050607 0%, #0b0f14 42%, #111416 100%);
            color: var(--premium-ink);
            overflow-x: hidden;
        }

        .navbar {
            background: rgba(7, 10, 13, 0.78) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
            box-shadow: 0 18px 38px rgba(0, 0, 0, 0.22);
            padding: 13px 0;
        }

        .logo-text {
            color: #fff;
            text-shadow: 0 12px 28px rgba(0, 0, 0, 0.32);
        }

        .logo-highlight,
        .nav-link:hover,
        .nav-link.active {
            color: var(--premium-gold) !important;
        }

        .nav-link {
            color: rgba(248, 243, 234, 0.82) !important;
            padding-inline: 0.7rem !important;
        }

        .nav-link::after {
            background: var(--premium-gold);
        }

        .btn-reserva {
            background: linear-gradient(135deg, var(--premium-gold), var(--premium-gold-deep)) !important;
            color: #111416 !important;
            border: 0 !important;
            box-shadow: 0 14px 28px rgba(216, 177, 90, 0.22);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .btn-reserva:hover,
        .btn-reservar:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 34px rgba(216, 177, 90, 0.28);
        }

        .frota-hero {
            isolation: isolate;
            background:
                linear-gradient(90deg, rgba(5, 7, 9, 0.94) 0%, rgba(6, 10, 14, 0.72) 52%, rgba(6, 10, 14, 0.42) 100%),
                url('https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&w=1600&q=80') center/cover !important;
            min-height: 680px;
            display: flex;
            align-items: center;
        }

        .frota-hero::before {
            width: 520px;
            height: 520px;
            background: radial-gradient(circle, rgba(240, 201, 120, 0.22), transparent 66%);
            top: -220px;
            right: -120px;
            z-index: 0;
        }

        .frota-hero::after {
            width: auto;
            height: 180px;
            inset: auto 0 0;
            border-radius: 0;
            background: linear-gradient(to top, rgba(17, 20, 22, 0.96), transparent);
            z-index: 0;
        }

        .hero-kicker {
            background: rgba(240, 201, 120, 0.12);
            border: 1px solid rgba(240, 201, 120, 0.28);
            border-radius: 999px;
            padding: 9px 15px;
            color: var(--premium-gold) !important;
        }

        .frota-hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(3rem, 7vw, 5.4rem) !important;
            line-height: 0.96;
            color: #fff;
            text-shadow: 0 18px 44px rgba(0, 0, 0, 0.42);
        }

        .frota-hero p {
            max-width: 680px;
            color: var(--premium-muted);
            line-height: 1.8;
        }

        .hero-highlight {
            border-radius: 22px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.09), rgba(255, 255, 255, 0.035));
            border: 1px solid var(--premium-line);
            box-shadow: 0 16px 34px rgba(0, 0, 0, 0.22);
        }

        .hero-highlight strong {
            color: #fff;
            font-family: 'Playfair Display', serif;
        }

        .hero-highlight span {
            color: var(--premium-muted);
        }

        .marcas-section {
            background:
                radial-gradient(circle at 18% 0%, rgba(240, 201, 120, 0.1), transparent 25%),
                linear-gradient(180deg, #111416 0%, #090b0d 100%);
        }

        .section-title h2 {
            color: #fff;
            font-size: clamp(2.2rem, 4vw, 3.4rem) !important;
        }

        .section-title p {
            color: var(--premium-muted) !important;
            line-height: 1.8;
        }

        .marca-card {
            min-height: 100%;
            background: linear-gradient(180deg, var(--premium-card), rgba(12, 15, 17, 0.95));
            border: 1px solid var(--premium-line);
            border-radius: 24px;
            box-shadow: 0 18px 34px rgba(0, 0, 0, 0.24);
        }

        .marca-card:hover {
            border-color: rgba(240, 201, 120, 0.42);
            box-shadow: 0 28px 48px rgba(0, 0, 0, 0.34);
        }

        .marca-avatar {
            width: 132px;
            height: 132px;
            border-radius: 26px;
            padding: 18px;
            background: linear-gradient(180deg, #fffaf0, #e9dfcf);
            border: 1px solid rgba(240, 201, 120, 0.28);
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.45);
        }

        .marca-avatar img {
            object-fit: contain;
            filter: saturate(0.95) contrast(1.05);
        }

        .marca-card h3 {
            color: #fff;
        }

        .marca-card span {
            color: var(--premium-muted);
        }

        .marca-card:hover h3,
        .marca-card:hover span {
            color: var(--premium-gold);
        }

        .carrossel-control {
            background: rgba(18, 22, 24, 0.96);
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 16px 28px rgba(0, 0, 0, 0.26);
            transition: all 0.25s ease;
        }

        .carrossel-control:hover {
            background: linear-gradient(135deg, var(--premium-gold), var(--premium-gold-deep));
            color: #111416;
            transform: translateY(-50%) scale(1.06);
            box-shadow: 0 18px 34px rgba(216, 177, 90, 0.28);
        }

        .indicator {
            background: rgba(255, 255, 255, 0.22);
        }

        .indicator.active {
            background: var(--premium-gold);
        }

        .modal {
            background: rgba(3, 4, 5, 0.86);
            backdrop-filter: blur(12px);
        }

        .modal-content {
            background: linear-gradient(180deg, #141719 0%, #0c0f11 100%);
            border: 1px solid rgba(240, 201, 120, 0.24);
            box-shadow: var(--premium-shadow);
        }

        .modal-header {
            background: rgba(255, 255, 255, 0.035);
            border-bottom: 1px solid var(--premium-line);
        }

        .modal-header h2,
        .close,
        .loading-spinner,
        .spinner {
            color: var(--premium-gold);
        }

        .close {
            background: rgba(255, 255, 255, 0.06);
            transition: all 0.25s ease;
        }

        .close:hover {
            background: var(--premium-gold);
            color: #111416;
        }

        .carro-card {
            background: linear-gradient(180deg, rgba(24, 28, 31, 0.96), rgba(13, 16, 18, 0.96));
            border: 1px solid var(--premium-line);
            border-radius: 22px;
            box-shadow: 0 18px 34px rgba(0, 0, 0, 0.26);
        }

        .carro-card:hover {
            border-color: rgba(240, 201, 120, 0.36);
            box-shadow: 0 26px 44px rgba(0, 0, 0, 0.34);
        }

        .carro-card img {
            height: 220px;
            object-fit: cover;
        }

        .carro-info h3 {
            color: #fff;
        }

        .carro-info p {
            color: var(--premium-muted);
        }

        .carro-preco {
            color: var(--premium-gold);
        }

        .btn-reservar {
            background: linear-gradient(135deg, var(--premium-gold), var(--premium-gold-deep));
            color: #111416;
            border-radius: 999px;
        }

        footer {
            background: linear-gradient(180deg, #0d1012 0%, #050606 100%) !important;
            border-top: 1px solid rgba(255, 255, 255, 0.07);
        }

        footer p,
        footer li,
        footer a {
            color: var(--premium-muted) !important;
        }

        footer i,
        .social-icons a {
            color: var(--premium-gold) !important;
        }

        .social-icons a {
            background: rgba(255, 255, 255, 0.045);
            transition: all 0.25s ease;
        }

        .social-icons a:hover {
            background: var(--premium-gold);
            color: #111416 !important;
            transform: translateY(-3px);
        }

        @media (max-width: 991px) {
            .navbar-collapse {
                margin-top: 14px;
                padding: 16px;
                border-radius: 20px;
                background: rgba(8, 11, 14, 0.96);
                border: 1px solid rgba(255, 255, 255, 0.08);
            }
        }

        @media (max-width: 768px) {
            .frota-hero {
                min-height: auto;
                padding-top: 130px !important;
                padding-bottom: 78px !important;
            }

            .hero-highlights {
                gap: 14px !important;
            }

            .marca-avatar {
                width: 116px;
                height: 116px;
                padding: 16px;
            }

            .carrossel-container {
                padding-inline: 34px;
            }
        }

        @media (max-width: 576px) {
            .marca-card {
                padding: 20px 12px;
            }

            .marca-avatar {
                width: 96px;
                height: 96px;
                border-radius: 20px;
            }

            .modal-header h2 {
                font-size: 1.35rem;
            }
        }
    </style>
    <style>
        :root {
            --motogp-red: #E3000B;
            --motogp-dark: #0d0d0d;
            --motogp-gray: #1f1f1f;
            --motogp-light: #f8fafc;
            --motogp-gold: #ffd700;
            --motogp-shadow: 0 24px 70px rgba(0, 0, 0, 0.38);
        }

        body.site-theme {
            background: radial-gradient(circle at top, rgba(227, 0, 11, 0.16), transparent 22%),
                        linear-gradient(180deg, #050505 0%, #101010 32%, #141414 100%);
            color: var(--motogp-light);
        }

        .navbar {
            background: linear-gradient(135deg, #121212 0%, #1f1f1f 100%) !important;
            border-bottom: 3px solid var(--motogp-red);
            box-shadow: 0 18px 44px rgba(0, 0, 0, 0.45);
        }

        .logo-text {
            font-family: 'Playfair Display', serif;
            letter-spacing: 0.22em;
            font-size: 1.5rem;
            color: #fff;
            font-weight: 800;
        }

        .logo-highlight,
        .nav-link:hover,
        .nav-link.active {
            color: var(--motogp-red) !important;
        }

        .nav-link {
            color: rgba(248, 248, 248, 0.82) !important;
            font-weight: 600;
            padding-inline: 0.7rem !important;
        }

        .nav-link::after {
            background: var(--motogp-red);
        }

        .btn-reserva {
            background: linear-gradient(135deg, var(--motogp-red), #c20b11) !important;
            color: #fff !important;
            border: 0 !important;
            box-shadow: 0 16px 34px rgba(227, 0, 11, 0.28);
        }

        .frota-hero {
            background: linear-gradient(180deg, rgba(15, 15, 15, 0.96) 0%, rgba(18, 18, 18, 0.96) 35%, rgba(14, 14, 14, 0.96) 100%);
            color: #fff;
            min-height: 700px;
            padding: 160px 0 100px;
        }

        .frota-hero::before {
            width: 520px;
            height: 520px;
            right: -120px;
            top: -200px;
            background: radial-gradient(circle, rgba(227, 0, 11, 0.18), transparent 58%);
        }

        .frota-hero::after {
            width: 100%;
            height: 180px;
            left: 0;
            bottom: -40px;
            border-radius: 0;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.04), transparent 100%);
        }

        .hero-kicker {
            color: var(--motogp-gold) !important;
            background: rgba(227, 0, 11, 0.1);
            border: 1px solid rgba(227, 0, 11, 0.22);
            border-radius: 999px;
            padding: 0.95rem 1.4rem;
            text-transform: uppercase;
            letter-spacing: 0.22em;
            font-size: 0.78rem;
            font-weight: 700;
        }

        .frota-hero h1 {
            color: #fff !important;
            font-size: clamp(3rem, 5vw, 5rem) !important;
            line-height: 0.95;
        }

        .frota-hero p {
            color: rgba(248, 248, 248, 0.78) !important;
            font-size: 1.05rem;
            max-width: 760px;
            line-height: 1.7;
        }

        .hero-highlight {
            border: 1px solid rgba(227, 0, 11, 0.26);
            background: rgba(255, 255, 255, 0.04);
            box-shadow: 0 18px 36px rgba(0, 0, 0, 0.24);
            color: #f8fafc;
        }

        .hero-highlight strong {
            color: #fff;
            font-size: 1.85rem;
        }

        .hero-highlight span {
            color: rgba(248, 248, 248, 0.74);
        }

        .section-title h2 {
            color: #fff !important;
        }

        .section-title p {
            color: rgba(248, 248, 248, 0.72) !important;
        }

        .marca-card {
            background: linear-gradient(180deg, rgba(16, 16, 16, 0.98), rgba(24, 24, 24, 0.98));
            border: 1px solid rgba(227, 0, 11, 0.22);
            border-radius: 24px;
            box-shadow: 0 20px 38px rgba(0, 0, 0, 0.28);
        }

        .marca-card:hover {
            transform: translateY(-8px);
            border-color: var(--motogp-red);
            box-shadow: 0 26px 46px rgba(227, 0, 11, 0.22);
        }

        .marca-avatar {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .marca-card h3 {
            color: #fff;
        }

        .marca-card span {
            color: rgba(248, 248, 248, 0.72);
        }

        .carro-card {
            background: linear-gradient(180deg, rgba(12, 12, 12, 0.98), rgba(22, 22, 22, 0.98));
            border: 1px solid rgba(227, 0, 11, 0.18);
            border-radius: 22px;
            box-shadow: 0 20px 44px rgba(0, 0, 0, 0.34);
        }

        .carro-card:hover {
            border-color: rgba(227, 0, 11, 0.28);
            box-shadow: 0 26px 48px rgba(0, 0, 0, 0.4);
        }

        .carro-info h3 {
            color: #fff;
        }

        .carro-info p {
            color: rgba(248, 248, 248, 0.72);
        }

        .carro-preco {
            color: var(--motogp-red);
        }

        .btn-reservar {
            background: linear-gradient(135deg, var(--motogp-red), #c20b11) !important;
            color: #fff !important;
            border-radius: 999px !important;
            box-shadow: 0 16px 36px rgba(227, 0, 11, 0.3) !important;
        }

        footer {
            background: linear-gradient(180deg, #090909 0%, #0f0f0f 100%) !important;
            border-top: 3px solid var(--motogp-red);
        }

        footer h4,
        footer h5 {
            color: #fff !important;
        }

        footer p,
        footer li,
        footer a {
            color: rgba(248, 248, 248, 0.74) !important;
        }

        .social-icons a {
            border: 1px solid rgba(255, 255, 255, 0.12);
            transition: all 0.25s ease;
        }

        .social-icons a:hover {
            background: var(--motogp-red);
            color: #111 !important;
            transform: translateY(-3px);
        }

        .modal {
            background: rgba(0, 0, 0, 0.82);
        }

        .modal-content {
            background: linear-gradient(180deg, rgba(15, 15, 15, 0.98), rgba(23, 23, 23, 0.98));
            border: 1px solid rgba(227, 0, 11, 0.24);
        }

        .modal-header {
            background: rgba(16, 16, 16, 0.94);
            border-bottom: 1px solid rgba(227, 0, 11, 0.24);
        }

        .modal-header h2,
        .close,
        .loading-spinner,
        .spinner {
            color: var(--motogp-gold);
        }

        .close:hover {
            background: var(--motogp-red);
            color: #111 !important;
        }

        @media (max-width: 991px) {
            .carrossel-container {
                padding: 0 24px;
            }
        }

        @media (max-width: 768px) {
            .frota-hero {
                padding-top: 140px !important;
                padding-bottom: 70px !important;
            }

            .hero-highlights {
                gap: 16px !important;
            }

            .marca-avatar {
                width: 110px;
                height: 110px;
            }
        }

        @media (max-width: 576px) {
            .marca-card {
                padding: 16px 12px;
            }

            .marca-avatar {
                width: 88px;
                height: 88px;
            }
        }
    </style>
</head>

<body class="site-theme">
    <!-- Navbar Premium -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background: rgba(10, 21, 36, 0.78);">
        <div class="container">
            <a class="navbar-brand" href="/home">
                <span class="logo-text">MOTO<span class="logo-highlight">GP</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/home">Início</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="/frota">Frota</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/servicos">Serviços</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/sobre">Sobre</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/contato">Contato</a>
                    </li>
                    <li class="nav-item ms-2">
                        <a class="btn btn-reserva" href="/reserva" style="background: #c49a6c; color: white;">Reserve Agora</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Banner da Frota -->
    <section class="frota-hero">
        <div class="container">
            <div class="frota-hero-content">
                <span class="hero-kicker">Racing Collection</span>
                <h1>Nossa frota estilo MotoGP</h1>
                <p>Descubra motos com visual de pista, tecnologia de corrida e performance para quem quer sentir a velocidade de verdade.</p>
                <div class="hero-highlights" style="display: flex; gap: 40px; margin-top: 40px; flex-wrap: wrap;">
                    <div class="hero-highlight">
                        <strong>+50</strong>
                        <span>Modelos de alta performance</span>
                    </div>
                    <div class="hero-highlight">
                        <strong>24h</strong>
                        <span>Atendimento exclusivo</span>
                    </div>
                    <div class="hero-highlight">
                        <strong>100%</strong>
                        <span>Experiência de corrida</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Seção de MARCAS EM CARROSSEL COM LOGOS -->
    <section class="marcas-section">
        <div class="container">
            <div class="section-title" style="text-align: center; margin-bottom: 50px;">
                <h2 style="font-size: 36px;">Escolha sua marca de moto</h2>
                <p style="font-size: 18px; color: #666;">Clique em uma das marcas abaixo para ver todos os modelos disponíveis</p>
            </div>

            <div class="marcas-carousel">
                <div class="carrossel-container">
                    <button class="carrossel-control prev" id="prevBtn">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="carrossel-control next" id="nextBtn">
                        <i class="fas fa-chevron-right"></i>
                    </button>

                    <div class="carrossel-wrapper">
                        <div class="carrossel-slides" id="carrosselSlides">
                            <!-- HONDA -->
                            <div class="carrossel-slide">
                                <a onclick="abrirModal('honda')" class="marca-card">
                                    <div class="marca-avatar">
                                        <img src="https://logoeps.com/wp-content/uploads/2014/02/37106-honda-motor-logo-vector.png" alt="Honda">
                                    </div>
                                    <h3>Honda</h3>
                                    <span>12 modelos</span>
                                </a>
                            </div>
                            
                            <!-- YAMAHA -->
                            <div class="carrossel-slide">
                                <a onclick="abrirModal('yamaha')" class="marca-card">
                                    <div class="marca-avatar">
                                        <img src="https://logodownload.org/wp-content/uploads/2017/05/yamaha-logo-0.png" alt="Yamaha">
                                    </div>
                                    <h3>Yamaha</h3>
                                    <span>10 modelos</span>
                                </a>
                            </div>
                            
                            <!-- HARLEY-DAVIDSON -->
                            <div class="carrossel-slide">
                                <a onclick="abrirModal('harley')" class="marca-card">
                                    <div class="marca-avatar">
                                        <img src="https://logodownload.org/wp-content/uploads/2018/05/harley-davidson-logo-0.png" alt="Harley-Davidson">
                                    </div>
                                    <h3>Harley-Davidson</h3>
                                    <span>15 modelos</span>
                                </a>
                            </div>
                            
                            <!-- BMW MOTORRAD -->
                            <div class="carrossel-slide">
                                <a onclick="abrirModal('bmwmoto')" class="marca-card">
                                    <div class="marca-avatar">
                                        <img src="https://logodownload.org/wp-content/uploads/2014/04/bmw-logo-0.png" alt="BMW Motorrad">
                                    </div>
                                    <h3>BMW Motorrad</h3>
                                    <span>8 modelos</span>
                                </a>
                            </div>
                            
                            <!-- DUCATI -->
                            <div class="carrossel-slide">
                                <a onclick="abrirModal('ducati')" class="marca-card">
                                    <div class="marca-avatar">
                                        <img src="https://logodownload.org/wp-content/uploads/2017/04/ducati-logo-0.png" alt="Ducati">
                                    </div>
                                    <h3>Ducati</h3>
                                    <span>9 modelos</span>
                                </a>
                            </div>
                            
                            <!-- KAWASAKI -->
                            <div class="carrossel-slide">
                                <a onclick="abrirModal('kawasaki')" class="marca-card">
                                    <div class="marca-avatar">
                                        <img src="https://logodownload.org/wp-content/uploads/2017/02/kawasaki-logo-0.png" alt="Kawasaki">
                                    </div>
                                    <h3>Kawasaki</h3>
                                    <span>11 modelos</span>
                                </a>
                            </div>
                            
                            <!-- SUZUKI -->
                            <div class="carrossel-slide">
                                <a onclick="abrirModal('suzuki')" class="marca-card">
                                    <div class="marca-avatar">
                                        <img src="https://logodownload.org/wp-content/uploads/2014/09/suzuki-logo-0.png" alt="Suzuki">
                                    </div>
                                    <h3>Suzuki</h3>
                                    <span>7 modelos</span>
                                </a>
                            </div>
                            
                            <!-- TRIUMPH -->
                            <div class="carrossel-slide">
                                <a onclick="abrirModal('triumph')" class="marca-card">
                                    <div class="marca-avatar">
                                        <img src="https://logodownload.org/wp-content/uploads/2018/10/triumph-logo-0.png" alt="Triumph">
                                    </div>
                                    <h3>Triumph</h3>
                                    <span>6 modelos</span>
                                </a>
                            </div>
                            
                            <!-- INDIAN -->
                            <div class="carrossel-slide">
                                <a onclick="abrirModal('indian')" class="marca-card">
                                    <div class="marca-avatar">
                                        <img src="https://1000logos.net/wp-content/uploads/2021/05/Indian-Motorcycle-logo.png" alt="Indian">
                                    </div>
                                    <h3>Indian</h3>
                                    <span>5 modelos</span>
                                </a>
                            </div>
                            
                            <!-- APRILIA -->
                            <div class="carrossel-slide">
                                <a onclick="abrirModal('aprilia')" class="marca-card">
                                    <div class="marca-avatar">
                                        <img src="https://logodownload.org/wp-content/uploads/2018/05/aprilia-logo-0.png" alt="Aprilia">
                                    </div>
                                    <h3>Aprilia</h3>
                                    <span>4 modelos</span>
                                </a>
                            </div>
                            
                            <!-- MV AGUSTA -->
                            <div class="carrossel-slide">
                                <a onclick="abrirModal('mvagusta')" class="marca-card">
                                    <div class="marca-avatar">
                                        <img src="https://1000logos.net/wp-content/uploads/2020/09/MV-Agusta-Logo.png" alt="MV Agusta">
                                    </div>
                                    <h3>MV Agusta</h3>
                                    <span>4 modelos</span>
                                </a>
                            </div>
                            
                            <!-- KTM -->
                            <div class="carrossel-slide">
                                <a onclick="abrirModal('ktm')" class="marca-card">
                                    <div class="marca-avatar">
                                        <img src="https://logodownload.org/wp-content/uploads/2018/01/ktm-logo-1.png" alt="KTM">
                                    </div>
                                    <h3>KTM</h3>
                                    <span>8 modelos</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carrossel-indicators" id="indicators"></div>
            </div>
        </div>
    </section>

    <!-- Modal -->
    <div id="myModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-motorcycle"></i> <span id="modal-titulo">Veículos Disponíveis</span></h2>
                <span class="close" onclick="fecharModal()">&times;</span>
            </div>
            <div class="modal-body" id="modal-body-content">
                <div id="loading-spinner" class="loading-spinner">
                    <div class="spinner"></div>
                    <p>Carregando motos...</p>
                </div>
                <div id="motos-container" class="carros-container carros-container-hidden"></div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer style="color: white; padding: 60px 0 20px;">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 footer-col">
                    <h4>WL Motors Moto</h4>
                    <p>Especialistas em aluguel de motos de luxo, oferecendo uma experiência premium e personalizada para clientes exigentes.</p>
                    <div class="social-icons">
                        <a href="#" style="color: white; margin-right: 15px;"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="color: white; margin-right: 15px;"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" style="color: white;"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 footer-col">
                    <h5>Links Rápidos</h5>
                    <ul style="list-style: none; padding: 0;">
                        <li><a href="/home" style="color: #ccc;">Início</a></li>
                        <li><a href="/frota" style="color: #ccc;">Frota</a></li>
                        <li><a href="/servicos" style="color: #ccc;">Serviços</a></li>
                        <li><a href="/sobre" style="color: #ccc;">Sobre</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 footer-col">
                    <h5>Contato</h5>
                    <ul style="list-style: none; padding: 0;">
                        <li><i class="fas fa-map-marker-alt"></i> Av. Faria Lima, 1500 - São Paulo</li>
                        <li><i class="fas fa-phone"></i> (11) 3000-4000</li>
                        <li><i class="fas fa-envelope"></i> contato@wlmotors.com.br</li>
                    </ul>
                </div>
                <div class="col-lg-3 footer-col">
                    <h5>Horário de Funcionamento</h5>
                    <ul style="list-style: none; padding: 0;">
                        <li>Segunda a Sexta: 8h às 20h</li>
                        <li>Sábado: 9h às 18h</li>
                        <li>Domingo: 10h às 16h</li>
                    </ul>
                </div>
            </div>
            <hr style="margin: 30px 0;">
            <div class="footer-bottom" style="text-align: center;">
                <p>&copy; 2026 WL Motors Moto. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>

    <script>
        // Dados das motos por marca
        const motosData = {
            honda: [
                { nome: "Honda CB 1000R Black Edition", ano: 2024, preco: 450, imagem: "https://www.honda.com.br/motos/sites/hab/files/2024-09/CB1000R_BLACK_PREVIEW_DESKTOP_0.jpg", cilindradas: "998cc" },
                { nome: "Honda Africa Twin CRF1100L", ano: 2024, preco: 550, imagem: "https://www.honda.com.br/motos/sites/hab/files/2024-10/AfricaTwin_ES_ASP_2025_DESKTOP_0.jpg", cilindradas: "1084cc" },
                { nome: "Honda CBR600RR", ano: 2023, preco: 480, imagem: "https://www.honda.com.br/motos/sites/hab/files/2023-12/CBR600RR_DESKTOP.jpg", cilindradas: "599cc" }
            ],
            yamaha: [
                { nome: "Yamaha R1M", ano: 2024, preco: 580, imagem: "https://cdn.yamaha-motor.eu/prod/2021/YZF1000D_BL1_EU_DP_001_STU_001.jpg", cilindradas: "998cc" },
                { nome: "Yamaha MT-09 SP", ano: 2024, preco: 350, imagem: "https://cdn.yamaha-motor.eu/prod/2023/MTN890D_BL1_EU_DP_001_STU_001.jpg", cilindradas: "890cc" },
                { nome: "Yamaha Ténéré 700", ano: 2024, preco: 420, imagem: "https://cdn.yamaha-motor.eu/prod/2023/XTZ690D_BL1_EU_DP_001_STU_001.jpg", cilindradas: "689cc" }
            ],
            harley: [
                { nome: "Harley-Davidson Street Glide", ano: 2024, preco: 650, imagem: "https://www.harley-davidson.com/content/dam/h-d/images/2024/motorcycles/street-glide/street-glide_2024_fpo_01.jpg", cilindradas: "1868cc" },
                { nome: "Harley-Davidson Road King", ano: 2024, preco: 600, imagem: "https://www.harley-davidson.com/content/dam/h-d/images/2024/motorcycles/road-king/road-king_2024_fpo_01.jpg", cilindradas: "1868cc" },
                { nome: "Harley-Davidson Sportster S", ano: 2024, preco: 480, imagem: "https://www.harley-davidson.com/content/dam/h-d/images/2024/motorcycles/sportster-s/sportster-s_2024_fpo_01.jpg", cilindradas: "1250cc" }
            ],
            bmwmoto: [
                { nome: "BMW S1000 RR", ano: 2024, preco: 590, imagem: "https://www.bmw-motorrad.com.br/content/dam/bmw-motorrad/2024/s1000rr/s1000rr_2024_01.jpg", cilindradas: "999cc" },
                { nome: "BMW R 1250 GS", ano: 2024, preco: 520, imagem: "https://www.bmw-motorrad.com.br/content/dam/bmw-motorrad/2024/r1250gs/r1250gs_2024_01.jpg", cilindradas: "1254cc" },
                { nome: "BMW M 1000 R", ano: 2024, preco: 620, imagem: "https://www.bmw-motorrad.com.br/content/dam/bmw-motorrad/2023/m1000r/m1000r_2023_01.jpg", cilindradas: "999cc" }
            ],
            ducati: [
                { nome: "Ducati Panigale V4", ano: 2024, preco: 720, imagem: "https://www.ducati.com/content/dam/ducati/2024/panigale-v4/panigale-v4_2024_01.jpg", cilindradas: "1103cc" },
                { nome: "Ducati Monster SP", ano: 2024, preco: 420, imagem: "https://www.ducati.com/content/dam/ducati/2024/monster/monster-sp_2024_01.jpg", cilindradas: "937cc" },
                { nome: "Ducati Diavel V4", ano: 2024, preco: 680, imagem: "https://www.ducati.com/content/dam/ducati/2024/diavel-v4/diavel-v4_2024_01.jpg", cilindradas: "1158cc" }
            ],
            kawasaki: [
                { nome: "Kawasaki Ninja H2", ano: 2024, preco: 850, imagem: "https://www.kawasaki.com.br/Content/img/modelos/ninja-h2-2024.jpg", cilindradas: "998cc" },
                { nome: "Kawasaki Z900", ano: 2024, preco: 380, imagem: "https://www.kawasaki.com.br/Content/img/modelos/z900-2024.jpg", cilindradas: "948cc" },
                { nome: "Kawasaki Vulcan 650", ano: 2024, preco: 340, imagem: "https://www.kawasaki.com.br/Content/img/modelos/vulcan-650-2024.jpg", cilindradas: "649cc" }
            ],
            suzuki: [
                { nome: "Suzuki Hayabusa", ano: 2024, preco: 580, imagem: "https://www.suzuki.com.br/Content/img/modelos/hayabusa-2024.jpg", cilindradas: "1340cc" },
                { nome: "Suzuki GSX-R1000", ano: 2024, preco: 490, imagem: "https://www.suzuki.com.br/Content/img/modelos/gsxr1000-2024.jpg", cilindradas: "999cc" }
            ],
            triumph: [
                { nome: "Triumph Rocket 3", ano: 2024, preco: 700, imagem: "https://www.triumph.com.br/Content/img/modelos/rocket-3-2024.jpg", cilindradas: "2458cc" },
                { nome: "Triumph Street Triple RS", ano: 2024, preco: 450, imagem: "https://www.triumph.com.br/Content/img/modelos/street-triple-2024.jpg", cilindradas: "765cc" }
            ],
            indian: [
                { nome: "Indian Chief Dark Horse", ano: 2024, preco: 620, imagem: "https://www.indianmotorcycle.com.br/Content/img/modelos/chief-dark-horse-2024.jpg", cilindradas: "1890cc" }
            ],
            aprilia: [
                { nome: "Aprilia RSV4 Factory", ano: 2024, preco: 640, imagem: "https://www.aprilia.com.br/Content/img/modelos/rsv4-2024.jpg", cilindradas: "1099cc" }
            ],
            mvagusta: [
                { nome: "MV Agusta Brutale 1000", ano: 2024, preco: 780, imagem: "https://www.mvagusta.com.br/Content/img/modelos/brutale-2024.jpg", cilindradas: "998cc" }
            ],
            ktm: [
                { nome: "KTM 1290 Super Duke R", ano: 2024, preco: 520, imagem: "https://www.ktm.com.br/Content/img/modelos/1290-superduke-2024.jpg", cilindradas: "1301cc" },
                { nome: "KTM RC 8C", ano: 2024, preco: 680, imagem: "https://www.ktm.com.br/Content/img/modelos/rc8c-2024.jpg", cilindradas: "889cc" }
            ]
        };

        // Função para abrir modal
        function abrirModal(marca) {
            const modal = document.getElementById('myModal');
            const modalTitulo = document.getElementById('modal-titulo');
            const motosContainer = document.getElementById('motos-container');
            const loadingSpinner = document.getElementById('loading-spinner');
            
            // Mostrar modal
            modal.style.display = 'block';
            
            // Atualizar título
            const nomeMarca = marca.charAt(0).toUpperCase() + marca.slice(1);
            modalTitulo.textContent = `Motos ${nomeMarca}`;
            
            // Mostrar loading, esconder container
            loadingSpinner.style.display = 'block';
            motosContainer.classList.add('carros-container-hidden');
            motosContainer.innerHTML = '';
            
            // Simular loading
            setTimeout(() => {
                const motos = motosData[marca] || [];
                
                if (motos.length === 0) {
                    motosContainer.innerHTML = '<p style="text-align: center; padding: 40px;">Nenhuma moto disponível no momento.</p>';
                } else {
                    motos.forEach(moto => {
                        const card = document.createElement('div');
                        card.className = 'carro-card';
                        card.innerHTML = `
                            <img src="${moto.imagem}" alt="${moto.nome}" onerror="this.src='https://via.placeholder.com/300x200?text=Moto'">
                            <div class="carro-info">
                                <h3>${moto.nome}</h3>
                                <p>${moto.cilindradas} | ${moto.ano}</p>
                                <div class="carro-preco">R$ ${moto.preco}/dia</div>
                                <button class="btn-reservar" onclick="alert('Reserva para ${moto.nome} em breve!')">Reservar</button>
                            </div>
                        `;
                        motosContainer.appendChild(card);
                    });
                }
                
                // Esconder loading, mostrar container
                loadingSpinner.style.display = 'none';
                motosContainer.classList.remove('carros-container-hidden');
            }, 500);
        }
        
        function fecharModal() {
            const modal = document.getElementById('myModal');
            modal.style.display = 'none';
        }
        
        // Fechar modal clicando fora
        window.onclick = function(event) {
            const modal = document.getElementById('myModal');
            if (event.target === modal) {
                fecharModal();
            }
        }
        
        // Carrossel
        let currentIndex = 0;
        const slides = document.getElementById('carrosselSlides');
        const totalSlides = document.querySelectorAll('.carrossel-slide').length;
        const slidesPerView = 5;
        
        function updateCarrossel() {
            const slideWidth = document.querySelector('.carrossel-slide')?.offsetWidth + 20 || 220;
            const newTransform = -currentIndex * slideWidth;
            slides.style.transform = `translateX(${newTransform}px)`;
            updateIndicators();
        }
        
        function updateIndicators() {
            const indicators = document.getElementById('indicators');
            indicators.innerHTML = '';
            const total = Math.ceil(totalSlides / slidesPerView);
            for (let i = 0; i < total; i++) {
                const indicator = document.createElement('div');
                indicator.className = 'indicator';
                if (i === currentIndex) indicator.classList.add('active');
                indicator.onclick = () => {
                    currentIndex = i;
                    updateCarrossel();
                };
                indicators.appendChild(indicator);
            }
        }
        
        document.getElementById('prevBtn').onclick = () => {
            if (currentIndex > 0) {
                currentIndex--;
                updateCarrossel();
            }
        };
        
        document.getElementById('nextBtn').onclick = () => {
            const total = Math.ceil(totalSlides / slidesPerView);
            if (currentIndex < total - 1) {
                currentIndex++;
                updateCarrossel();
            }
        };
        
        window.addEventListener('resize', () => updateCarrossel());
        setTimeout(() => updateCarrossel(), 100);
    </script>
</body>
</html>
