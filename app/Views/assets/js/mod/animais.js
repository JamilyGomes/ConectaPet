
document.addEventListener("DOMContentLoaded", function () {

    // ABRIR MODAL DE INFORMAÇÕES DO ANIMAL
    window.abrirModalAnimal = async function (idAnimal) {

        const modal = document.getElementById("modalAnimal");
        modal.style.display = "flex";

        document.getElementById("animalDataCadastro").textContent = "Carregando...";
        document.getElementById("animalStatus").textContent = "Carregando...";
        document.getElementById("animalNome").textContent = "Carregando...";
        document.getElementById("animalRaca").textContent = "Carregando...";
        document.getElementById("animalPorte").textContent = "Carregando...";
        document.getElementById("animalResponsavel").textContent = "Carregando...";
        document.getElementById("animalEmail").textContent = "Carregando...";
        document.getElementById("animalTelefone").textContent = "Carregando...";

        try {

            const resposta = await fetch(
                "./../../../../verificacoes/mod/buscar-detalhes-animal.php?id_animal=" + encodeURIComponent(idAnimal)
            );

            const resultado = await resposta.json();

            if (!resposta.ok || !resultado.sucesso) {
                alert(resultado.mensagem || "Não foi possível buscar os dados do animal.");
                return;
            }

            const animal = resultado.dados;

            document.getElementById("animalDataCadastro").textContent =
                animal.data_cadastro
                    ? new Date(animal.data_cadastro).toLocaleDateString("pt-BR")
                    : "Não informado";

            document.getElementById("animalStatus").textContent =
                animal.status || "Não informado";

            document.getElementById("animalNome").textContent =
                animal.nome || "Não informado";

            document.getElementById("animalRaca").textContent =
                animal.raca || "Não informado";

            document.getElementById("animalPorte").textContent =
                animal.porte || "Não informado";

            document.getElementById("animalResponsavel").textContent =
                animal.responsavel || "Não informado";

            document.getElementById("animalEmail").textContent =
                animal.email_responsavel || "Não informado";

            document.getElementById("animalTelefone").textContent =
                animal.telefone_responsavel || "Não informado";

        } catch (erro) {

            console.error(erro);
            alert("Erro ao buscar os dados do animal.");

        }
    };

    // FECHAR MODAL DE INFORMAÇÕES DO ANIMAL
    window.fecharModalAnimal = function () {
        document.getElementById("modalAnimal").style.display = "none";
    };

    // ABRIR MODAL DO QUESTIONÁRIO

    window.abrirModalQuestionarioAnimal = async function (idAnimal) {

        document.getElementById("modalQuestionarioAnimal").style.display = "flex";

        const campos = [
            "qAnimalNome", "qAnimalRaca", "qAnimalTipo",
            "qAnimalGenero", "qAnimalVacinado", "qAnimalPeso",
            "qAnimalCastrado", "qInteracao", "qDetalhesInteracao",
            "qConvivenciaAnimais", "qEspecies", "qCriancas",
            "qAmbiente", "qCuidadosEspeciais", "qDetalhesSaude",
            "qMotivoDoacao", "qDetalhesMotivo", "qComoAdquiriu",
            "qDetalhesAquisicao", "qTempoAnimal", "qItens",
            "qVeterinario", "qInfoAdicional", "qAtualizacoes"
        ];

        campos.forEach(id => {
            document.getElementById(id).textContent = "Carregando...";
        });

        try {

            const resposta = await fetch(
                "./../../../../verificacoes/mod/buscar-questionario-animal.php?id_animal=" +
                encodeURIComponent(idAnimal)
            );

            const resultado = await resposta.json();

            if (!resposta.ok || !resultado.sucesso) {
                alert(resultado.mensagem || "Não foi possível buscar o questionário.");
                return;
            }

            const animal = resultado.dados;

            function preencher(id, valor) {
                document.getElementById(id).textContent =
                    valor !== null && valor !== undefined && valor !== ""
                        ? valor
                        : "Não informado";
            }

            // DADOS DO ANIMAL
            preencher("qAnimalNome", animal.nome);
            preencher("qAnimalRaca", animal.raca);
            preencher("qAnimalTipo", animal.tipo_animal);
            preencher("qAnimalGenero", animal.genero);
            preencher("qAnimalVacinado", animal.vacinado);
            preencher("qAnimalPeso", animal.peso);
            preencher("qAnimalCastrado", animal.castrado);

            // COMPORTAMENTO
            preencher("qInteracao", animal.interacao_pessoas);
            preencher("qDetalhesInteracao", animal.detalhes_interacao);
            preencher("qConvivenciaAnimais", animal.convivencia_animais);
            preencher("qEspecies", animal.especies_convivencia);
            preencher("qCriancas", animal.convivencia_criancas);
            preencher("qAmbiente", animal.ambiente);
            preencher("qCuidadosEspeciais", animal.cuidados_especiais);
            preencher("qDetalhesSaude", animal.detalhes_saude);

            // HISTÓRICO
            preencher("qMotivoDoacao", animal.motivo_doacao);
            preencher("qDetalhesMotivo", animal.detalhes_motivo);
            preencher("qComoAdquiriu", animal.como_adquiriu);
            preencher("qDetalhesAquisicao", animal.detalhes_aquisicao);
            preencher("qTempoAnimal", animal.tempo_com_animal);

            // CUIDADOS E APOIO
            preencher("qItens", animal.itens);
            preencher("qVeterinario", animal.veterinario);
            preencher("qInfoAdicional", animal.info_adicional);
            preencher("qAtualizacoes", animal.atualizacoes);

        } catch (erro) {

            console.error(erro);
            alert("Erro ao buscar os dados do questionário.");

        }
    };


    // FECHAR MODAL DO QUESTIONÁRIO
    window.fecharModalQuestionarioAnimal = function () {
        document.getElementById("modalQuestionarioAnimal").style.display = "none";
    };

    // MARCAR ANIMAL COMO ADOTADO OU APROVADO
    document.querySelectorAll(".adotar-animal").forEach(botao => {

        botao.addEventListener("click", async function () {

            const idAnimal = this.dataset.id;

            const linha = this.closest(".adm-animal-linha");
            const status = linha.querySelector(".adm-status-animal");

            try {

                const resposta = await fetch(
                    "./../../../../verificacoes/mod/atualizar-status-animal.php",
                    {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded"
                        },
                        body: "id_animal=" + encodeURIComponent(idAnimal)
                    }
                );

                const resultado = await resposta.json();

                if (!resposta.ok || !resultado.sucesso) {
                    alert(resultado.mensagem || "Não foi possível atualizar o status.");
                    return;
                }

                status.textContent = resultado.status;

                if (resultado.status === "Adotado") {
                    status.classList.add("adotado");
                } else {
                    status.classList.remove("adotado");
                }

                alert("Status atualizado com sucesso!");

            } catch (erro) {

                console.error(erro);
                alert("Erro ao comunicar com o servidor.");

            }

        });

    });

});
