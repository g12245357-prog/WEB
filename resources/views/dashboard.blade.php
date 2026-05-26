<!DOCTYPE html>
<html lang="pt-BR">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Dashboard - MotoGP</title>
    <link rel="stylesheet" href="{{ asset('stellar-admin/assets/vendors/simple-line-icons/css/simple-line-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('stellar-admin/assets/vendors/flag-icon-css/css/flag-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('stellar-admin/assets/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('stellar-admin/assets/vendors/font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('stellar-admin/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css') }}">
    <link rel="stylesheet" href="{{ asset('stellar-admin/assets/css/vertical-light-layout/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('stellar-admin/assets/images/favicon.png') }}" />
    @vite('resources/css/site-theme.css')

    <style>
/* ========== ESTILO MOTOGP ========== */
/* Cores oficiais MotoGP */
:root {
    --motogp-red: #E3000B;
    --motogp-dark: #1A1A1A;
    --motogp-gray: #2C2C2C;
    --motogp-light: #F5F5F5;
    --motogp-accent: #FFD700;
}

/* Navbar estilo MotoGP */
.default-layout-navbar {
    background: linear-gradient(135deg, var(--motogp-dark) 0%, var(--motogp-gray) 100%);
    border-bottom: 3px solid var(--motogp-red);
    box-shadow: 0 2px 15px rgba(0,0,0,0.3);
}

.default-layout-navbar h5 {
    color: white !important;
    font-weight: 600;
    letter-spacing: 1px;
}

/* Sidebar estilo MotoGP */
.sidebar {
    background: var(--motogp-dark) !important;
    border-right: 2px solid var(--motogp-red);
}

.sidebar .nav-item .nav-link {
    color: #ccc !important;
    transition: all 0.3s ease;
}

.sidebar .nav-item .nav-link:hover {
    background: var(--motogp-red) !important;
    color: white !important;
    transform: translateX(5px);
}

.sidebar .nav-item.active .nav-link {
    background: var(--motogp-red);
    color: white;
}

/* Cards estilo MotoGP */
.card {
    border: none;
    border-radius: 12px;
    background: linear-gradient(145deg, #ffffff 0%, #f8f9fa 100%);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 28px rgba(227,0,11,0.2);
}

.card .card-body h2 {
    color: var(--motogp-red);
    font-weight: 800;
    font-size: 2.5rem;
}

/* Botões estilo corrida */
.quick-action-btns .btn {
    background: var(--motogp-dark);
    color: white;
    border-radius: 50px;
    padding: 12px 20px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.quick-action-btns .btn:hover {
    background: var(--motogp-red);
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(227,0,11,0.4);
}

.quick-action-btns .btn i {
    color: var(--motogp-accent);
}

/* Badges estilo pista */
.badge-warning {
    background: var(--motogp-accent);
    color: var(--motogp-dark);
    font-weight: 600;
    padding: 8px 15px;
    border-radius: 20px;
}

.badge-danger {
    background: var(--motogp-red);
    color: white;
    font-weight: 600;
    padding: 8px 15px;
    border-radius: 20px;
}

.badge-success, .badge-info, .badge-primary {
    font-weight: 600;
    padding: 8px 15px;
    border-radius: 20px;
}

/* Tabela estilo grid de largada */
.table {
    border-radius: 10px;
    overflow: hidden;
}

.table thead {
    background: var(--motogp-dark);
    color: white;
}

.table thead th {
    font-weight: 600;
    border-bottom: 3px solid var(--motogp-red);
}

.table tbody tr:hover {
    background: rgba(227,0,11,0.05);
    cursor: pointer;
}

/* Footer estilo MotoGP */
.footer {
    background: var(--motogp-dark);
    color: white;
    padding: 20px;
    border-top: 2px solid var(--motogp-red);
}

.footer .text-muted {
    color: #ccc !important;
}

/* Perfil sidebar */
.nav-profile .profile-name {
    color: white !important;
    font-weight: 600;
}

.nav-profile .designation {
    color: var(--motogp-red) !important;
}

/* Botão minimizar menu */
.navbar-toggler {
    color: white !important;
    background: var(--motogp-red);
    border-radius: 8px;
}

/* Dropdown menu */
.dropdown-menu {
    border-top: 3px solid var(--motogp-red);
    border-radius: 10px;
}

/* Animações extras */
@keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(227,0,11,0.4); }
    70% { box-shadow: 0 0 0 10px rgba(227,0,11,0); }
    100% { box-shadow: 0 0 0 0 rgba(227,0,11,0); }
}

