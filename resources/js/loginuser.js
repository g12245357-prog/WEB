import { showToast } from "./ui-toast";

$(document).ready(function () {
    $("#meu").click(function () {
        $.ajax({
            url: "/api/login_novo",
            method: "POST",
            data: {
                senha: $("#senha").val(),
                email: $("#email").val(),
            },

            success: function (response) {
                console.log(response);

                if (response.msg === "autenticacao_ativa") {
                    sessionStorage.setItem("auth_email", $("#email").val());
                    showToast("Enviamos o codigo para o seu email.", "info", "Autenticacao de dois fatores");

                    setTimeout(function () {
                        window.location.href = "/digita_codigo";
                    }, 1000);

                    return;
                }

                if (response.erro === "n") {
                    showToast("Redirecionando para a pagina inicial.", "success", "Login realizado");
                    $.cookie("token", response.token, { expires: 7 });

                    setTimeout(function () {
                        window.location.href = "/home";
                    }, 2000);

                    return;
                }

                showToast("Confira seu e-mail e senha e tente novamente.", "error", "Dados incorretos");
            },

            error: function () {
                showToast("Nao foi possivel fazer login. Confira os dados e tente novamente.", "error");
            },
        });
    });
});
