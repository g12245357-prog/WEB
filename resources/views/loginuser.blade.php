<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login -MOTOGP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script>

    <style>
        :root {
            --page-bg: #0a0a0a;
            --surface: #121212;
            --surface-soft: #1a1a1a;
            --line: rgba(255, 107, 0, 0.14);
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

        body {
            margin: 0;
            font-family: 'Montserrat', sans-serif;
            background:
                radial-gradient(circle at 14% 6%, rgba(255, 107, 0, 0.14), transparent 32%),
                radial-gradient(circle at 88% 28%, rgba(255, 215, 0, 0.07), transparent 28%),
                linear-gradient(180deg, #0a0a0a 0%, #121212 52%, #07080a 100%);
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
        .btn-login {
            border: 0;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--red), var(--red-dark));
            color: #fff !important;
            font-weight: 800;
            box-shadow: 0 16px 34px rgba(255, 107, 0, 0.26);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .btn-reserva {
            padding: 10px 22px;
        }

        .btn-reserva:hover,
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 22px 44px rgba(255, 107, 0, 0.34);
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
            background: rgba(255, 107, 0, 0.15);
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
            background: rgba(255, 107, 0, 0.12);
            color: #fff;
        }

        .login-page-wrapper {
            min-height: 100vh;
            padding: 132px 16px 86px;
            position: relative;
        }

        .login-page-wrapper::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                linear-gradient(90deg, rgba(5, 6, 8, 0.94) 0%, rgba(5, 6, 8, 0.78) 48%, rgba(5, 6, 8, 0.48) 100%),
                url('{{ asset('images/home/moto-hero-2.jpg') }}') center / cover;
            opacity: 0.52;
            pointer-events: none;
        }

        .login-shell {
            position: relative;
            z-index: 1;
            width: min(1120px, 100%);
            margin: 0 auto;
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(360px, 0.86fr);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            background: rgba(13, 15, 19, 0.82);
            box-shadow: var(--shadow);
            backdrop-filter: blur(18px);
        }

        .login-showcase {
            min-height: 620px;
            padding: 58px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            background:
                linear-gradient(180deg, rgba(12, 12, 12, 0.2), rgba(12, 12, 12, 0.92)),
                url('{{ asset('images/home/moto-hero-1.jpg') }}') center / cover;
        }

        .login-kicker {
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

        .login-kicker::before {
            content: "";
            width: 46px;
            height: 2px;
            background: var(--red);
        }

        .login-showcase h1 {
            max-width: 560px;
            margin: 0 0 18px;
            color: #fff;
            font-size: clamp(2.55rem, 5vw, 4.8rem);
            font-weight: 700;
            line-height: 0.96;
            text-shadow: 0 18px 44px rgba(0, 0, 0, 0.45);
        }

        .login-showcase p {
            max-width: 560px;
            margin: 0 0 26px;
            color: rgba(247, 244, 239, 0.82);
            font-size: 1.02rem;
            line-height: 1.8;
        }

        .login-benefits {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 22px;
        }

        .login-benefits span {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 12px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 999px;
            background: rgba(17, 20, 25, 0.72);
            color: #fff;
            font-size: 0.88rem;
            font-weight: 700;
        }

        .login-benefits i {
            color: var(--red);
        }

        .login-showcase-card {
            display: flex;
            align-items: center;
            gap: 16px;
            max-width: 460px;
            padding: 18px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 8px;
            background: rgba(17, 20, 25, 0.74);
        }

        .login-showcase-card > i {
            width: 54px;
            height: 54px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 54px;
            border-radius: 50%;
            background: rgba(255, 107, 0, 0.12);
            color: var(--red);
            font-size: 1.45rem;
        }

        .login-showcase-card strong,
        .login-showcase-card small {
            display: block;
        }

        .login-showcase-card strong {
            color: #fff;
            font-weight: 800;
        }

        .login-showcase-card small {
            color: var(--muted);
            line-height: 1.55;
        }

        .login-container {
            padding: 48px;
            background: linear-gradient(180deg, rgba(23, 27, 34, 0.94), rgba(13, 15, 19, 0.98));
        }

        .login-header {
            margin-bottom: 32px;
            text-align: center;
        }

        .logo-icon {
            width: 58px;
            height: 58px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            border-radius: 50%;
            background: rgba(255, 107, 0, 0.12);
            color: var(--red);
            font-size: 1.55rem;
        }

        .login-header h2 {
            margin: 0 0 8px;
            color: #fff;
            font-size: clamp(2rem, 4vw, 3rem);
            line-height: 1.05;
        }

        .login-header p {
            margin: 0;
            color: var(--muted);
        }

        .error-message,
        .success-message {
            display: none;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            padding: 13px 14px;
            border-radius: 8px;
            font-size: 0.92rem;
            font-weight: 700;
        }

        .error-message {
            border: 1px solid rgba(255, 70, 70, 0.24);
            background: rgba(255, 70, 70, 0.1);
            color: #ffb2b2;
        }

        .success-message {
            border: 1px solid rgba(37, 211, 102, 0.24);
            background: rgba(37, 211, 102, 0.1);
            color: #a6f4c5;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #fff;
            font-size: 0.9rem;
            font-weight: 800;
        }

        .input-container {
            position: relative;
        }

        .input-container input {
            width: 100%;
            min-height: 54px;
            padding: 14px 48px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 8px;
            outline: 0;
            background: rgba(255, 255, 255, 0.06);
            color: #fff;
            transition: border-color 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
        }

        .input-container input::placeholder {
            color: rgba(184, 184, 184, 0.78);
        }

        .input-container input:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 107, 0, 0.74);
            box-shadow: 0 0 0 4px rgba(255, 107, 0, 0.15);
        }

        .input-icon,
        .toggle-password {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            color: var(--red);
        }

        .input-icon {
            left: 18px;
        }

        .toggle-password {
            right: 18px;
            cursor: pointer;
            color: var(--muted);
            transition: color 0.25s ease;
        }

        .toggle-password:hover {
            color: var(--red);
        }

        .remember-forgot {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin: 8px 0 24px;
            color: var(--muted);
            font-size: 0.9rem;
        }

        .remember {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .remember input {
            width: 16px;
            height: 16px;
            accent-color: var(--red);
        }

        .forgot-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 36px;
            padding: 8px 12px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.06);
            text-decoration: none;
        }

        .forgot-link,
        .register-link a {
            color: var(--red);
            font-weight: 800;
        }

        .forgot-link:hover,
        .register-link a:hover {
            color: var(--amber);
        }

        .btn-login {
            width: 100%;
            min-height: 54px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 22px;
        }

        .register-link {
            margin-top: 24px;
            color: var(--muted);
            text-align: center;
        }

        .register-link button {
            margin-left: 6px;
            padding: 0;
            border: 0;
            background: transparent;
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

            .login-shell {
                grid-template-columns: 1fr;
            }

            .login-showcase {
                min-height: 440px;
                padding: 42px;
            }
        }

        @media (max-width: 767px) {
            .logo-text {
                font-size: 1.35rem;
            }

            .login-page-wrapper {
                padding: 106px 12px 58px;
            }

            .login-showcase,
            .login-container {
                padding: 28px;
            }

            .login-showcase h1 {
                font-size: 2.5rem;
            }

            .remember-forgot {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            .login-showcase,
            .login-container {
                padding: 22px;
            }

            .login-benefits span {
                width: 100%;
            }

            .login-showcase-card {
                align-items: flex-start;
            }
        }
    </style>
</head>
<body class="site-theme">
    <!-- Navbar Premium -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="/home">
                <span class="logo-text">MOTO<span class="logo-highlight">GP</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/home">Início</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/frota">Frota</a>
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
                        <a class="btn btn-reserva" href="/reserva">Reserve Agora</a>
                    </li>
                    <li class="nav-item nav-profile-menu">
                        <div class="dropdown">
                            <a class="profile-trigger dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="profile-trigger-avatar">
                                    <i class="fas fa-user"></i>
                                </span>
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
                                    <a class="dropdown-item" href="/perfil">
                                        <i class="fas fa-user-circle"></i> Perfil
                                    </a>
                                </li>
                                <li id="loginMenuItem">
                                    <a class="dropdown-item" href="/loginn">
                                        <i class="fas fa-right-to-bracket"></i> Login
                                    </a>
                                </li>
                                <li id="registerMenuItem">
                                    <a class="dropdown-item" href="/cadastro">
                                        <i class="fas fa-user-plus"></i> Cadastro
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Login -->
    <div class="login-page-wrapper">
        <div class="login-shell">
            <aside class="login-showcase">
                <span class="login-kicker">Acesso exclusivo</span>
                <h1>Entre na sua garagem premium</h1>
                <p>Gerencie reservas, acompanhe seus dados e escolha sua proxima experiÃªncia WL MOTORS com mais agilidade.</p>

                <div class="login-benefits">
                    <span><i class="fas fa-shield-halved"></i> Conta protegida</span>
                    <span><i class="fas fa-gauge-high"></i> Reservas rapidas</span>
                    <span><i class="fas fa-headset"></i> Suporte premium</span>
                </div>

                <div class="login-showcase-card">
                    <i class="fas fa-motorcycle"></i>
                    <div>
                        <strong>Performance pronta para vocÃª</strong>
                        <small>Frota revisada, atendimento Agi e experiÃªncia premium.</small>
                    </div>
                </div>
            </aside>

        <div class="login-container">
            <div class="login-header">
                <i class="fas fa-crown logo-icon"></i>
                <h2>Bem-vindo de volta</h2>
                <p>Faça login para acessar sua conta</p>
            </div>
            
            <div class="login-body">
                <!-- Mensagens de erro/sucesso -->
                <div class="error-message" id="errorMessage">
                    <i class="fas fa-exclamation-circle"></i> E-mail ou senha incorretos
                </div>
                
                <div class="success-message" id="successMessage">
                    <i class="fas fa-check-circle"></i> Login realizado com sucesso!
                </div>
                
                <form id="loginForm" onsubmit="return false;">
                    <div class="form-group">
                        <label for="email">E-mail</label>
                        <div class="input-container">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" id="email" placeholder="seu@email.com" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="senha">Senha</label>
                        <div class="input-container">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" id="senha" placeholder="Digite sua senha" required>
                            <i class="fas fa-eye toggle-password" id="toggleSenha"></i>
                        </div>
                    </div>
                    
                    <div class="remember-forgot">
                        <label class="remember">
                            <input type="checkbox" id="lembrar"> Lembrar-me
                        </label>
                        <a href="{{ route('esqueci_senha') }}" class="forgot-link">Esqueceu a senha?</a>
                    </div>
                    
                    <button type="button" class="btn-login" id="meu">
                        <i class="fas fa-sign-in-alt btn-login-icon"></i> Entrar
                    </button>
                    
                    <div class="register-link">
                        Não tem uma conta?<button> <a href="/cadastrouser">Cadastre-se aqui</a></button>
                    </div>
                </form>
            </div>
        </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 footer-col">
                    <h4>WL MOTORS</h4>
                    <p>Especialistas em aluguel de veículos de luxo, oferecendo uma experiência premium e personalizada para clientes exigentes.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 footer-col">
                    <h5>Links Rápidos</h5>
                    <ul>
                        <li><a href="/home">Início</a></li>
                        <li><a href="/frota">Frota</a></li>
                        <li><a href="/servicos">Serviços</a></li>
                        <li><a href="/sobre">Sobre</a></li>
                        <li><a href="/contato">Contato</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 footer-col">
                    <h5>Contato</h5>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> Av. Faria Lima, 1500 - São Paulo</li>
                        <li><i class="fas fa-phone"></i> (11) 3000-4000</li>
                        <li><i class="fas fa-envelope"></i> contato@wlmotors.com.br</li>
                    </ul>
                </div>
                <div class="col-lg-3 footer-col">
                    <h5>Horário de Funcionamento</h5>
                    <ul>
                        <li>Segunda a Sexta: 8h às 20h</li>
                        <li>Sábado: 9h às 18h</li>
                        <li>Domingo: 10h às 16h</li>
                        <li>Atendimento 24h para emergências</li>
                    </ul>
                </div>
            </div>
            <hr>
            <div class="footer-bottom">
                <p>&copy; 2024 WL MOTORS. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Botão do WhatsApp -->
    <a href="https://wa.me/5511999999999?text=Olá,%20gostaria%20de%20saber%20mais%20sobre%20aluguel%20de%20carros%20de%20luxo" class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>
    @vite('resources/js/loginuser.js')
</body>
</html>
