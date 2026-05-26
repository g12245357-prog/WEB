<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar senha - MOTOGP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <style>
        :root {
            --bg: #090909;
            --surface: #171a20;
            --line: rgba(255, 255, 255, 0.12);
            --text: #f8fafc;
            --muted: #b8beca;
            --accent: #ff6b00;
            --accent-dark: #d94d00;
            --success: #25d366;
            --danger: #ff5959;
        }
        * {
            box-sizing: border-box;
        }
        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 24px;
            background:
                linear-gradient(90deg, rgba(5, 6, 8, 0.92), rgba(5, 6, 8, 0.68)),
                url('{{ asset('images/home/moto-hero-3.jpg') }}') center / cover;
            color: var(--text);
            font-family: Montserrat, Arial, sans-serif;
        }
        .reset-shell {
            width: min(100%, 460px);
            border: 1px solid var(--line);
            border-radius: 8px;
            background: rgba(18, 21, 27, 0.94);
            box-shadow: 0 24px 70px rgba(0, 0, 0, 0.45);
            overflow: hidden;
        }
        .reset-header {
            padding: 30px 30px 18px;
            border-bottom: 1px solid rgba(255, 107, 0, 0.22);
        }
        .brand {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
        }
        .brand strong {
            color: #ffffff;
            font-size: 1.5rem;
            letter-spacing: 0.1em;
        }
        .brand strong span {
            color: var(--accent);
        }
        .brand a {
            color: var(--muted);
            font-size: 0.9rem;
            font-weight: 700;
            text-decoration: none;
        }
        .brand a:hover {
            color: var(--accent);
        }
        h1 {
            margin: 0 0 10px;
            color: #ffffff;
            font-size: 2rem;
            line-height: 1.1;
        }
        p {
            margin: 0;
            color: var(--muted);
            line-height: 1.65;
        }
        .steps {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            padding: 18px 30px 0;
        }
        .step-dot {
            height: 4px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
        }
        .step-dot.active {
            background: var(--accent);
        }
        .reset-body {
            padding: 28px 30px 30px;
        }
        .panel {
            display: none;
        }
        .panel.active {
            display: block;
        }
        .form-group {
            margin-bottom: 18px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #ffffff;
            font-size: 0.9rem;
            font-weight: 800;
        }
        .input-wrap {
            position: relative;
        }
        .input-wrap i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--accent);
        }
        input {
            width: 100%;
            min-height: 54px;
            padding: 14px 16px 14px 46px;
            border: 1px solid var(--line);
            border-radius: 8px;
            outline: 0;
            background: rgba(255, 255, 255, 0.06);
            color: #ffffff;
        }
        input::placeholder {
            color: rgba(184, 190, 202, 0.8);
        }
        input:focus {
            border-color: rgba(255, 107, 0, 0.78);
            box-shadow: 0 0 0 4px rgba(255, 107, 0, 0.14);
        }
        .message {
            display: none;
            margin-bottom: 18px;
            padding: 12px 14px;
            border-radius: 8px;
            font-weight: 700;
            line-height: 1.5;
        }
        .message.error {
            display: block;
            border: 1px solid rgba(255, 89, 89, 0.28);
            background: rgba(255, 89, 89, 0.1);
            color: #ffb9b9;
        }
        .message.success {
            display: block;
            border: 1px solid rgba(37, 211, 102, 0.28);
            background: rgba(37, 211, 102, 0.1);
            color: #a6f4c5;
        }
        .actions {
            display: flex;
            gap: 12px;
            margin-top: 24px;
        }
        button {
            min-height: 52px;
            border: 0;
            border-radius: 8px;
            padding: 13px 18px;
            color: #ffffff;
            font-weight: 800;
        }
        .btn-main {
            flex: 1;
            background: linear-gradient(135deg, var(--accent), var(--accent-dark));
            box-shadow: 0 16px 34px rgba(255, 107, 0, 0.26);
        }
        .btn-secondary-local {
            background: rgba(255, 255, 255, 0.08);
            color: var(--text);
        }
        button:disabled {
            cursor: not-allowed;
            opacity: 0.65;
        }
    </style>
