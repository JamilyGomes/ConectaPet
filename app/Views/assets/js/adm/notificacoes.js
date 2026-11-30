document.addEventListener("DOMContentLoaded", function () {

    const notificacoes = document.querySelectorAll(".card-noti");
    const filtro = document.querySelector(".filtro");
    const painelDetalhes = document.getElementById("conteudoDetalhes");

    // Selecionar notificação
    notificacoes.forEach(function (notificacao) {

        notificacao.addEventListener("click", function () {

            // Remove seleção anterior
            notificacoes.forEach(function (card) {
                card.classList.remove("selecionado");
            });

            // Destaca a notificação selecionada
            notificacao.classList.add("selecionado");

            // Captura os dados do card
            const icone = notificacao.querySelector("i").className;
            const titulo = notificacao.querySelector("h4").textContent;
            const mensagem = notificacao.querySelector("p").textContent;
            const data = notificacao.querySelector("span").textContent;
            const tipo = notificacao.dataset.tipo;

            // Marca a notificação como lida no banco
            if (notificacao.dataset.lida === "0") {

                const dados = new FormData();
                dados.append("id_notificacao", notificacao.dataset.id);

                fetch("../../../../verificacoes/mod/marcar-notificacao-lida.php", {
                    method: "POST",
                    body: dados
                })
                    .then(response => response.json())
                    .then(resultado => {

                        if (resultado.sucesso) {
                            notificacao.dataset.lida = "1";
                            notificacao.classList.remove("ativo");
                        }

                    })
                    .catch(erro => {
                        console.error("Erro ao marcar notificação como lida:", erro);
                    });

            }

            // Monta o painel de detalhes
            painelDetalhes.innerHTML = `
                <div class="icone-detalhe">
                    <i class="${icone}"></i>
                </div>

                <h2></h2>

                <p></p>

                <div class="info-extra">
                    <span></span>
                    <span></span>
                </div>
            `;

            painelDetalhes.querySelector("h2").textContent = titulo;
            painelDetalhes.querySelector("p").textContent = mensagem;

            const informacoes = painelDetalhes.querySelectorAll(".info-extra span");

            informacoes[0].textContent = "Tipo: " + tipo;
            informacoes[1].textContent = "Data: " + data;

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