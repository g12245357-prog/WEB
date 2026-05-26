<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Perfil - MotoGP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&family=Orbitron:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: #0a0a0a;
            color: #f0f0f0;
            overflow-x: hidden;
        }

        /* Navbar MotoGP Style */
        .navbar {
            background-color: rgba(10, 10, 10, 0.95);
            padding: 20px 0;
            transition: all 0.3s ease;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
            z-index: 1030;
        }

        .navbar.scrolled {
            padding: 15px 0;
            background-color: rgba(10, 10, 10, 0.98);
        }

        .navbar-brand .logo-text {
            font-size: 1.8rem;
            font-weight: 700;
            letter-spacing: 1px;
            color: #fff;
            font-family: 'Orbitron', monospace;
        }

        .navbar-brand .logo-highlight {
            color: #e10600;
        }

        .nav-link {
            color: #f0f0f0 !important;
            font-weight: 500;
            margin: 0 10px;
            transition: color 0.3s;
        }

        .nav-link:hover {
            color: #e10600 !important;
        }

        .nav-link.active {
            color: #e10600 !important;
            font-weight: 600;
        }

        .btn-reserva {
            background: linear-gradient(135deg, #e10600, #b80500);
            color: #fff;
            border: none;
            padding: 10px 25px;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-reserva:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(225, 6, 0, 0.3);
            color: #fff;
        }

        .nav-profile-menu {
            margin-left: 16px;
        }

        .profile-trigger {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 8px 14px 8px 10px;
            border-radius: 999px;
            border: 1px solid rgba(225, 6, 0, 0.22);
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.08), rgba(225, 6, 0, 0.08));
            color: #f5f5f5;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .profile-trigger:hover {
            color: #fff;
            transform: translateY(-2px);
            border-color: rgba(225, 6, 0, 0.45);
        }

        .profile-trigger-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #e10600, #b80500);
            color: #fff;
            font-size: 1rem;
        }

        .profile-trigger-text {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
            text-align: left;
        }

        .profile-trigger-text small {
            color: #bdbdbd;
            font-size: 0.7rem;
        }

        .profile-trigger-text strong {
            color: #fff;
            font-size: 0.95rem;
            font-weight: 600;
        }

        .profile-dropdown-menu {
            min-width: 240px;
            padding: 10px;
            border-radius: 18px;
            border: 1px solid rgba(225, 6, 0, 0.16);
            background: rgba(19, 19, 19, 0.96);
        }

        .profile-dropdown-header {
            padding: 10px 12px 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .profile-dropdown-title {
            color: #fff;
            font-weight: 600;
        }

        .profile-dropdown-subtitle {
            color: #9b9b9b;
            font-size: 0.82rem;
        }

        .profile-dropdown-menu .dropdown-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 12px;
            border-radius: 12px;
            color: #e5e5e5;
        }

        .profile-dropdown-menu .dropdown-item i {
            width: 18px;
            color: #e10600;
        }

        .profile-dropdown-menu .dropdown-item:hover {
            background: rgba(225, 6, 0, 0.12);
            color: #fff;
        }

        /* Main Content */
        main {
            padding: 120px 0 80px;
            min-height: 100vh;
            background: linear-gradient(135deg, #0a0a0a 0%, #141414 100%);
        }

        .edit-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .edit-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .edit-header h2 {
            font-size: 2rem;
            font-weight: 700;
            color: #fff;
            margin: 0;
        }

        .edit-header h2 i {
            color: #e10600;
            margin-right: 12px;
        }

        .back-link {
            color: #e10600;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }

        .back-link:hover {
            color: #ff4d4d;
            transform: translateX(-5px);
            display: inline-block;
        }

        .edit-body {
            background: rgba(20, 20, 20, 0.95);
            border-radius: 20px;
            padding: 40px;
            border: 1px solid rgba(225, 6, 0, 0.2);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.4);
        }

        /* Avatar Section */
        .avatar-section {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 1px solid rgba(225, 6, 0, 0.2);
        }

        .avatar-preview {
            position: relative;
            display: inline-block;
        }

        .avatar-image {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, #e10600, #b80500);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: #fff;
            border: 3px solid #e10600;
        }

        .avatar-upload-btn {
            position: absolute;
            bottom: 5px;
            right: 5px;
            background: #e10600;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            color: #fff;
        }

        .avatar-upload-btn:hover {
            transform: scale(1.1);
            background: #b80500;
        }

        .avatar-upload-btn input {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .text-muted {
            color: #aaa !important;
        }

        /* Form Sections */
        .form-section {
            margin-bottom: 35px;
            padding-bottom: 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .form-section-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #e10600;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-section-title i {
            font-size: 1.2rem;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #ddd;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .form-group label i {
            color: #e10600;
            margin-right: 8px;
            width: 20px;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            background: #2a2a2a;
            border: 1px solid #444;
            border-radius: 10px;
            color: #fff;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: #e10600;
            box-shadow: 0 0 0 3px rgba(225, 6, 0, 0.2);
        }

        select.form-control {
            cursor: pointer;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 80px;
        }

        .form-row-custom {
            display: flex;
            gap: 20px;
            margin-bottom: 0;
        }

        .form-col-half {
            flex: 1;
        }

        /* Form Actions */
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 30px;
            padding-top: 20px;
        }

        .btn-cancel {
            background: transparent;
            color: #fff;
            border: 1px solid #555;
            padding: 12px 25px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-cancel:hover {
            border-color: #e10600;
            color: #e10600;
        }

        .btn-submit {
            background: linear-gradient(135deg, #e10600, #b80500);
            color: #fff;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(225, 6, 0, 0.3);
        }

        /* Footer */
        footer {
            background-color: #0a0a0a;
            padding: 60px 0 30px;
            border-top: 1px solid #222;
        }

        .footer-col h4, .footer-col h5 {
            color: #fff;
            margin-bottom: 25px;
        }

        .footer-col h4 {
            font-size: 1.8rem;
        }

        .footer-col h4 span {
            color: #e10600;
        }

        .footer-col p {
            color: #aaa;
            line-height: 1.6;
        }

        .footer-col ul {
            list-style: none;
            padding: 0;
        }

        .footer-col ul li {
            color: #aaa;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }

        .footer-col ul li i {
            color: #e10600;
            margin-right: 10px;
            width: 20px;
        }

        .footer-col a {
            color: #aaa;
            text-decoration: none;
        }

        .footer-col a:hover {
            color: #e10600;
        }

        .social-icons {
            display: flex;
            gap: 15px;
        }

        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: #222;
            border-radius: 50%;
            color: #e10600;
            transition: all 0.3s;
        }

        .social-icons a:hover {
            background-color: #e10600;
            color: #fff;
            transform: translateY(-5px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            color: #666;
            font-size: 0.9rem;
        }

        .footer-bottom hr {
            border-color: #333;
            margin-bottom: 30px;
        }

        /* WhatsApp Float */
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 60px;
            height: 60px;
            background-color: #25d366;
            color: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            z-index: 1000;
            transition: all 0.3s;
            text-decoration: none;
        }

        .whatsapp-float:hover {
            background-color: #128c7e;
            transform: scale(1.1);
            color: #fff;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .edit-body {
                padding: 25px;
            }
            
            .form-row-custom {
                flex-direction: column;
                gap: 0;
            }
            
            .edit-header {
                flex-direction: column;
                text-align: center;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .btn-cancel, .btn-submit {
                justify-content: center;
            }
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        ::-webkit-scrollbar-track {
            background: #0a0a0a;
        }
        ::-webkit-scrollbar-thumb {
            background: #e10600;
            border-radius: 5px;
        }
    </style>
    @vite('resources/css/site-theme.css')
</head>
<body class="site-theme">
    <!-- Navbar MotoGP Style -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="/home">
                <span class="logo-text">Moto<span class="logo-highlight">GP</span></span>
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
                        <a class="btn btn-reserva" href="/reserva">Ingressos</a>
                    </li>
                    <li class="nav-item nav-profile-menu">
                        <div class="dropdown">
                            <a class="profile-trigger dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <span class="profile-trigger-avatar">
                                    <i class="fas fa-user"></i>
                                </span>
                                <span class="profile-trigger-text">
                                    <small id="profileTriggerLabel">Minha conta</small>
                                    <strong id="profileTriggerName">Piloto</strong>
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

    <!-- Container de Edição -->
    <main>
        <div class="edit-container">
            <div class="edit-header">
                <h2>
                    <i class="fas fa-helmet-safety"></i>
                    Editar Perfil do Piloto
                </h2>
                <a href="/perfil" class="back-link">
                    <i class="fas fa-arrow-left"></i>
                    Voltar ao Perfil
                </a>
            </div>
            
            <div class="edit-body">
                <!-- Avatar Section -->
                <div class="avatar-section">
                    <div class="avatar-preview">
                        <div class="avatar-image" id="avatarImage">
                            <i class="fas fa-user-astronaut"></i>
                        </div>
                        <div class="avatar-upload-btn">
                            <i class="fas fa-camera"></i>
                            <input type="file" id="avatarUpload" accept="image/*">
                        </div>
                    </div>
                    <p class="text-muted mt-3 small">Clique na câmera para alterar sua foto de perfil</p>
                </div>
                
                <form id="editProfileForm">
                    <!-- Informações Pessoais -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-user"></i>
                            Informações do Piloto
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-user"></i> Nome Completo</label>
                            <input type="text" class="form-control" id="nome" name="nome" placeholder="Digite seu nome completo">
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-envelope"></i> E-mail</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="seu@email.com">
                        </div>
                        
                        <div class="row form-row-custom">
                            <div class="col-half form-col-half">
                                <div class="form-group">
                                    <label><i class="fas fa-phone"></i> Telefone</label>
                                    <input type="tel" class="form-control" id="telefone" name="telefone" placeholder="(11) 99999-9999">
                                </div>
                            </div>
                            <div class="col-half form-col-half">
                                <div class="form-group">
                                    <label><i class="fas fa-calendar"></i> Data de Nascimento</label>
                                    <input type="date" class="form-control" id="nascimento" name="nascimento">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row form-row-custom">
                            <div class="col-half form-col-half">
                                <div class="form-group">
                                    <label><i class="fas fa-venus-mars"></i> Gênero</label>
                                    <select class="form-control" id="genero" name="genero">
                                        <option value="">Selecione</option>
                                        <option value="Masculino">Masculino</option>
                                        <option value="Feminino">Feminino</option>
                                        <option value="Prefiro não informar">Prefiro não informar</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-half form-col-half">
                                <div class="form-group">
                                    <label><i class="fas fa-map-marker-alt"></i> Localização</label>
                                    <input type="text" class="form-control" id="localizacao" name="localizacao" placeholder="Cidade, Estado">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Informações de Contato -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-address-card"></i>
                            Documentação
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-id-card"></i> CPF</label>
                            <input type="text" class="form-control" id="cpf" name="cpf" placeholder="000.000.000-00">
                        </div>
                        
                        <div class="form-group">
                            <label><i class="fas fa-address-book"></i> Endereço Completo</label>
                            <textarea class="form-control" id="endereco" name="endereco" placeholder="Rua, número, complemento, bairro, CEP"></textarea>
                        </div>
                        
                        <div class="row form-row-custom">
                            <div class="col-half form-col-half">
                                <div class="form-group">
                                    <label><i class="fas fa-id-card"></i> CNH</label>
                                    <input type="text" class="form-control" id="cnh" name="cnh" placeholder="Número da CNH">
                                </div>
                            </div>
                            <div class="col-half form-col-half">
                                <div class="form-group">
                                    <label><i class="fas fa-tag"></i> Categoria CNH</label>
                                    <select class="form-control" id="categoria_cnh" name="categoria_cnh">
                                        <option value="">Selecione</option>
                                        <option value="A">A (Moto)</option>
                                        <option value="B">B (Carro)</option>
                                        <option value="C">C (Caminhão)</option>
                                        <option value="D">D (Ônibus)</option>
                                        <option value="E">E (Comboio)</option>
                                        <option value="AB">AB (Moto e Carro)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Preferências -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-cog"></i>
                            Preferências de Corrida
                        </div>
                        
                        <div class="row form-row-custom">
                            <div class="col-half form-col-half">
                                <div class="form-group">
                                    <label><i class="fas fa-language"></i> Idioma</label>
                                    <select class="form-control" id="idioma" name="idioma">
                                        <option value="Português (Brasil)">Português (Brasil)</option>
                                        <option value="English">English</option>
                                        <option value="Español">Español</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-half form-col-half">
                                <div class="form-group">
                                    <label><i class="fas fa-bell"></i> Notificações</label>
                                    <select class="form-control" id="notificacoes" name="notificacoes">
                                        <option value="Ativadas">Ativadas</option>
                                        <option value="Desativadas">Desativadas</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row form-row-custom">
                            <div class="col-half form-col-half">
                                <div class="form-group">
                                    <label><i class="fas fa-moon"></i> Tema</label>
                                    <select class="form-control" id="tema" name="tema">
                                        <option value="Escuro">Escuro (Racing)</option>
                                        <option value="Claro">Claro</option>
                                        <option value="Sistema">Sistema</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-half form-col-half">
                                <div class="form-group">
                                    <label><i class="fas fa-lock"></i> Privacidade</label>
                                    <select class="form-control" id="privacidade" name="privacidade">
                                        <option value="Perfil Público">Perfil Público</option>
                                        <option value="Perfil Privado">Perfil Privado</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botões de Ação -->
                    <div class="form-actions">
                        <button type="button" class="btn-cancel" onclick="window.location.href='/perfil'">
                            <i class="fas fa-times"></i> Cancelar
                        </button>
                        <div class="buttons">
                            <button type="button" class="btn-submit" id="btnSalvarPerfil">
                                <i class="fas fa-save"></i> Salvar Alterações
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <!-- Footer MotoGP Style -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 footer-col">
                    <h4>Moto<span>GP</span></h4>
                    <p>A velocidade que une o mundo. Acompanhe tudo sobre o campeonato mundial de motovelocidade.</p>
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
                        <li><i class="fas fa-map-marker-alt"></i> Autódromo de Interlagos, 1000 - SP</li>
                        <li><i class="fas fa-phone"></i> (11) 3000-5000</li>
                        <li><i class="fas fa-envelope"></i> contato@motogpbrasil.com.br</li>
                    </ul>
                </div>
                <div class="col-lg-3 footer-col">
                    <h5>Próxima Corrida</h5>
                    <ul>
                        <li><i class="fas fa-flag-checkered"></i> GP do Brasil</li>
                        <li><i class="fas fa-calendar"></i> 19 de Outubro de 2025</li>
                        <li><i class="fas fa-clock"></i> 14:00</li>
                    </ul>
                </div>
            </div>
            <hr>
            <div class="footer-bottom">
                <p>&copy; 2025 MotoGP Brasil. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Botão do WhatsApp -->
    <a href="https://wa.me/5511999999999?text=Olá,%20gostaria%20de%20saber%20mais%20sobre%20a%20MotoGP" class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
    
    <script>
        // Scroll effect para navbar
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Avatar upload preview
        document.getElementById('avatarUpload').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const avatarImage = document.getElementById('avatarImage');
                    avatarImage.innerHTML = `<img src="${event.target.result}" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">`;
                };
                reader.readAsDataURL(file);
            }
        });

        // Botão salvar
        $('#btnSalvarPerfil').click(function() {
            alert('✅ Perfil atualizado com sucesso!');
        });
    </script>
</body>
</html>
