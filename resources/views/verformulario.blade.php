<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Moto - MotoGP</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 50%, #2d0a0a 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            max-width: 850px;
            width: 100%;
            background: rgba(20, 20, 30, 0.95);
            border-radius: 30px;
            box-shadow: 0 25px 50px rgba(230, 57, 70, 0.3);
            overflow: hidden;
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header {
            background: linear-gradient(135deg, #e63946 0%, #b91c2c 50%, #8b0000 100%);
            color: white;
            padding: 30px;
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
            animation: rev 2s infinite ease-in-out;
        }

        .logo-icon-secondary {
            font-size: 35px;
            animation: shake 1.5s infinite;
        }

        @keyframes rev {
            0% { transform: rotate(0deg) scale(1); }
            50% { transform: rotate(10deg) scale(1.1); }
            100% { transform: rotate(0deg) scale(1); }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-3px); }
            75% { transform: translateX(3px); }
        }

        .logo-text {
            font-size: 36px;
            font-weight: bold;
            letter-spacing: 3px;
            text-shadow: 0 0 10px rgba(0,0,0,0.5);
        }

        .header h1 {
            font-size: 22px;
            font-weight: 500;
            letter-spacing: 1px;
        }

        .form-container {
            padding: 40px;
            position: relative;
        }

        .bike-icon {
            position: absolute;
            top: -35px;
            right: 30px;
            font-size: 65px;
            color: #e63946;
            background: #1a1a2e;
            padding: 15px 20px;
            border-radius: 50%;
            box-shadow: 0 5px 20px rgba(230,57,70,0.4);
            border: 2px solid #e63946;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #e0e0e0;
            font-size: 14px;
            letter-spacing: 0.5px;
        }

        .required:after {
            content: " *";
            color: #e63946;
            font-weight: bold;
        }

        .input-container {
            position: relative;
        }

        .input-container input,
        .input-container select {
            width: 100%;
            padding: 14px 15px 14px 48px;
            border: 2px solid #333;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s;
            background: #2a2a2a;
            color: #fff;
        }

        .input-container input:focus,
        .input-container select:focus {
            outline: none;
            border-color: #e63946;
            background: #333;
            box-shadow: 0 0 0 3px rgba(230,57,70,0.2);
        }

        .input-container input::placeholder {
            color: #888;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #e63946;
            font-size: 18px;
        }

        .buttons {
            margin-top: 35px;
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #e63946 0%, #b91c2c 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(230,57,70,0.5);
            background: linear-gradient(135deg, #c82333 0%, #a01828 100%);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-icon {
            font-size: 20px;
        }

        .row-2cols {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 600px) {
            .form-container { padding: 25px; }
            .row-2cols { grid-template-columns: 1fr; gap: 15px; }
            .bike-icon {
                position: static;
                display: block;
                text-align: center;
                margin: -25px auto 20px auto;
                width: fit-content;
            }
            .logo-text { font-size: 28px; }
        }

        select {
            cursor: pointer;
        }

        select option {
            background: #2a2a2a;
            color: #fff;
        }
    </style>
    @vite('resources/css/site-theme.css')
</head>
<body class="site-theme">
    <div class="container">
        <div class="header">
            <div class="logo">
                <i class="fas fa-motorcycle logo-icon"></i>
                <i class="fas fa-helmet-safety logo-icon-secondary"></i>
                <div class="logo-text">MOTOGP</div>
            </div>
            <h1>🏍️ Cadastro de Moto</h1>
        </div>
        
        <div class="form-container">
            <i class="fas fa-tachometer-alt bike-icon"></i>
            
            <!-- MODELO -->
            <div class="form-group">
                <label for="modelo" class="required">Modelo da Moto</label>
                <div class="input-container">
                    <input type="text" value="{{$carro->modelo}}" id="modelo" placeholder="Ex: Ducati Panigale V4">
                    <i class="fas fa-motorcycle input-icon"></i>
                </div>
            </div>

            <!-- SOBRE A MOTO -->
            <div class="form-group">
                <label for="sobre" class="required">Sobre a Moto</label>
                <div class="input-container">
                    <input type="text" value="{{$carro->sobre}}" id="sobre" placeholder="Informações sobre a moto">
                    <i class="fas fa-info-circle input-icon"></i>
                </div>
            </div>
            
            <!-- PROPRIETÁRIO/PILOTO -->
            <div class="form-group">
                <label for="dono" class="required">Proprietário/Piloto</label>
                <div class="input-container">
                    <input type="text" value="{{$carro->dono}}" id="dono" placeholder="Nome do proprietário/piloto">
                    <i class="fas fa-user-helmet-safety input-icon"></i>
                </div>
            </div>
            
            <!-- PLACA -->
            <div class="form-group">
                <label for="placa" class="required">Placa</label>
                <div class="input-container">
                    <input type="text" value="{{$carro->placa}}" id="placa" placeholder="ABC-1234">
                    <i class="fas fa-id-card input-icon"></i>
                </div>
            </div>
            
            <!-- 2 colunas: COR e VALOR -->
            <div class="row-2cols">
                <div class="form-group">
                    <label for="cor" class="required">Cor</label>
                    <div class="input-container">
                        <input type="text" value="{{$carro->cor}}" id="cor" placeholder="Ex: Vermelho Racing">
                        <i class="fas fa-palette input-icon"></i>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="valor" class="required">Valor (R$)</label>
                    <div class="input-container">
                        <input type="text" value="{{$carro->valor}}" id="valor" placeholder="0,00" min="0" step="0.01">
                        <i class="fas fa-dollar-sign input-icon"></i>
                    </div>
                </div>
            </div>
            
            <!-- 2 colunas: POTÊNCIA e COMBUSTÍVEL -->
            <div class="row-2cols">
                <div class="form-group">
                    <label for="potencia" class="required">Potência (cavalos)</label>
                    <div class="input-container">
                        <input type="text" value="{{$carro->potencia}}" id="potencia" placeholder="Ex: 214">
                        <i class="fas fa-bolt input-icon"></i>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="tipo_gasolina" class="required">Tipo de Combustível</label>
                    <div class="input-container">
                        <select id="tipo_gasolina">
                            <option value="">Selecione...</option>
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
            </div>
            
            <!-- FABRICANTE -->
            <div class="form-group">
                <label for="fabricante" class="required">Fabricante</label>
                <div class="input-container">
                    <input type="text" value="{{$carro->fabricante}}" id="fabricante" placeholder="Ex: Ducati, Yamaha, Honda">
                    <i class="fas fa-industry input-icon"></i>
                </div>
            </div>

            <!-- URL DA IMAGEM -->
            <div class="form-group">
                <label for="img">URL da Imagem</label>
                <div class="input-container">
                    <input type="text" value="{{$carro->img}}" id="img" placeholder="https://exemplo.com/moto.jpg">
                    <i class="fas fa-image input-icon"></i>
                </div>
            </div>

            <!-- ANO -->
            <div class="form-group">
                <label for="ano" class="required">Ano</label>
                <div class="input-container">
                    <input type="number" value="{{$carro->ano}}" id="ano" placeholder="Ex: 2024" min="1990" max="2026">
                    <i class="fas fa-calendar-alt input-icon"></i>
                </div>
            </div>
            
            <!-- BOTÃO - MESMO ID "meu" -->
            <div class="buttons">
                <button type="button" class="btn-submit" id="meu">
                    <i class="fas fa-save btn-icon"></i> Cadastrar Moto
                </button>
            </div>
        </div>
    </div>
</body>
</html>
