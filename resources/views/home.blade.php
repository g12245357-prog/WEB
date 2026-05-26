<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MotoGP Racing - Aluguel de Motos de Alta Performance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --page-bg: #0a0a0a;
            --surface: #121212;
            --surface-soft: #1a1a1a;
            --line: rgba(255, 107, 0, 0.12);
            --text: #f5f5f5;
            --muted: #b8b8b8;
            --red: #FF6B00;
            --red-dark: #E85A00;
            --amber: #FFD700;
            --green: #25d366;
            --shadow: 0 24px 70px rgba(0, 0, 0, 0.42);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 88px;
        }

        body {
            margin: 0;
            font-family: 'Montserrat', sans-serif;
            background:
                radial-gradient(circle at 15% 0%, rgba(255, 107, 0, 0.12), transparent 32%),
                radial-gradient(circle at 92% 34%, rgba(255, 173, 0, 0.06), transparent 26%),
                linear-gradient(180deg, #0a0a0a 0%, #121212 52%, #0a0a0a 100%);
            color: var(--text);
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        h1,
        h2,
        h3,
        h4,
        h5 {
            font-family: 'Playfair Display', serif;
            letter-spacing: 0;
        }

        .navbar {
            background: rgba(10, 10, 10, 0.92);
            border-bottom: 2px solid rgba(255, 107, 0, 0.15);
            backdrop-filter: blur(18px);
            padding: 14px 0;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.24);
        }

        .logo-text {
            color: #fff;
            font-family: 'Playfair Display', serif;
            font-size: 1.85rem;
            font-weight: 700;
            letter-spacing: 0.12em;
        }

        .logo-highlight,
        .nav-link:hover,
        .nav-link.active {
            color: var(--red) !important;
        }

        .nav-link {
            position: relative;
            color: rgba(247, 244, 239, 0.82) !important;
            font-weight: 600;
            margin: 0 6px;
            padding-inline: 10px !important;
        }

        .nav-link::after {
            content: "";
            position: absolute;
            left: 10px;
            right: 10px;
            bottom: 3px;
            height: 2px;
            background: var(--red);
            transform: scaleX(0);
            transition: transform 0.25s ease;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            transform: scaleX(1);
        }

        .btn-reserva,
        .btn-carousel,
        .btn-reserva-form {
            border: 0;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--red), var(--red-dark));
            color: #fff !important;
            font-weight: 800;
            box-shadow: 0 16px 34px rgba(230, 57, 70, 0.26);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .btn-reserva {
            padding: 10px 22px;
        }

        .btn-carousel,
        .btn-reserva-form {
            padding: 13px 28px;
        }

        .btn-reserva:hover,
        .btn-carousel:hover,
        .btn-reserva-form:hover {
            transform: translateY(-3px);
            box-shadow: 0 22px 44px rgba(230, 57, 70, 0.34);
        }

        .nav-profile-menu {
            margin-left: 12px;
        }

        .profile-trigger {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            padding: 8px 14px 8px 9px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.06);
            color: #fff;
            transition: transform 0.25s ease, background 0.25s ease;
        }

        .profile-trigger:hover,
        .profile-trigger:focus {
            color: #fff;
            background: rgba(230, 57, 70, 0.15);
            transform: translateY(-2px);
        }

        .profile-trigger-avatar {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--red), var(--red-dark));
        }

        .profile-trigger-text {
            display: flex;
            flex-direction: column;
            line-height: 1.05;
            text-align: left;
        }

        .profile-trigger-text small {
            color: var(--muted);
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .profile-trigger-text strong {
            color: #fff;
            font-size: 0.92rem;
        }

        .profile-dropdown-menu {
            min-width: 250px;
            padding: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            background: rgba(17, 20, 25, 0.98);
            box-shadow: var(--shadow);
        }

        .profile-dropdown-header {
            display: flex;
            flex-direction: column;
            padding: 10px 12px 12px;
            margin-bottom: 6px;
            border-bottom: 1px solid var(--line);
        }

        .profile-dropdown-title {
            color: #fff;
            font-weight: 800;
        }

        .profile-dropdown-subtitle {
            color: var(--muted);
            font-size: 0.82rem;
        }

        .profile-dropdown-menu .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 12px;
            border-radius: 10px;
            color: var(--text);
        }

        .profile-dropdown-menu .dropdown-item i {
            width: 18px;
            color: var(--red);
        }

        .profile-dropdown-menu .dropdown-item:hover {
            background: rgba(230, 57, 70, 0.12);
            color: #fff;
        }

        .hero {
            position: relative;
        }

        .carousel-image {
            min-height: 720px;
            height: 100vh;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            position: relative;
        }

        .carousel-image::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(90deg, rgba(5, 6, 8, 0.92) 0%, rgba(5, 6, 8, 0.68) 45%, rgba(5, 6, 8, 0.18) 100%),
                linear-gradient(0deg, rgba(7, 8, 10, 0.96) 0%, transparent 34%);
        }

        .carro1 { background-image: url('{{ asset('images/home/moto-hero-1.jpg') }}'); }
        .carro2 { background-image: url('{{ asset('images/home/moto-hero-2.jpg') }}'); }
        .carro3 { background-image: url('{{ asset('images/home/moto-hero-3.jpg') }}'); }

        .carousel-caption {
            left: 9%;
            right: auto;
            bottom: 23%;
            max-width: min(720px, 84vw);
            text-align: left;
            padding: 0;
        }

        .hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            color: #fff;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }

        .hero-kicker::before {
            content: "";
            width: 46px;
            height: 2px;
            background: var(--red);
        }

        .carousel-caption h1,
        .carousel-caption h2 {
            margin: 0 0 22px;
            color: #fff;
            font-size: clamp(3rem, 7vw, 6.4rem);
            font-weight: 700;
            line-height: 0.92;
            text-shadow: 0 18px 44px rgba(0, 0, 0, 0.45);
        }

        .carousel-caption p {
            max-width: 590px;
            margin-bottom: 30px;
            color: rgba(247, 244, 239, 0.82);
            font-size: clamp(1rem, 1.5vw, 1.22rem);
            line-height: 1.8;
        }

        .hero-actions {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .btn-ghost {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 22px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 999px;
            color: #fff;
            font-weight: 800;
            transition: background 0.25s ease, transform 0.25s ease;
        }

        .btn-ghost:hover {
            background: rgba(255, 255, 255, 0.09);
            color: #fff;
            transform: translateY(-3px);
        }

        .hero-stats {
            position: absolute;
            left: 50%;
            bottom: 44px;
            z-index: 3;
            width: min(1080px, calc(100% - 32px));
            transform: translateX(-50%);
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            border: 1px solid rgba(255, 255, 255, 0.11);
            border-radius: 8px;
            background: rgba(17, 20, 25, 0.72);
            backdrop-filter: blur(16px);
            box-shadow: 0 20px 52px rgba(0, 0, 0, 0.3);
        }

        .hero-stat {
            padding: 18px 24px;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }

        .hero-stat:last-child {
            border-right: 0;
        }

        .hero-stat strong {
            display: block;
            color: #fff;
            font-size: 1.45rem;
            font-weight: 800;
        }

        .hero-stat span {
            color: var(--muted);
            font-size: 0.88rem;
        }

        .carousel-indicators {
            bottom: 178px;
            justify-content: flex-start;
            left: 9%;
            margin: 0;
        }

        .carousel-indicators button {
            width: 34px;
            height: 4px;
            border-radius: 999px;
            background-color: rgba(255, 255, 255, 0.52);
        }

        .carousel-indicators .active {
            background-color: var(--red);
        }

        .carousel-control-prev,
        .carousel-control-next {
            width: 7%;
        }

        .section-band {
            padding: 96px 0;
        }

        .destaque {
            background: linear-gradient(180deg, #0a0a0a 0%, #131313 100%);
        }

        .frota {
            background:
                radial-gradient(circle at 88% 12%, rgba(230, 57, 70, 0.1), transparent 28%),
                linear-gradient(180deg, #101318 0%, #08090b 100%);
        }

        .reserva {
            background: linear-gradient(180deg, #08090b 0%, #101116 100%);
        }

        .section-title {
            max-width: 760px;
            margin: 0 auto 48px;
            text-align: center;
        }

        .section-title .eyebrow {
            color: var(--red);
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.16em;
            text-transform: uppercase;
        }

        .section-title h2 {
            margin: 10px 0 14px;
            color: #fff;
            font-size: clamp(2.2rem, 4vw, 3.6rem);
            line-height: 1.02;
        }

        .section-title p {
            margin: 0;
            color: var(--muted);
            font-size: 1.04rem;
            line-height: 1.8;
        }

        .benefit-grid {
            row-gap: 24px;
        }

        .destaque-item,
        .car-card,
        .reserva-box,
        .reserva-form {
            border: 1px solid var(--line);
            border-radius: 8px;
            background: linear-gradient(180deg, rgba(23, 27, 34, 0.92), rgba(13, 15, 19, 0.96));
            box-shadow: 0 22px 54px rgba(0, 0, 0, 0.25);
        }

        .destaque-item {
            height: 100%;
            padding: 34px 30px;
            transition: transform 0.25s ease, border-color 0.25s ease;
        }

        .destaque-item:hover {
            transform: translateY(-8px);
            border-color: rgba(230, 57, 70, 0.42);
        }

        .destaque-icon {
            width: 58px;
            height: 58px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 22px;
            border-radius: 50%;
            background: rgba(230, 57, 70, 0.12);
            color: var(--red);
            font-size: 1.55rem;
        }

        .destaque-item h4 {
            color: #fff;
            font-size: 1.35rem;
            margin-bottom: 12px;
        }

        .destaque-item p {
            margin: 0;
            color: var(--muted);
            line-height: 1.7;
        }

        .car-card {
            height: 100%;
            overflow: hidden;
            transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
        }

        .car-card:hover {
            transform: translateY(-10px);
            border-color: rgba(230, 57, 70, 0.4);
            box-shadow: 0 30px 70px rgba(230, 57, 70, 0.16);
        }

        .car-img {
            min-height: 250px;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .car-img::after {
            content: "";
            position: absolute;
            inset: auto 0 0;
            height: 62%;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.82), transparent);
        }

        .img1 { background-image: url('{{ asset('images/home/moto-hero-1.jpg') }}'); }
        .img2 { background-image: url('{{ asset('images/home/moto-hero-2.jpg') }}'); }
        .img3 { background-image: url('{{ asset('images/home/moto-hero-3.jpg') }}'); }

        .car-info {
            padding: 26px;
        }

        .car-info h4 {
            color: #fff;
            font-size: 1.38rem;
            margin-bottom: 16px;
        }

        .car-details {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .car-details span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.04);
            color: rgba(247, 244, 239, 0.82);
            font-size: 0.78rem;
            font-weight: 700;
        }

        .car-details i {
            color: var(--red);
        }

        .car-info p {
            min-height: 76px;
            margin-bottom: 22px;
            color: var(--muted);
            font-size: 0.95rem;
            line-height: 1.7;
        }

        .car-price {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .price {
            color: #fff;
            font-size: 1.65rem;
            font-weight: 800;
        }

        .price span {
            color: var(--muted);
            font-size: 0.9rem;
            font-weight: 600;
        }

        .btn-reserve,
        .btn-ver-mais {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(230, 57, 70, 0.7);
            border-radius: 999px;
            color: #fff;
            font-weight: 800;
            transition: background 0.25s ease, transform 0.25s ease, border-color 0.25s ease;
        }

        .btn-reserve {
            min-width: 112px;
            padding: 9px 18px;
        }

        .btn-ver-mais {
            padding: 13px 28px;
        }

        .btn-reserve:hover,
        .btn-ver-mais:hover {
            background: var(--red);
            border-color: var(--red);
            color: #fff;
            transform: translateY(-3px);
        }

        .reserva-box {
            padding: 44px;
            position: relative;
            overflow: hidden;
        }

        .reserva-box::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(90deg, rgba(17, 20, 25, 0.96), rgba(17, 20, 25, 0.82)),
                url('{{ asset('images/home/moto-hero-3.jpg') }}') center / cover;
            opacity: 0.34;
        }

        .reserva-box > .row {
            position: relative;
            z-index: 1;
        }

        .reserva-box h2 {
            color: #fff;
            font-size: clamp(2rem, 3.6vw, 3.3rem);
            line-height: 1.04;
            margin-bottom: 18px;
        }

        .reserva-box p {
            color: var(--muted);
            line-height: 1.8;
            margin-bottom: 24px;
        }

        .destaque-reserva {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 14px;
            color: rgba(247, 244, 239, 0.9);
            font-weight: 600;
        }

        .destaque-reserva i {
            color: var(--red);
        }

        .reserva-form {
            padding: 28px;
            background: rgba(7, 8, 10, 0.76);
            backdrop-filter: blur(14px);
        }

        .reserva-form label {
            color: rgba(247, 244, 239, 0.88);
            font-weight: 700;
            margin-bottom: 8px;
        }

        .reserva-form .form-control,
        .reserva-form .form-select {
            min-height: 48px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.06);
            color: #fff;
        }

        .reserva-form .form-control::placeholder {
            color: rgba(255, 255, 255, 0.42);
        }

        .reserva-form .form-control:focus,
        .reserva-form .form-select:focus {
            background-color: rgba(255, 255, 255, 0.08);
            border-color: rgba(230, 57, 70, 0.74);
            box-shadow: 0 0 0 4px rgba(230, 57, 70, 0.15);
            color: #fff;
        }

        .reserva-form .form-select option {
            color: #111;
        }

        footer {
            padding: 72px 0 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            background: #07080a;
        }

        .footer-col {
            margin-bottom: 28px;
        }

        .footer-col h4,
        .footer-col h5 {
            color: #fff;
            margin-bottom: 18px;
        }

        .footer-col p,
        .footer-col li,
        .footer-col a {
            color: var(--muted);
            line-height: 1.75;
        }

        .footer-col ul {
            padding: 0;
            margin: 0;
            list-style: none;
        }

        .footer-col li {
            margin-bottom: 10px;
        }

        .footer-col i {
            width: 22px;
            margin-right: 8px;
            color: var(--red);
        }

        .footer-col a:hover {
            color: var(--red);
        }

        .social-icons {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }

        .social-icons a {
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            transition: transform 0.25s ease, background 0.25s ease;
        }

        .social-icons a:hover {
            background: var(--red);
            color: #fff;
            transform: translateY(-4px);
        }

        footer hr {
            border-color: rgba(255, 255, 255, 0.12);
            margin: 22px 0;
        }

        .footer-bottom p {
            margin: 0;
            color: rgba(185, 178, 170, 0.82);
            font-size: 0.92rem;
            text-align: center;
        }

        .whatsapp-float {
            position: fixed;
            right: 26px;
            bottom: 26px;
            z-index: 1000;
            width: 58px;
            height: 58px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--green);
            color: #fff;
            font-size: 1.9rem;
            box-shadow: 0 16px 36px rgba(37, 211, 102, 0.34);
            transition: transform 0.25s ease;
        }

        .whatsapp-float:hover {
            color: #fff;
            transform: translateY(-4px) scale(1.04);
        }

        @media (max-width: 991px) {
            .navbar-collapse {
                margin-top: 14px;
                padding: 16px;
                border: 1px solid rgba(255, 255, 255, 0.08);
                border-radius: 8px;
                background: rgba(7, 8, 10, 0.97);
            }

            .nav-profile-menu {
                margin-left: 0;
                margin-top: 12px;
            }

            .profile-trigger {
                width: 100%;
                justify-content: space-between;
            }

            .carousel-caption {
                left: 6%;
                bottom: 27%;
            }

            .hero-stats {
                grid-template-columns: 1fr;
                bottom: 28px;
            }

            .hero-stat {
                padding: 13px 18px;
                border-right: 0;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }

            .hero-stat:last-child {
                border-bottom: 0;
            }

            .carousel-indicators {
                display: none;
            }

            .reserva-box {
                padding: 30px;
            }

            .reserva-form {
                margin-top: 28px;
            }
        }

        @media (max-width: 767px) {
            .logo-text {
                font-size: 1.35rem;
            }

            .carousel-image {
                min-height: 760px;
                height: 94vh;
            }

            .carousel-caption {
                left: 22px;
                right: 22px;
                bottom: 34%;
                max-width: none;
            }

            .hero-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .btn-carousel,
            .btn-ghost {
                justify-content: center;
                width: 100%;
            }

            .section-band {
                padding: 68px 0;
            }

            .car-info p {
                min-height: auto;
            }

            .car-price {
                align-items: stretch;
                flex-direction: column;
            }

            .btn-reserve {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .carousel-caption h1,
            .carousel-caption h2 {
                font-size: 2.65rem;
            }

            .hero-stat strong {
                font-size: 1.2rem;
            }

            .reserva-box {
                padding: 22px;
            }

            .reserva-form {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="/home">
                <span class="logo-text">MOTO<span class="logo-highlight">GP</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Abrir menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link active" href="/home">Início</a></li>
                    <li class="nav-item"><a class="nav-link" href="/frota">Frota</a></li>
                    <li class="nav-item"><a class="nav-link" href="/servicos">Serviços</a></li>
                    <li class="nav-item"><a class="nav-link" href="/sobre">Sobre</a></li>
                    <li class="nav-item"><a class="nav-link" href="/contato">Contato</a></li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-reserva" href="/formulario">Alugue Agora</a>
                    </li>
                    <li class="nav-item nav-profile-menu">
                        <div class="dropdown">
                            <a class="profile-trigger dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="profile-trigger-avatar"><i class="fas fa-user"></i></span>
                                <span class="profile-trigger-text">
                                    <small id="profileTriggerLabel">Minha conta</small>
                                    <strong id="profileTriggerName">Perfil</strong>
                                </span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end profile-dropdown-menu">
                                <li class="profile-dropdown-header">
                                    <span class="profile-dropdown-title">Acesso rápido</span>
                                    <span class="profile-dropdown-subtitle">Gerencie sua conta</span>
                                </li>
                                <li id="profileMenuItem">
                                    <a class="dropdown-item" href="/perfil"><i class="fas fa-user-circle"></i> Perfil</a>
                                </li>
                                <li id="loginMenuItem">
                                    <a class="dropdown-item" href="/loginn"><i class="fas fa-right-to-bracket"></i> Login</a>
                                </li>
                                <li id="registerMenuItem">
                                    <a class="dropdown-item" href="/cadastro"><i class="fas fa-user-plus"></i> Cadastro</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="inicio" class="hero">
        <div id="carouselLuxury" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselLuxury" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselLuxury" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselLuxury" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="carousel-image carro1"></div>
                    <div class="carousel-caption">
                        <span class="hero-kicker">Superbikes sob demanda</span>
                        <h1>Experiência MotoGP</h1>
                        <p>Alugue motos de alta performance com preparação impecável, atendimento premium e a liberdade de escolher sua próxima rota.</p>
                        <div class="hero-actions">
                            <a href="/frota" class="btn btn-carousel">Ver Frota</a>
                            <a href="/formulario" class="btn-ghost"><i class="fas fa-calendar-check"></i> Reservar hoje</a>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="carousel-image carro2"></div>
                    <div class="carousel-caption">
                        <span class="hero-kicker">Potência com controle</span>
                        <h2>Performance Radical</h2>
                        <p>Modelos selecionados, revisão constante e equipamentos inclusos para você acelerar com confiança desde a retirada.</p>
                        <div class="hero-actions">
                            <a href="/frota" class="btn btn-carousel">Escolher modelo</a>
                            <a href="/servicos" class="btn-ghost"><i class="fas fa-screwdriver-wrench"></i> Ver serviços</a>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="carousel-image carro3"></div>
                    <div class="carousel-caption">
                        <span class="hero-kicker">Da rua para a emoção</span>
                        <h2>Velocidade e Estilo</h2>
                        <p>Uma frota pronta para viagens, eventos e experiências especiais, com suporte para cada detalhe da sua jornada.</p>
                        <div class="hero-actions">
                            <a href="/formulario" class="btn btn-carousel">Alugar Agora</a>
                            <a href="/contato" class="btn-ghost"><i class="fas fa-headset"></i> Falar com a equipe</a>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselLuxury" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Anterior</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselLuxury" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Próximo</span>
            </button>
        </div>

        <div class="hero-stats">
            <div class="hero-stat">
                <strong>12+ modelos</strong>
                <span>Superbikes revisadas para aluguel premium</span>
            </div>
            <div class="hero-stat">
                <strong>24h suporte</strong>
                <span>Equipe disponível antes, durante e após a retirada</span>
            </div>
            <div class="hero-stat">
                <strong>Km livre</strong>
                <span>Planos flexíveis para viagens e experiências</span>
            </div>
        </div>
    </section>

    <section class="destaque section-band">
        <div class="container">
            <div class="section-title">
                <span class="eyebrow">Por que escolher</span>
                <h2>Aluguel premium, sem complicação</h2>
                <p>Da escolha do modelo à devolução, cada etapa foi pensada para quem quer performance, segurança e um atendimento realmente cuidadoso.</p>
            </div>
            <div class="row benefit-grid">
                <div class="col-md-4">
                    <div class="destaque-item">
                        <span class="destaque-icon"><i class="fas fa-helmet-safety"></i></span>
                        <h4>Segurança Total</h4>
                        <p>Equipamentos de proteção inclusos e motos com manutenção preventiva sempre em dia.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="destaque-item">
                        <span class="destaque-icon"><i class="fas fa-motorcycle"></i></span>
                        <h4>Serviço Premium</h4>
                        <p>Entrega e retirada no local combinado, com orientação completa antes da pilotagem.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="destaque-item">
                        <span class="destaque-icon"><i class="fas fa-trophy"></i></span>
                        <h4>Experiência Garantida</h4>
                        <p>Modelos selecionados para quem busca potência, presença e conforto em cada quilômetro.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="frota" class="frota section-band">
        <div class="container">
            <div class="section-title">
                <span class="eyebrow">Frota exclusiva</span>
                <h2>Superbikes prontas para acelerar</h2>
                <p>Escolha entre motos icônicas com desempenho de pista, eletrônica avançada e visual que não passa despercebido.</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="car-card">
                        <div class="car-img img1"></div>
                        <div class="car-info">
                            <h4>Ducati Panigale V4</h4>
                            <div class="car-details">
                                <span><i class="fas fa-gauge-high"></i> 214 HP</span>
                                <span><i class="fas fa-bolt"></i> 2.9s 0-100</span>
                                <span><i class="fas fa-road"></i> Pista</span>
                            </div>
                            <p>A superbike italiana com design agressivo, resposta imediata e presença de máquina de competição.</p>
                            <div class="car-price">
                                <span class="price">R$ 1.800<span>/dia</span></span>
                                <a href="/formulario" class="btn btn-reserve">Alugar</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="car-card">
                        <div class="car-img img2"></div>
                        <div class="car-info">
                            <h4>BMW S1000RR</h4>
                            <div class="car-details">
                                <span><i class="fas fa-gauge-high"></i> 205 HP</span>
                                <span><i class="fas fa-bolt"></i> 3.1s 0-100</span>
                                <span><i class="fas fa-microchip"></i> Tech</span>
                            </div>
                            <p>A esportiva alemã que une eletrônica refinada, estabilidade e aceleração brutal com muita precisão.</p>
                            <div class="car-price">
                                <span class="price">R$ 1.500<span>/dia</span></span>
                                <a href="/formulario" class="btn btn-reserve">Alugar</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mx-md-auto mx-lg-0">
                    <div class="car-card">
                        <div class="car-img img3"></div>
                        <div class="car-info">
                            <h4>Yamaha R1M</h4>
                            <div class="car-details">
                                <span><i class="fas fa-gauge-high"></i> 200 HP</span>
                                <span><i class="fas fa-bolt"></i> 3.0s 0-100</span>
                                <span><i class="fas fa-wind"></i> Aero</span>
                            </div>
                            <p>Ícone japonês das pistas, com comportamento afiado e visual aerodinâmico para experiências intensas.</p>
                            <div class="car-price">
                                <span class="price">R$ 1.400<span>/dia</span></span>
                                <a href="/formulario" class="btn btn-reserve">Alugar</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <a href="/frota" class="btn btn-ver-mais">Ver Todos os Modelos</a>
            </div>
        </div>
    </section>

    <section id="reserva" class="reserva section-band">
        <div class="container">
            <div class="reserva-box">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <span class="hero-kicker">Reserva rápida</span>
                        <h2>Garanta sua moto de alta performance</h2>
                        <p>Preencha seus dados e nossa equipe entra em contato para confirmar disponibilidade, horários e detalhes da retirada.</p>
                        <div class="destaque-reserva">
                            <i class="fas fa-check-circle"></i>
                            <span>Cancelamento gratuito até 48h antes da retirada</span>
                        </div>
                        <div class="destaque-reserva">
                            <i class="fas fa-check-circle"></i>
                            <span>Km ilimitado em todos os aluguéis</span>
                        </div>
                        <div class="destaque-reserva">
                            <i class="fas fa-check-circle"></i>
                            <span>Equipamentos de proteção inclusos</span>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <form class="reserva-form" action="/enviar-reserva" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="carro" class="form-label">Modelo da Moto</label>
                                <select class="form-select" id="carro" name="carro" required>
                                    <option value="" selected disabled>Selecione um modelo</option>
                                    <option value="Ducati Panigale V4">Ducati Panigale V4</option>
                                    <option value="BMW S1000RR">BMW S1000RR</option>
                                    <option value="Yamaha R1M">Yamaha R1M</option>
                                    <option value="Honda CBR1000RR-R">Honda CBR1000RR-R</option>
                                    <option value="Kawasaki Ninja H2">Kawasaki Ninja H2</option>
                                </select>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <label for="data-retirada" class="form-label">Data de Retirada</label>
                                    <input type="date" class="form-control" id="data-retirada" name="data_retirada" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="data-devolucao" class="form-label">Data de Devolução</label>
                                    <input type="date" class="form-control" id="data-devolucao" name="data_devolucao" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="nome" class="form-label">Nome Completo</label>
                                <input type="text" class="form-control" id="nome" name="nome" placeholder="Seu nome" required>
                            </div>
                            <div class="mb-4">
                                <label for="telefone" class="form-label">Telefone</label>
                                <input type="tel" class="form-control" id="telefone" name="telefone" placeholder="(11) 99999-9999" required>
                            </div>
                            <button type="submit" class="btn btn-reserva-form">Solicitar Aluguel</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 footer-col">
                    <h4>MotoGP Racing</h4>
                    <p>Especialistas em aluguel de motos de alta performance, oferecendo uma experiência premium e personalizada para pilotos exigentes.</p>
                    <div class="social-icons">
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 footer-col">
                    <h5>Links Rápidos</h5>
                    <ul>
                        <li><a href="/home">Início</a></li>
                        <li><a href="/frota">Frota</a></li>
                        <li><a href="/servicos">Serviços</a></li>
                        <li><a href="/sobre">Sobre</a></li>
                        <li><a href="/contato">Contato</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4 footer-col">
                    <h5>Contato</h5>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> Av. Faria Lima, 1500 - São Paulo</li>
                        <li><i class="fas fa-phone"></i> (11) 3000-4000</li>
                        <li><i class="fas fa-envelope"></i> contato@motogpracing.com.br</li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4 footer-col">
                    <h5>Horário</h5>
                    <ul>
                        <li>Segunda a sexta: 8h às 20h</li>
                        <li>Sábado: 9h às 18h</li>
                        <li>Domingo: 10h às 16h</li>
                        <li>Atendimento 24h para emergências</li>
                    </ul>
                </div>
            </div>
            <hr>
            <div class="footer-bottom">
                <p>&copy; 2026 MotoGP Racing. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>

    <a href="https://wa.me/5511999999999?text=Ol%C3%A1,%20gostaria%20de%20saber%20mais%20sobre%20aluguel%20de%20motos%20de%20alta%20performance" class="whatsapp-float" target="_blank" rel="noopener" aria-label="Falar pelo WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="{{ asset('js/home.js') }}"></script>
</body>
</html>
