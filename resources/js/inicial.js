$(document).ready(function () {
    $("#meu").click(function () {
        $.ajax({
            url: "/api/salva_carro",
            method: "POST",
            data: {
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
            success: function () {
                alert("Salvo com sucesso");
                window.location.href = "/dashboard";
            },
            error: function (xhr) {
                const mensagem = xhr.responseJSON?.message || "Erro ao salvar.";
                alert(mensagem);
            },
        });
    });
});
