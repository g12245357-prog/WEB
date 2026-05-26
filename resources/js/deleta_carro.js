$(document).ready(function () {
    $("#meu").click(function () {
        const confirmou = confirm("Tem certeza que deseja deletar esta moto?");

        if (!confirmou) {
            return;
        }

        $.ajax({
            url: "/api/deletar_carro",
            method: "DELETE",
            data: {
                id_carro: $("#id_carro").val(),
            },
            success: function (res) {
                alert("Deletado com sucesso");
                console.log(res);
                window.location.href = "/home";
            },
            error: function (xhr) {
                const mensagem = xhr.responseJSON?.message || "Erro ao deletar.";
                alert(mensagem);
            },
        });
    });
});