.card:first-child .card-body h2 {
    animation: pulse 2s infinite;
}

.dashboard-hero {
    background: linear-gradient(135deg, #111111 0%, #2c2c2c 50%, #4a0000 100%);
    color: white;
    border-radius: 18px;
    padding: 28px 30px;
    margin-bottom: 24px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.25);
}

.dashboard-hero h1 {
    color: white;
    font-weight: 800;
    margin-bottom: 10px;
}

.dashboard-hero p {
    color: rgba(255,255,255,0.8);
    margin-bottom: 18px;
    max-width: 700px;
}

.dashboard-hero-stats {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.dashboard-hero-stats span {
    display: inline-flex;
    align-items: center;
    padding: 10px 14px;
    border-radius: 999px;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.12);
}
</style>
  </head>
  <body class="site-theme">
    <div class="container-scroller">
      <nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
        <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
          <a class="navbar-brand brand-logo" href="/home">
            <img src="{{ asset('stellar-admin/assets/images/logo-dark.svg') }}" alt="logo" class="logo-dark" />
            <img src="{{ asset('stellar-admin/assets/images/logo-light.svg') }}" alt="logo-light" class="logo-light">
          </a>
          <a class="navbar-brand brand-logo-mini" href="/home">
            <img src="{{ asset('stellar-admin/assets/images/logo-mini.svg') }}" alt="logo" />
          </a>
          <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="icon-menu"></span>
          </button>
        </div>
        <div class="navbar-menu-wrapper d-flex align-items-center">
          <h5 class="mb-0 font-weight-medium d-none d-lg-flex">Painel administrativo da MotoGP</h5>
          <ul class="navbar-nav navbar-nav-right">
            <li class="nav-item dropdown d-none d-xl-inline-flex user-dropdown">
              <a class="nav-link dropdown-toggle" id="UserDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                <img class="img-xs rounded-circle ms-2" src="{{ asset('stellar-admin/assets/images/faces/face8.jpg') }}" alt="Profile image">
                <span class="font-weight-normal"> Admin MotoGP </span>
              </a>
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="UserDropdown">
                <div class="dropdown-header text-center">
                  <img class="img-md rounded-circle" src="{{ asset('stellar-admin/assets/images/faces/face8.jpg') }}" alt="Profile image">
                  <p class="mb-1 mt-3">Admin MotoGP</p>
                  <p class="font-weight-light text-muted mb-0">Painel do sistema</p>
                </div>
                <a class="dropdown-item" href="/perfil"><i class="dropdown-item-icon icon-user text-primary"></i> Meu perfil</a>
                <a class="dropdown-item" href="/home"><i class="dropdown-item-icon icon-home text-primary"></i> Ir para o site</a>
              </div>
            </li>
          </ul>
          <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
            <span class="icon-menu"></span>
          </button>
        </div>
      </nav>

      <div class="container-fluid page-body-wrapper">
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
          <ul class="nav">
            <li class="nav-item navbar-brand-mini-wrapper">
              <a class="nav-link navbar-brand brand-logo-mini" href="/home">
                <img src="{{ asset('stellar-admin/assets/images/logo-mini.svg') }}" alt="logo" />
              </a>
            </li>
            <li class="nav-item nav-profile">
              <a href="/perfil" class="nav-link">
                <div class="profile-image">
                  <img class="img-xs rounded-circle" src="{{ asset('stellar-admin/assets/images/faces/face8.jpg') }}" alt="profile image">
                  <div class="dot-indicator bg-success"></div>
                </div>
                <div class="text-wrapper">
                  <p class="profile-name">Admin MotoGP</p>
                  <p class="designation">Administrador</p>
                </div>
              </a>
            </li>
            <li class="nav-item nav-category">
              <span class="nav-link">Dashboard</span>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="/dashboard">
                <span class="menu-title">Painel</span>
                <i class="icon-screen-desktop menu-icon"></i>
              </a>
            </li>
            <li class="nav-item nav-category"><span class="nav-link">Gestao</span></li>
            <li class="nav-item">
              <a class="nav-link" href="/home">
                <span class="menu-title">Home</span>
                <i class="icon-home menu-icon"></i>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="/frota">
                <span class="menu-title">Frota</span>
                <i class="icon-speedometer menu-icon"></i>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="/formulario">
                <span class="menu-title">Cadastrar moto</span>
                <i class="icon-plus menu-icon"></i>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="/perfil">
                <span class="menu-title">Perfil</span>
                <i class="icon-user menu-icon"></i>
              </a>
            </li>
          </ul>
        </nav>

        <div class="main-panel">
          <div class="content-wrapper">
            <div class="dashboard-hero">
              <h1>Dashboard de performance</h1>
              <p>Visual mais forte e organizado para acompanhar a operacao, mantendo as mesmas rotas, metricas e acoes do painel.</p>
              <div class="dashboard-hero-stats">
                <span>{{ $totalUsuarios }} usuarios</span>
                <span>{{ $totalCarros }} motos cadastradas</span>
                <span>{{ $totalFabricantes }} fabricantes ativas</span>
              </div>
            </div>
            <div class="row">
              <div class="col-md-3 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h6 class="text-muted mb-2">Usuarios</h6>
                    <h2 class="mb-0">{{ $totalUsuarios }}</h2>
                    <small class="text-muted">Cadastros no sistema</small>
                  </div>
                </div>
              </div>
              <div class="col-md-3 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h6 class="text-muted mb-2">Motos cadastradas</h6>
                    <h2 class="mb-0">{{ $totalCarros }}</h2>
                    <small class="text-muted">Registros salvos no banco</small>
                  </div>
                </div>
              </div>
              <div class="col-md-3 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h6 class="text-muted mb-2">Modelos</h6>
                    <h2 class="mb-0">{{ $totalModelos }}</h2>
                    <small class="text-muted">Modelos unicos</small>
                  </div>
                </div>
              </div>
              <div class="col-md-3 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h6 class="text-muted mb-2">Fabricantes</h6>
                    <h2 class="mb-0">{{ $totalFabricantes }}</h2>
                    <small class="text-muted">Marcas ativas</small>
                  </div>
                </div>
              </div>
            </div>

            <div class="row quick-action-toolbar">
              <div class="col-md-12 grid-margin">
                <div class="card">
                  <div class="card-header d-block d-md-flex">
                    <h5 class="mb-0">Acoes rapidas</h5>
                    <p class="ms-auto mb-0">Depois de cadastrar uma moto, ela aparece abaixo automaticamente.</p>
                  </div>
                  <div class="d-md-flex row m-0 quick-action-btns" role="group" aria-label="Quick action buttons">
                    <div class="col-sm-6 col-md-3 p-3 text-center btn-wrapper">
                      <button type="button" class="btn px-0" onclick="window.location.href='/formulario'">
                        <i class="icon-plus me-2"></i> Adicionar moto
                      </button>
                    </div>
                    <div class="col-sm-6 col-md-3 p-3 text-center btn-wrapper">
                      <button type="button" class="btn px-0" onclick="window.location.href='/frota'">
                        <i class="icon-speedometer me-2"></i> Ver frota
                      </button>
                    </div>
                    <div class="col-sm-6 col-md-3 p-3 text-center btn-wrapper">
                      <button type="button" class="btn px-0" onclick="window.location.href='/home'">
                        <i class="icon-home me-2"></i> Ir para home
                      </button>
                    </div>
                    <div class="col-sm-6 col-md-3 p-3 text-center btn-wrapper">
                      <button type="button" class="btn px-0" onclick="window.location.reload()">
                        <i class="icon-refresh me-2"></i> Atualizar painel
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <div class="d-sm-flex align-items-center mb-4">
                      <h4 class="card-title mb-sm-0">Motos cadastradas</h4>
                      <a href="/formulario" class="text-dark ms-auto mb-3 mb-sm-0">Cadastrar nova moto</a>
                    </div>
                    <div class="table-responsive border rounded p-1">
                      <table class="table">
                        <thead>
                          <tr>
                            <th>ID</th>
                            <th>Modelo</th>
                            <th>Fabricante</th>
                            <th>Ano</th>
                            <th>Placa</th>
                            <th>Valor</th>
                            <th>Acoes</th>
                          </tr>
                        </thead>
                        <tbody>
                          @forelse ($carrosRecentes as $carro)
                            <tr>
                              <td>{{ $carro->id }}</td>
                              <td>{{ $carro->modelo }}</td>
                              <td>{{ $carro->fabricante }}</td>
                              <td>{{ $carro->ano }}</td>
                              <td>{{ $carro->placa }}</td>
                              <td>R$ {{ number_format((float) $carro->valor, 2, ',', '.') }}</td>
                              <td>
                                <a href="/alterarformulario/{{ $carro->id }}" class="badge badge-warning p-2">Editar</a>
                                <a href="/deleta_carro/{{ $carro->id }}" class="badge badge-danger p-2">Deletar</a>
                              </td>
                            </tr>
                          @empty
                            <tr>
                              <td colspan="7" class="text-center py-4">Nenhuma moto cadastrada ainda.</td>
                            </tr>
                          @endforelse
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-12 grid-margin">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Links internos do projeto</h4>
                    <div class="table-responsive border rounded p-1">
                      <table class="table">
                        <thead>
                          <tr>
                            <th>Tela</th>
                            <th>Rota</th>
                            <th>Uso</th>
                            <th>Acao</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>Home</td>
                            <td>/home</td>
                            <td>Página principal</td>
                            <td><a href="/home" class="badge badge-success p-2">Abrir</a></td>
                          </tr>
                          <tr>
                            <td>Frota</td>
                            <td>/frota</td>
                            <td>Catalogo das motos</td>
                            <td><a href="/frota" class="badge badge-info p-2">Abrir</a></td>
                          </tr>
                          <tr>
                            <td>Cadastro</td>
                            <td>/formulario</td>
                            <td>Salvar nova moto</td>
                            <td><a href="/formulario" class="badge badge-warning p-2">Abrir</a></td>
                          </tr>
                          <tr>
                            <td>Perfil</td>
                            <td>/perfil</td>
                            <td>Area do usuario</td>
                            <td><a href="/perfil" class="badge badge-primary p-2">Abrir</a></td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <footer class="footer">
            <div class="d-sm-flex justify-content-center justify-content-sm-between">
              <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">
                Dashboard conectado ao cadastro de motos.
              </span>
              <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">
                MotoGP Admin
              </span>
            </div>
          </footer>
        </div>
      </div>
    </div>

    <script src="{{ asset('stellar-admin/assets/vendors/js/vendor.bundle.base.js') }}"></script>
    <script src="{{ asset('stellar-admin/assets/js/off-canvas.js') }}"></script>
    <script src="{{ asset('stellar-admin/assets/js/hoverable-collapse.js') }}"></script>
    <script src="{{ asset('stellar-admin/assets/js/misc.js') }}"></script>
    <script src="{{ asset('stellar-admin/assets/js/settings.js') }}"></script>
    <script src="{{ asset('stellar-admin/assets/js/todolist.js') }}"></script>
  </body>
</html>
