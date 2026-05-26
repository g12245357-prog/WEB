$(document).ready(function () {
    const emailSalvo = sessionStorage.getItem("auth_email");

    if (emailSalvo) {
        $("#email").val(emailSalvo);
    }

    $("#enviar_codigo").click(function () {
        $.ajax({
            type: "GET",
            url: "/api/enviar_codigo",
            data: {
                codigo: $("#codigo").val(),
                email: $("#email").val(),
            },
            dataType: "json",

            success: function (response) {
                if (response.erro === "n") {
                    $.cookie("token", response.token, { expires: 7 });
                    sessionStorage.removeItem("auth_email");
                    alert("Codigo correto! Redirecionando para a pagina inicial...");

                    setTimeout(function () {
                        window.location.href = "/home";
                    }, 1000);
                }
            },

            error: function () {
                alert("Codigo invalido ou expirado. Confira o codigo e tente novamente.");
            },
        });
    });
});
