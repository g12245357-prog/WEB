<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="color-scheme" content="dark">
    <title>Recibo de Participação - MOTOGP Rifa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #101010;
            --bg-alt: #0a0a0a;
            --panel: #1b1b1b;
            --panel-soft: #242424;
            --line: #343434;
            --text: #f8f8f8;
            --muted: #b8b8b8;
            --green: #16b36e;
            --cyan: #58c7f3;
            --red: #ff4757;
            --border-radius: 10px;
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.4);
            --shadow-md: 0 6px 20px rgba(0, 0, 0, 0.5);
            --shadow-lg: 0 12px 32px rgba(0, 0, 0, 0.6);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(180deg, var(--bg-alt) 0%, var(--bg) 100%);
            color: var(--text);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            padding: 16px;
            min-height: 100vh;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: var(--panel);
            border-radius: var(--border-radius);
            border: 1px solid var(--line);
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            animation: slideIn 0.4s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .receipt-header {
            background: linear-gradient(135deg, var(--green) 0%, #0ea85e 50%, var(--cyan) 100%);
            background-size: 200% 200%;
            color: white;
            padding: 32px;
            position: relative;
            overflow: hidden;
            animation: gradientShift 6s ease infinite;
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .receipt-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(20px); }
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 24px;
            position: relative;
            z-index: 1;
        }

        .brand-section h1 {
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-section h1::before {
            content: '🏍️';
            font-size: 36px;
        }

        .brand-section p {
            font-size: 13px;
            opacity: 0.95;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .receipt-id {
            text-align: right;
            font-size: 12px;
            background: rgba(0, 0, 0, 0.2);
            padding: 14px 16px;
            border-radius: 8px;
            backdrop-filter: blur(10px);
        }

        .receipt-id .id-label {
            opacity: 0.9;
            margin-bottom: 6px;
            display: block;
            font-weight: 600;
        }

        .receipt-id .id-value {
            font-size: 16px;
            font-weight: 800;
            font-family: 'Courier New', monospace;
            letter-spacing: 2px;
        }

        .receipt-id .timestamp {
            font-size: 11px;
            opacity: 0.85;
            margin-top: 8px;
            font-weight: 500;
        }

        .receipt-content {
            padding: 32px;
        }

        .status-bar {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            background: linear-gradient(90deg, rgba(22, 179, 110, 0.1) 0%, rgba(88, 199, 243, 0.1) 100%);
            border-left: 4px solid var(--green);
            border-radius: 6px;
            margin-bottom: 24px;
        }

        .status-bar i {
            font-size: 18px;
            color: var(--green);
        }

        .status-bar strong {
            font-weight: 700;
        }

        .status-bar span {
            color: var(--muted);
            font-size: 13px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .info-box {
            padding: 20px;
            background: var(--panel-soft);
            border-radius: 8px;
            border: 1px solid var(--line);
            transition: var(--transition);
        }

        .info-box:hover {
            border-color: var(--cyan);
            box-shadow: var(--shadow-md);
            transform: translateY(-3px);
        }

        .info-box-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--cyan);
            margin-bottom: 10px;
        }

        .info-box-value {
            font-size: 18px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 6px;
            word-break: break-word;
        }

        .info-box-meta {
            font-size: 12px;
            color: var(--muted);
        }

        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, var(--line) 50%, transparent 100%);
            margin: 28px 0;
        }

        .numbers-section h2 {
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--cyan);
            margin-bottom: 16px;
        }

        .numbers-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 24px;
        }

        .number-badge {
            min-width: 70px;
            padding: 14px 16px;
            background: linear-gradient(135deg, var(--green) 0%, #0ea85e 100%);
            color: white;
            border-radius: 8px;
            font-weight: 800;
            font-size: 16px;
            text-align: center;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Courier New', monospace;
            letter-spacing: 2px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .number-badge:hover {
            transform: scale(1.08) translateY(-3px);
            box-shadow: var(--shadow-md);
            background: linear-gradient(135deg, #1dd873 0%, #16b36e 100%);
        }

        .summary-box {
            background: linear-gradient(135deg, var(--panel-soft) 0%, var(--panel) 100%);
            padding: 20px;
            border-radius: 8px;
            border: 1px solid var(--line);
            margin-top: 28px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            font-size: 14px;
            color: var(--muted);
        }

        .summary-row.total {
            border-top: 2px solid var(--line);
            padding: 14px 0;
            margin-top: 10px;
            font-size: 18px;
            font-weight: 800;
            color: var(--green);
        }

        .summary-row.total span:last-child {
            font-size: 20px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 24px;
            justify-content: center;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            font-family: 'Poppins', sans-serif;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--green) 0%, #0ea85e 100%);
            color: white;
            border: 1px solid var(--green);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            background: linear-gradient(135deg, #1dd873 0%, #16b36e 100%);
        }

        .btn-secondary {
            background: var(--panel-soft);
            color: var(--text);
            border: 1px solid var(--line);
        }

        .btn-secondary:hover {
            background: var(--line);
            box-shadow: var(--shadow-md);
        }

        .btn i {
            font-size: 16px;
        }

        .footer-section {
            background: linear-gradient(90deg, rgba(22, 179, 110, 0.05) 0%, rgba(88, 199, 243, 0.05) 100%);
            padding: 24px 32px;
            border-top: 1px solid var(--line);
            text-align: center;
        }

        .footer-message {
            font-size: 13px;
            color: var(--muted);
            line-height: 1.8;
            margin-bottom: 14px;
        }

        .footer-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--green);
            color: white;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge i {
            font-size: 12px;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            animation: fadeIn 0.3s;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: var(--panel);
            border: 1px solid var(--line);
            border-radius: var(--border-radius);
            padding: 32px;
            max-width: 400px;
            width: 90%;
            text-align: center;
            box-shadow: var(--shadow-lg);
            animation: slideDown 0.3s;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-icon {
            font-size: 60px;
            margin-bottom: 16px;
            animation: bounce 0.6s;
        }

        @keyframes bounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .modal-title {
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 12px;
            color: var(--green);
        }

        .modal-message {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 24px;
            line-height: 1.6;
        }

        .modal-buttons {
            display: flex;
            gap: 12px;
            justify-content: center;
        }

        .modal-btn {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            font-size: 12px;
            text-transform: uppercase;
            font-family: 'Poppins', sans-serif;
        }

        .modal-btn-confirm {
            background: var(--green);
            color: white;
        }

        .modal-btn-confirm:hover {
            background: #0ea85e;
            transform: translateY(-2px);
        }

        .modal-btn-cancel {
            background: var(--panel-soft);
            color: var(--text);
            border: 1px solid var(--line);
        }

        .modal-btn-cancel:hover {
            background: var(--line);
        }

        @media (max-width: 768px) {
            .receipt-header {
                padding: 20px;
            }

            .header-content {
                flex-direction: column;
                gap: 16px;
            }

            .receipt-id {
                text-align: left;
                width: 100%;
            }

            .receipt-content {
                padding: 20px;
            }

            .info-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .brand-section h1 {
                font-size: 24px;
            }

            .numbers-container {
                gap: 8px;
            }

            .number-badge {
                min-width: 60px;
                padding: 12px 14px;
                font-size: 14px;
            }

            .actions {
                gap: 10px;
            }

            .btn {
                flex: 1;
                min-height: 40px;
                font-size: 12px;
            }
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .container {
                box-shadow: none;
                margin: 0;
                border: none;
                border-radius: 0;
                background: white;
            }

            .receipt-header {
                background: linear-gradient(135deg, #0ea85e 0%, #16b36e 100%);
            }

            .receipt-content,
            .footer-section {
                background: white;
                color: #000;
            }

            .info-box {
                background: #f5f5f5;
                color: #000;
            }

            .info-box-label {
                color: #0ea85e;
            }

            .text,
            .info-box-meta {
                color: #333;
            }

            @page {
                margin: 0;
                size: A4;
            }

            .no-print {
                display: none !important;
            }

            .actions {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="receipt-header">
            <div class="header-content">
                <div class="brand-section">
                    <h1>MOTOGP RIFA</h1>
                    <p>Comprovante de Participação</p>
                </div>
                <div class="receipt-id">
                    <span class="id-label">ID da Compra</span>
                    <span class="id-value">{{ substr($purchase['id'], -8) }}</span>
                    <span class="timestamp">{{ \Carbon\Carbon::parse($purchase['created_at'])->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="receipt-content">
            <!-- Status Bar -->
            <div class="status-bar">
                <i class="fas fa-check-circle"></i>
                <div>
                    <strong>Participação Confirmada</strong>
                    <span>Seus números foram registrados com sucesso</span>
                </div>
            </div>

            <!-- Info Grid -->
            <div class="info-grid">
                <!-- Participante -->
                <div class="info-box">
                    <div class="info-box-label">👤 Participante</div>
                    <div class="info-box-value">{{ $purchase['nome'] ?? 'Não informado' }}</div>
                    @if(!empty($purchase['telefone']))
                        <div class="info-box-meta">☎️ {{ $purchase['telefone'] }}</div>
                    @endif
                </div>

                <!-- Pagamento -->
                <div class="info-box">
                    <div class="info-box-label">💳 Método de Pagamento</div>
                    <div class="info-box-value">{{ $purchase['metodo'] ?? 'Não informado' }}</div>
                    @if(!empty($purchase['payment']['card_last4']))
                        <div class="info-box-meta">Cartão: •••• •••• •••• {{ $purchase['payment']['card_last4'] }}</div>
                    @endif
                </div>

                <!-- Valor Total -->
                <div class="info-box">
                    <div class="info-box-label">💰 Valor Total</div>
                    <div class="info-box-value" style="color: var(--green);">
                        R$ {{ number_format($purchase['valor_total'], 2, ',', '.') }}
                    </div>
                    <div class="info-box-meta">
                        {{ $purchase['quantidade'] }} {{ $purchase['quantidade'] > 1 ? 'números' : 'número' }}
                    </div>
                </div>
            </div>

            <div class="divider"></div>

            <!-- Números da Rifa -->
            <div>
                <h2 class="numbers-section">🎲 Seus Números</h2>
                <div class="numbers-container">
                    @forelse($purchase['numeros'] ?? [] as $numero)
                        <div class="number-badge">{{ str_pad($numero, 5, '0', STR_PAD_LEFT) }}</div>
                    @empty
                        <p style="color: var(--muted); font-style: italic;">Nenhum número associado</p>
                    @endforelse
                </div>
            </div>

            <!-- Resumo -->
            <div class="summary-box">
                <div class="summary-row">
                    <span>Valor unitário:</span>
                    <span>R$ {{ number_format($purchase['valor_total'] / max($purchase['quantidade'], 1), 2, ',', '.') }}</span>
                </div>
                <div class="summary-row">
                    <span>Quantidade de números:</span>
                    <span>{{ $purchase['quantidade'] }}</span>
                </div>
                <div class="summary-row">
                    <span>Data da compra:</span>
                    <span>{{ \Carbon\Carbon::parse($purchase['created_at'])->format('d/m/Y') }}</span>
                </div>
                <div class="summary-row total">
                    <span>💵 Total:</span>
                    <span>R$ {{ number_format($purchase['valor_total'], 2, ',', '.') }}</span>
                </div>
            </div>

            <!-- Actions -->
            <div class="actions no-print">
                <button class="btn btn-primary" onclick="confirmReceipt()">
                    <i class="fas fa-check"></i> Confirmar Recebimento
                </button>
                <button class="btn btn-secondary" onclick="window.print()">
                    <i class="fas fa-print"></i> Imprimir
                </button>
                <a href="/" class="btn btn-secondary">
                    <i class="fas fa-home"></i> Voltar
                </a>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer-section">
            <p class="footer-message">
                ✅ Obrigado por participar da MOTOGP Rifa! Guarde este comprovante como prova de sua participação.
            </p>
            <div class="footer-badges">
                <div class="badge"><i class="fas fa-lock"></i> Seguro</div>
                <div class="badge"><i class="fas fa-check"></i> Confirmado</div>
                <div class="badge"><i class="fas fa-trophy"></i> Sorteio Garantido</div>
            </div>
        </div>
    </div>

    <!-- Modal de Confirmação -->
    <div id="confirmModal" class="modal">
        <div class="modal-content">
            <div class="modal-icon">✅</div>
            <div class="modal-title">Recebimento Confirmado</div>
            <div class="modal-message">
                Sua participação foi confirmada com sucesso! Você receberá atualizações sobre o sorteio em breve.
            </div>
            <div class="modal-buttons">
                <button class="modal-btn modal-btn-cancel" onclick="closeModal()">Voltar</button>
                <button class="modal-btn modal-btn-confirm" onclick="downloadReceipt()">
                    <i class="fas fa-download"></i> Baixar PDF
                </button>
            </div>
        </div>
    </div>

    <script>
        function confirmReceipt() {
            const modal = document.getElementById('confirmModal');
            modal.classList.add('show');
        }

        function closeModal() {
            const modal = document.getElementById('confirmModal');
            modal.classList.remove('show');
        }

        function downloadReceipt() {
            const purchaseId = '{{ $purchase['id'] }}';
            window.location.href = `/receipt/${purchaseId}/download`;
        }

        // Fechar modal ao clicar fora
        window.onclick = function(event) {
            const modal = document.getElementById('confirmModal');
            if (event.target === modal) {
                modal.classList.remove('show');
            }
        }

        // Teclado ESC para fechar
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const modal = document.getElementById('confirmModal');
                modal.classList.remove('show');
            }
        });
    </script>
</body>
</html>
