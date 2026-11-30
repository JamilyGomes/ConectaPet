
const modalRecusa = document.getElementById("modalRecusa");

let linhaSelecionada = null;


/* ABRIR MODAL */

document.querySelectorAll(".recusar-mod")
    .forEach(botao => {

        botao.addEventListener("click", function () {

            // guarda a linha clicada
            linhaSelecionada = this.closest(".linha-mod");

            // abre modal
            modalRecusa.style.display = "flex";

        });

    });


/* FECHAR BOTÃO */

document
    .getElementById("fecharRecusa")
    .addEventListener("click", function () {

        modalRecusa.style.display = "none";

    });


/* FECHAR CLICANDO FORA */

modalRecusa.addEventListener("click", function (e) {

    if (e.target === modalRecusa) {

        modalRecusa.style.display = "none";

    }

});


/* CONFIRMAR */

/* CONFIRMAR RECUSA */

document.querySelector(".confirmar-recusa-mod").addEventListener("click", async function (e) {

    e.preventDefault();

    if (!linhaSelecionada) return;

    const idAnimal = linhaSelecionada.dataset.idAnimal;
    const status = linhaSelecionada.querySelector(".status-mod");
    const textarea = document.querySelector(".caixa-recusa-mod textarea");

    const checkSelecionado = document.querySelectorAll(".motivos-mod input:checked");

    const motivos = Array.from(checkSelecionado).map(item => item.value);

    const observacao = textarea.value.trim();

    if (motivos.length === 0 && observacao === "") {
        alert("Selecione um motivo ou escreva uma observação.");
        return;
    }

    try {

        const resposta = await fetch(
            "../../../../verificacoes/mod/atualizar-publicacao.php",
            {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    id_animal: idAnimal,
                    status: "Recusado",
                    motivos: motivos,
                    observacao: observacao
                })
            }
        );

        const resultado = await resposta.json();

        if (!resposta.ok || !resultado.sucesso) {
            alert(resultado.erro || "Não foi possível recusar a publicação.");
            return;
        }

        status.textContent = "Recusado";

        status.classList.remove("pendente-mod", "aprovado-mod");
        status.classList.add("recusado-mod");

        document.querySelectorAll(".motivos-mod input").forEach(input => {
            input.checked = false;
        });

        textarea.value = "";

        modalRecusa.style.display = "none";

        alert("Publicação recusada com sucesso!");

    } catch (erro) {

        console.error(erro);
        alert("Erro ao comunicar com o servidor.");

    }

});

/* APROVAR PUBLICAÇÃO */

document.querySelectorAll(".aprovar-mod")
    .forEach(botao => {

        botao.addEventListener("click", async function () {

            const linha = this.closest(".linha-mod");

            const idAnimal = linha.dataset.idAnimal;

            try {

                const resposta = await fetch(
                    "../../../../verificacoes/mod/atualizar-publicacao.php",
                    {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify({
                            id_animal: idAnimal,
                            status: "Aprovado"
                        })
                    }
                );

                const resultado = await resposta.json();

                if (!resposta.ok || !resultado.sucesso) {
                    alert(resultado.erro || "Não foi possível aprovar a publicação.");
                    return;
                }

                const status = linha.querySelector(".status-mod");

                status.textContent = "Aprovado";

                status.classList.remove(
                    "pendente-mod",
                    "recusado-mod"
                );

                status.classList.add("aprovado-mod");

                alert("Publicação aprovada com sucesso!");

            } catch (erro) {

                console.error(erro);
                alert("Erro ao comunicar com o servidor.");

            }

        });

    });


/* MODAL VISUALIZAR */

const modalPublicacao = document.getElementById("modalPublicacao");

