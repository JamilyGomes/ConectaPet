document.addEventListener("DOMContentLoaded", function () {

    const notificacoes = document.querySelectorAll(".card-noti");
    const filtro = document.querySelector(".filtro");

    const iconeDetalhe = document.querySelector(".icone-detalhe i");
    const tituloDetalhe = document.querySelector(".conteudo-detalhes h2");
    const textoDetalhe = document.querySelector(".conteudo-detalhes > p");
    const tipoDetalhe = document.querySelector(".info-extra span:first-child");
    const dataDetalhe = document.querySelector(".info-extra span:last-child");

    // Selecionar notificação
    notificacoes.forEach(function (notificacao) {

        notificacao.addEventListener("click", async function () {

            notificacoes.forEach(function (card) {
                card.classList.remove("ativo");
            });

            notificacao.classList.add("ativo");

            const icone = notificacao.querySelector("i").className;
            const titulo = notificacao.querySelector("h4").textContent;
            const texto = notificacao.querySelector("p").textContent;
            const data = notificacao.querySelector("span").textContent;
            const tipo = notificacao.dataset.tipo;
            
            // Marcar notificação como lida no banco
            if (notificacao.dataset.lida === "0") {

                const dados = new FormData();
                dados.append("id_notificacao", notificacao.dataset.id);

                try {
                    const resposta = await fetch(
                        "../../../../verificacoes/mod/marcar-notificacao-lida.php",
                        {
                            method: "POST",
                            body: dados
                        }
                    );

                    const resultado = await resposta.json();

                    if (resposta.ok && resultado.sucesso) {
                        notificacao.dataset.lida = "1";
                    }

                } catch (erro) {
                    console.error("Erro ao marcar notificação como lida:", erro);
                }
            }

            // Atualizar detalhes
            iconeDetalhe.className = icone;
            tituloDetalhe.textContent = titulo;
            textoDetalhe.textContent = texto;

            tipoDetalhe.textContent = "Tipo: " + tipo;
            dataDetalhe.textContent = "Data: " + data;

        });

    });

    // Filtrar notificações
    filtro.addEventListener("change", function () {

        const categoriaSelecionada = filtro.value;

        notificacoes.forEach(function (notificacao) {

            const categoria = notificacao.dataset.tipo;

            if (
                categoriaSelecionada === "Todas" ||
                categoriaSelecionada === categoria
            ) {
                notificacao.style.display = "flex";
            } else {
                notificacao.style.display = "none";
            }

        });

    });

});