</head>
<body>
    <main class="reset-shell">
        <section class="reset-header">
            <div class="brand">
                <strong>MOTO<span>GP</span></strong>
                <a href="{{ route('loginuser') }}">Voltar ao login</a>
            </div>
            <h1>Recuperar senha</h1>
            <p>Informe seu e-mail, confirme o codigo enviado e cadastre uma nova senha.</p>
        </section>

        <div class="steps">
            <span class="step-dot active" data-dot="1"></span>
            <span class="step-dot" data-dot="2"></span>
            <span class="step-dot" data-dot="3"></span>
        </div>

        <section class="reset-body">
            <div id="message" class="message"></div>

            <div class="panel active" data-panel="1">
                <div class="form-group">
                    <label for="email">E-mail cadastrado</label>
                    <div class="input-wrap">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" placeholder="seu@email.com" autocomplete="email">
                    </div>
                </div>
                <div class="actions">
                    <button class="btn-main" id="btnSolicitar" type="button">
                        Enviar codigo
                    </button>
                </div>
            </div>

            <div class="panel" data-panel="2">
                <div class="form-group">
                    <label for="codigo">Codigo recebido</label>
                    <div class="input-wrap">
                        <i class="fas fa-key"></i>
                        <input type="text" id="codigo" placeholder="000000" maxlength="6" autocomplete="one-time-code">
                    </div>
                </div>
                <div class="actions">
                    <button class="btn-secondary-local" type="button" data-back="1">Voltar</button>
                    <button class="btn-main" id="btnVerificar" type="button">
                        Confirmar codigo
                    </button>
                </div>
            </div>

            <div class="panel" data-panel="3">
                <div class="form-group">
                    <label for="senha">Nova senha</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="senha" placeholder="Minimo 6 caracteres" autocomplete="new-password">
                    </div>
                </div>
                <div class="form-group">
                    <label for="senha_confirmation">Confirmar senha</label>
                    <div class="input-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="senha_confirmation" placeholder="Digite novamente" autocomplete="new-password">
                    </div>
                </div>
                <div class="actions">
                    <button class="btn-secondary-local" type="button" data-back="2">Voltar</button>
                    <button class="btn-main" id="btnRedefinir" type="button">
                        Alterar senha
                    </button>
                </div>
            </div>
        </section>
    </main>

    <script>
        $(function () {
            function showStep(step) {
                $(".panel").removeClass("active");
                $('.panel[data-panel="' + step + '"]').addClass("active");
                $(".step-dot").removeClass("active");
                $(".step-dot").each(function () {
                    if (Number($(this).data("dot")) <= step) {
                        $(this).addClass("active");
                    }
                });
            }

            function showMessage(type, text) {
                $("#message").removeClass("error success").addClass(type).text(text);
            }

            function clearMessage() {
                $("#message").removeClass("error success").text("");
            }

            function requestButton(button, loading) {
                button.prop("disabled", loading);
                button.text(loading ? "Aguarde..." : button.data("original-text"));
            }

            $("button").each(function () {
                $(this).data("original-text", $(this).text().trim());
            });

            $('[data-back]').click(function () {
                clearMessage();
                showStep(Number($(this).data("back")));
            });

            $("#btnSolicitar").click(function () {
                const button = $(this);
                clearMessage();
                requestButton(button, true);

                $.ajax({
                    url: "/api/recuperar_senha/solicitar_codigo",
                    method: "POST",
                    dataType: "json",
                    data: {
                        email: $("#email").val()
                    },
                    success: function () {
                        showMessage("success", "Codigo enviado. Verifique seu e-mail.");
                        showStep(2);
                    },
                    error: function (xhr) {
                        showMessage("error", xhr.responseJSON?.msg || "Nao foi possivel enviar o codigo.");
                    },
                    complete: function () {
                        requestButton(button, false);
                    }
                });
            });

            $("#btnVerificar").click(function () {
                const button = $(this);
                clearMessage();
                requestButton(button, true);

                $.ajax({
                    url: "/api/recuperar_senha/verificar_codigo",
                    method: "POST",
                    dataType: "json",
                    data: {
                        email: $("#email").val(),
                        codigo: $("#codigo").val()
                    },
                    success: function () {
                        showMessage("success", "Codigo confirmado. Crie sua nova senha.");
                        showStep(3);
                    },
                    error: function (xhr) {
                        showMessage("error", xhr.responseJSON?.msg || "Codigo invalido ou expirado.");
                    },
                    complete: function () {
                        requestButton(button, false);
                    }
                });
            });

            $("#btnRedefinir").click(function () {
                const button = $(this);
                clearMessage();

                if ($("#senha").val() !== $("#senha_confirmation").val()) {
                    showMessage("error", "As senhas nao conferem.");
                    return;
                }

                requestButton(button, true);

                $.ajax({
                    url: "/api/recuperar_senha/redefinir",
                    method: "POST",
                    dataType: "json",
                    data: {
                        email: $("#email").val(),
                        codigo: $("#codigo").val(),
                        senha: $("#senha").val(),
                        senha_confirmation: $("#senha_confirmation").val()
                    },
                    success: function () {
                        showMessage("success", "Senha alterada com sucesso. Redirecionando para o login...");

                        setTimeout(function () {
                            window.location.href = "{{ route('loginuser') }}";
                        }, 1400);
                    },
                    error: function (xhr) {
                        showMessage("error", xhr.responseJSON?.msg || "Nao foi possivel alterar a senha.");
                    },
                    complete: function () {
                        requestButton(button, false);
                    }
                });
            });
        });
    </script>
</body>
</html>
