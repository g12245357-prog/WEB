<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - MOTOGP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    @vite('resources/css/cadastrouser.css')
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
                                    <small>Minha conta</small>
                                    <strong>Cadastro</strong>
                                </span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end profile-dropdown-menu">
                                <li class="profile-dropdown-header">
                                    <span class="profile-dropdown-title">Acesso rápido</span>
                                    <span class="profile-dropdown-subtitle">Gerencie sua conta</span>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="/perfil">
                                        <i class="fas fa-user-circle"></i> Perfil
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('loginn') }}">
                                        <i class="fas fa-right-to-bracket"></i> Login
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item active" href="{{ route('cadastro') }}">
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

    <main class="register-page-wrapper">
        <div class="register-shell">
            <aside class="register-showcase">
                <span class="register-kicker">Nova conta</span>
                <h1>Comece sua experiência premium</h1>
                <p>Cadastre seus dados para reservar motos, acompanhar seu perfil e acessar benefícios exclusivos da MotoGP.</p>

                <div class="register-benefits">
                    <span><i class="fas fa-bolt"></i> Cadastro rápido</span>
                    <span><i class="fas fa-motorcycle"></i> Frota premium</span>
                    <span><i class="fas fa-shield-halved"></i> Dados protegidos</span>
                </div>

                <div class="register-showcase-card">
                    <i class="fas fa-road"></i>
                    <div>
                        <strong>Sua próxima reserva começa aqui</strong>
                        <small>Preencha o cadastro e entre com sua conta para continuar.</small>
                    </div>
                </div>
            </aside>

            <section class="register-container">
                <div class="register-header">
                    <i class="fas fa-user-plus logo-icon"></i>
                    <h2>Crie sua conta</h2>
                    <p>Informe seus dados para acessar a área do cliente</p>
                </div>

                <form class="register-form" id="cadastroForm" onsubmit="return false;">
                    <div class="form-group full-width">
                        <label for="nome" class="required">Nome completo</label>
                        <div class="input-container">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text" id="nome" placeholder="Digite seu nome completo">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email" class="required">E-mail</label>
                        <div class="input-container">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" id="email" placeholder="seu@email.com">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="senha" class="required">Senha</label>
                        <div class="input-container">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" id="senha" placeholder="Mínimo 6 caracteres">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="telefone">Telefone</label>
                        <div class="input-container">
                            <i class="fas fa-phone input-icon"></i>
                            <input type="text" id="telefone" placeholder="(11) 99999-9999">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="nascimento">Data de nascimento</label>
                        <div class="input-container">
                            <i class="fas fa-calendar input-icon"></i>
                            <input type="date" id="nascimento">
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label for="genero">Gênero</label>
                        <div class="input-container">
                            <i class="fas fa-venus-mars input-icon"></i>
                            <select id="genero">
                                <option value="">Selecione...</option>
                                <option value="masculino">Masculino</option>
                                <option value="feminino">Feminino</option>
                            </select>
                        </div>
                    </div>

                    <button type="button" class="btn-submit" id="meu">
                        <i class="fas fa-save btn-icon"></i> Cadastrar
                    </button>

                    <div class="login-link">
                        Já tem uma conta? <a href="{{ route('loginn') }}">Entrar agora</a>
                    </div>
                </form>
            </section>
        </div>
    </main>

    @vite('resources/js/cadastrouser.js')
</body>
</html>
