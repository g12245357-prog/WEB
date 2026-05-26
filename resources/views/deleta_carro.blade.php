<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Moto - MotoGP</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Cormorant+Garamond:wght@600;700&display=swap" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="/js/deleta_carro.js"></script>
    @vite('resources/css/site-theme.css')
    
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background:
                radial-gradient(circle at top, rgba(255, 104, 104, 0.18), transparent 30%),
                linear-gradient(135deg, #12060a 0%, #1c0d14 42%, #2a1620 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 28px;
            color: #fff7f2;
        }

        .container {
            max-width: 840px;
            width: 100%;
            background: rgba(20, 10, 15, 0.9);
            border-radius: 32px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.45);
            overflow: hidden;
            animation: fadeIn 0.5s ease-out;
            border: 1px solid rgba(255,255,255,0.08);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header {
            background:
                radial-gradient(circle at top left, rgba(255,255,255,0.18), transparent 30%),
                linear-gradient(135deg, #c62639 0%, #8f1220 100%);
            color: white;
            padding: 34px 34px 30px;
            text-align: center;
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        .logo-icon {
            font-size: 40px;
            animation: rev 2s infinite;
        }

        @keyframes rev {
            0% { transform: rotate(0deg); }
            50% { transform: rotate(15deg); }
            100% { transform: rotate(0deg); }
        }

        .logo-text {
            font-size: 32px;
            font-weight: 800;
            letter-spacing: 0.18em;
            font-family: 'Cormorant Garamond', serif;
        }

        .header h1 {
            font-size: 24px;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .header p {
            color: rgba(255,255,255,0.8);
            max-width: 520px;
            margin: 0 auto;
        }

        .form-container {
            padding: 36px;
            position: relative;
            background:
                linear-gradient(180deg, rgba(255,255,255,0.03), rgba(255,255,255,0)),
                rgba(11, 9, 15, 0.6);
        }

        .bike-icon {
            position: absolute;
            top: -30px;
            right: 30px;
            font-size: 60px;
            color: #ff6e6e;
            background: #1b0f15;
            padding: 15px;
            border-radius: 50%;
            box-shadow: 0 12px 28px rgba(0,0,0,0.28);
            border: 1px solid rgba(255,255,255,0.08);
        }

        .alert-box {
            margin-bottom: 26px;
            padding: 18px 20px;
            border-radius: 20px;
            background: rgba(255, 110, 110, 0.1);
            border: 1px solid rgba(255, 110, 110, 0.22);
            color: #ffd9d9;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #fff1ea;
            font-size: 14px;
        }

        .required:after {
            content: " *";
            color: #e63946;
        }

        .input-container {
            position: relative;
        }

        .input-container input,
        .input-container select {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            font-size: 15px;
            transition: all 0.3s;
            background: rgba(255,255,255,0.06);
            color: #fff7f2;
        }

        .input-container input:disabled,
        .input-container select:disabled {
            background: rgba(255,255,255,0.05);
            color: rgba(255,247,242,0.92);
            cursor: not-allowed;
        }

        .input-container input:focus,
        .input-container select:focus {
            outline: none;
            border-color: rgba(255, 110, 110, 0.6);
            background: rgba(255,255,255,0.1);
            box-shadow: 0 0 0 3px rgba(255,110,110,0.12);
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #ff8b8b;
            font-size: 18px;
        }

        .buttons {
            margin-top: 30px;
        }

        .btn-submit {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #ff6474 0%, #d62839 100%);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 28px rgba(214,40,57,0.28);
            background: linear-gradient(135deg, #ff7180 0%, #c61d2f 100%);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-icon {
            font-size: 20px;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 24px;
        }

        .stat-card {
            padding: 16px;
            border-radius: 18px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.07);
        }

        .stat-card span {
            display: block;
            color: rgba(255,255,255,0.62);
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 0.35rem;
        }

        .stat-card strong {
            font-size: 1rem;
            color: #fffaf7;
        }

        @media (max-width: 600px) {
            .form-container { padding: 25px; }
            .stat-grid { grid-template-columns: 1fr; }
            .bike-icon {
                position: static;
                display: block;
                text-align: center;
                margin: -20px auto 20px auto;
                width: fit-content;
            }
        }
    </style>
</head>
<body class="site-theme">
    <input type="hidden" id="id_carro" value="{{$carro->id}}">
    
    <div class="container">
        <div class="header">
            <div class="logo">
                <i class="fas fa-motorcycle logo-icon"></i>
                <i class="fas fa-helmet-safety logo-icon" style="font-size: 35px;"></i>
                <div class="logo-text">MOTOGP</div>
            </div>
            <h1>Detalhes da Moto</h1>
            <p>Revise os dados abaixo antes de confirmar a exclusão.</p>
        </div>
        
        <div class="form-container">
            <i class="fas fa-tachometer-alt bike-icon"></i>
            <div class="alert-box">
                Esta tela foi refinada apenas no visual. O botão continua usando o mesmo `id="meu"` e o mesmo script de exclusão.
            </div>
            <div class="stat-grid">
                <div class="stat-card">
                    <span>Modelo</span>
                    <strong>{{$carro->modelo}}</strong>
                </div>
                <div class="stat-card">
                    <span>Ano</span>
                    <strong>{{$carro->ano}}</strong>
                </div>
                <div class="stat-card">
                    <span>Fabricante</span>
                    <strong>{{$carro->fabricante}}</strong>
                </div>
            </div>
            
            <div class="form-group">
                <label for="modelo" class="required">Modelo da Moto</label>
                <div class="input-container">
                    <input type="text" disabled id="modelo" value="{{$carro->modelo}}" placeholder="Ex: Ducati Panigale V4">
                    <i class="fas fa-motorcycle input-icon"></i>
                </div>
            </div>
            
            <div class="form-group">
                <label for="dono" class="required">Sobre a Moto</label>
                <div class="input-container">
                    <input type="text" disabled id="dono" value="{{$carro->sobre}}" placeholder="Informações sobre a moto">
                    <i class="fas fa-info-circle input-icon"></i>
                </div>
            </div>

            <div class="form-group">
                <label for="dono" class="required">Proprietário/Piloto</label>
                <div class="input-container">
                    <input type="text" disabled id="dono" value="{{$carro->dono}}" placeholder="Nome do proprietário/piloto">
                    <i class="fas fa-user-helmet-safety input-icon"></i>
                </div>
            </div>
            
            <div class="form-group">
                <label for="placa" class="required">Placa</label>
                <div class="input-container">
                    <input type="text" disabled id="placa" value="{{$carro->placa}}" placeholder="ABC-1234">
                    <i class="fas fa-id-card input-icon"></i>
                </div>
            </div>
            
            <div class="form-group">
                <label for="cor" class="required">Cor</label>
                <div class="input-container">
                    <input type="text" disabled id="cor" value="{{$carro->cor}}" placeholder="Ex: Vermelho Racing">
                    <i class="fas fa-palette input-icon"></i>
                </div>
            </div>
            
            <div class="form-group">
                <label for="valor" class="required">Valor (R$)</label>
                <div class="input-container">
                    <input type="number" disabled id="valor" value="{{$carro->valor}}" placeholder="0,00" min="0" step="0.01">
                    <i class="fas fa-dollar-sign input-icon"></i>
                </div>
            </div>
            
            <div class="form-group">
                <label for="potencia" class="required">Potência (cavalos)</label>
                <div class="input-container">
                    <input type="number" disabled id="potencia" value="{{$carro->potencia}}" placeholder="Ex: 214">
                    <i class="fas fa-bolt input-icon"></i>
                </div>
            </div>
            
            <div class="form-group">
                <label for="tipo_gasolina" class="required">Tipo de Combustível</label>
                <div class="input-container">
                    <select disabled id="tipo_gasolina">
                        <option value="gasolina" {{$carro->tipo_gasolina == 'gasolina' ? 'selected' : ''}}>Gasolina</option>
                        <option value="etanol" {{$carro->tipo_gasolina == 'etanol' ? 'selected' : ''}}>Etanol</option>
                        <option value="flex" {{$carro->tipo_gasolina == 'flex' ? 'selected' : ''}}>Flex (Gasolina/Etanol)</option>
                        <option value="diesel" {{$carro->tipo_gasolina == 'diesel' ? 'selected' : ''}}>Diesel</option>
                        <option value="eletrico" {{$carro->tipo_gasolina == 'eletrico' ? 'selected' : ''}}>Elétrico</option>
                        <option value="hibrido" {{$carro->tipo_gasolina == 'hibrido' ? 'selected' : ''}}>Híbrido</option>
                    </select>
                    <i class="fas fa-gas-pump input-icon"></i>
                </div>
            </div>
            
            <div class="form-group">
                <label for="fabricante" class="required">Fabricante</label>
                <div class="input-container">
                    <input type="text" disabled value="{{$carro->fabricante}}" id="fabricante" placeholder="Ex: Ducati, Yamaha, Honda">
                    <i class="fas fa-industry input-icon"></i>
                </div>
            </div>

            <div class="form-group">
                <label for="ano" class="required">Ano</label>
                <div class="input-container">
                    <input type="number" value="{{$carro->ano}}" id="ano" disabled placeholder="Ex: 2024" min="1990" max="2026">
                    <i class="fas fa-calendar input-icon"></i>
                </div>
            </div>
            
            <div class="buttons">
                <button type="button" class="btn-submit" id="meu">
                    <i class="fas fa-trash-alt btn-icon"></i> Deletar Moto
                </button>
            </div>
        </div>
    </div>
</body>
</html>
