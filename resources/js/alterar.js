$(document).ready(function () {
    $("#meu").click(function () {
        $.ajax({
            url: "/api/alterar_carro",
            method: "PUT",
            data: {
                id_carro: $("#id_carro").val(),
                modelo: $("#modelo").val(),
                cor: $("#cor").val(),
                ano: $("#ano").val(),
                placa: $("#placa").val(),
                dono: $("#dono").val(),
                valor: $("#valor").val(),
                potencia: $("#potencia").val(),
                tipo_gasolina: $("#tipo_gasolina").val(),
                fabricante: $("#fabricante").val(),
                sobre: $("#sobre").val(),
                img: $("#img").val(),
            },
            success: function (res) {
                alert("Alterado com sucesso");
                console.log(res);
                window.location.href = "/home";
            },
            error: function (xhr) {
                const mensagem = xhr.responseJSON?.message || "Erro ao alterar.";
                alert(mensagem);
            },
        });
    });
});
