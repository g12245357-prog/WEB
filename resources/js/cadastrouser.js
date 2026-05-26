import { showToast } from "./ui-toast";

$(document).ready(function () {
    $("#meu").click(function () {
        $.ajax({
            url: "/api/cadastro_de_usuario",
            method: "POST",
            data: {
                genero: $("#genero").val(),
                nascimento: $("#nascimento").val(),
                telefone: $("#telefone").val(),
                senha: $("#senha").val(),
                email: $("#email").val(),
                nome: $("#nome").val(),
            },

            success: function () {
                showToast("Cadastro realizado com sucesso. Agora faca login.", "success", "Conta criada");

                setTimeout(function () {
                    window.location.href = "/loginuser";
                }, 1300);
            },

            error: function () {
                showToast("Nao foi possivel realizar o cadastro. Confira os dados e tente novamente.", "error");
            },
        });
    });
});