document.querySelectorAll(".visualizar-mod").forEach(botao => {

    botao.addEventListener("click", async function (e) {

        e.preventDefault();

        const linha = this.closest(".publicacao-linha-mod");
        const idAnimal = linha.dataset.idAnimal;

        try {

            const resposta = await fetch(
                `../../../../verificacoes/mod/buscar-detalhes-publicacao.php?id_animal=${idAnimal}`
            );

            const resultado = await resposta.json();

            if (!resposta.ok || !resultado.sucesso) {
                alert(resultado.erro || "Não foi possível carregar a publicação.");
                return;
            }

            const animal = resultado.animal;

            const preencher = (id, valor) => {
                document.getElementById(id).textContent =
                    valor !== null && valor !== "" ? valor : "Não informado";
            };

            const fotoAnimal = animal.foto
                ? "/ConectaPet/" + animal.foto.replace(/^\/+/, "")
                : "/ConectaPet/app/Views/assets/img/dog-card.png";

            const fotoPerfil = animal.foto_perfil
                ? "/ConectaPet/" + animal.foto_perfil.replace(/^\/+/, "")
                : "/ConectaPet/app/Views/assets/img/car.jpg";

            document.getElementById("publicacaoFotoAnimal").src = fotoAnimal;
            document.getElementById("publicacaoFotoPerfil").src = fotoPerfil;

            preencher("publicacaoNome", animal.nome);
            preencher("publicacaoRaca", animal.raca);
            preencher("publicacaoTipo", animal.tipo_animal);
            preencher("publicacaoIdade", animal.idade_aproximada);
            preencher("publicacaoGenero", animal.genero);
            preencher("publicacaoVacinado", animal.vacinado);
            preencher("publicacaoPeso", animal.peso);
            preencher("publicacaoCastrado", animal.castrado);
            preencher("publicacaoMensagem", animal.mensagem);

            preencher("publicacaoAutor", animal.autor);
            preencher("publicacaoEmail", animal.email);
            preencher("publicacaoTelefone", animal.telefone);
            preencher("publicacaoLocalizacao", animal.localizacao);

            modalPublicacao.style.display = "flex";

        } catch (erro) {

            console.error(erro);
            alert("Erro ao buscar os dados da publicação.");

        }

    });

});

document.getElementById("fecharPublicacao").addEventListener("click", function () {
    modalPublicacao.style.display = "none";
});

modalPublicacao.addEventListener("click", function (e) {
    if (e.target === modalPublicacao) {
        modalPublicacao.style.display = "none";
    }
});



/* MODAL FORMULÁRIO */

const modalFormulario = document.getElementById("modalFormulario");

async function abrirModalFormulario(botao) {

    const linha = botao.closest(".publicacao-linha-mod");
    const idAnimal = linha.dataset.idAnimal;

    try {

        const resposta = await fetch(
            `../../../../verificacoes/mod/buscar-questionario-publicacao.php?id_animal=${idAnimal}`
        );

        const resultado = await resposta.json();

        if (!resposta.ok || !resultado.sucesso) {
            alert(resultado.erro || "Não foi possível carregar o questionário.");
            return;
        }

        const q = resultado.questionario;

        const preencher = (id, valor) => {
            document.getElementById(id).textContent =
                valor !== null && valor !== ""
                    ? valor
                    : "Não informado";
        };

        // DADOS DO ANIMAL
        preencher("qPubNome", q.nome);
        preencher("qPubRaca", q.raca);
        preencher("qPubTipo", q.tipo_animal);
        preencher("qPubGenero", q.genero);
        preencher("qPubVacinado", q.vacinado);
        preencher("qPubPeso", q.peso);
        preencher("qPubCastrado", q.castrado);

        // COMPORTAMENTO
        preencher("qPubInteracao", q.interacao_pessoas);
        preencher("qPubDetalhesInteracao", q.detalhes_interacao);
        preencher("qPubConvivencia", q.convivencia_animais);
        preencher("qPubEspecies", q.especies_convivencia);
        preencher("qPubCriancas", q.convivencia_criancas);
        preencher("qPubAmbiente", q.ambiente);
        preencher("qPubCuidados", q.cuidados_especiais);
        preencher("qPubSaude", q.detalhes_saude);

        // HISTÓRICO
        preencher("qPubMotivo", q.motivo_doacao);
        preencher("qPubDetalhesMotivo", q.detalhes_motivo);
        preencher("qPubAquisicao", q.como_adquiriu);
        preencher("qPubDetalhesAquisicao", q.detalhes_aquisicao);
        preencher("qPubTempo", q.tempo_com_animal);

        // CUIDADOS E COMPROMISSOS
        preencher("qPubItens", q.itens);
        preencher("qPubVeterinario", q.veterinario);
        preencher("qPubInfoAdicional", q.info_adicional);
        preencher("qPubAtualizacoes", q.atualizacoes);

        modalFormulario.style.display = "flex";

    } catch (erro) {

        console.error(erro);
        alert("Erro ao buscar o questionário.");

    }
}

function fecharModalFormulario() {
    modalFormulario.style.display = "none";
}

modalFormulario.addEventListener("click", function (e) {

    if (e.target === modalFormulario) {
        fecharModalFormulario();
    }

});

window.abrirModalFormulario = abrirModalFormulario;
window.fecharModalFormulario = fecharModalFormulario;


/* FILTRAR PUBLICAÇÕES */

const filtroStatus = document.getElementById("filtroStatus");

filtroStatus.addEventListener("change", function () {

    const statusSelecionado = this.value;

    document.querySelectorAll(".publicacao-linha-mod").forEach(linha => {

        const status = linha.querySelector(".status-mod").textContent.trim();

        if (statusSelecionado === "todos" || status === statusSelecionado) {
            linha.style.display = "grid";
        } else {
            linha.style.display = "none";
        }

    });

});
