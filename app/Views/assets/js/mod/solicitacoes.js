
function abrirModalAdocao() {
    document.getElementById('modalAdocaoPi').style.display = 'flex';
}

function fecharModalAdocao() {
    document.getElementById('modalAdocaoPi').style.display = 'none';
}

function abrirModalRecusa() {
    document.getElementById("modalRecusaAdocao").style.display = "flex";
}

function fecharModalRecusa() {
    document.getElementById("modalRecusaAdocao").style.display = "none";
}

function abrirModalQuestionario() {
    document.getElementById("modalQuestionario").style.display = "flex";
}

function fecharModalQuestionario() {
    document.getElementById("modalQuestionario").style.display = "none";
}

document.addEventListener("DOMContentLoaded", function () {

    let linhaSelecionadaAdocao = null;
    let linhaDetalhesAdocao = null;

    // PREENCHER OS DADOS DOS MODAIS
    function preencherCampo(id, valor) {
        const campo = document.getElementById(id);

        if (campo) {
            campo.textContent =
                valor !== null && valor !== undefined && valor !== ""
                    ? valor
                    : "Não informado";
        }
    }

    // BUSCAR DADOS DA SOLICITAÇÃO
    async function carregarDetalhes(linha) {

        if (!linha) return;

        linhaDetalhesAdocao = linha;

        try {

            const resposta = await fetch(
                "/ConectaPet/verificacoes/mod/buscar-detalhes-solicitacao.php?id_solicitacao=" +
                encodeURIComponent(linha.dataset.id)
            );

            const resultado = await resposta.json();

            if (!resultado.sucesso) {
                alert(resultado.mensagem);
                return;
            }

            const dados = resultado.dados;

            // DADOS DO ADOTANTE
            preencherCampo("detalheNomeAdotante", dados.nome_adotante);
            preencherCampo("detalheEmailAdotante", dados.email_adotante);
            preencherCampo("detalheTelefoneAdotante", dados.telefone_adotante);
            preencherCampo("detalheCpfAdotante", dados.cpf_adotante);

            const fotoAdotante = document.getElementById("detalheFotoAdotante");

            if (fotoAdotante) {
                fotoAdotante.src = dados.foto_perfil
                    ? "/ConectaPet/" + dados.foto_perfil.replace(/^\/+/, "")
                    : "/ConectaPet/app/Views/assets/img/car.jpg";
            }

            // DADOS DO ANIMAL
            preencherCampo("detalheNomeAnimal", dados.nome_animal);
            preencherCampo("detalheTipoAnimal", dados.tipo_animal);
            preencherCampo("detalheIdadeAnimal", dados.idade_aproximada);

            const fotoAnimal = document.getElementById("detalheFotoAnimal");

            if (fotoAnimal) {
                fotoAnimal.src = dados.foto_animal
                    ? "/ConectaPet/" + dados.foto_animal.replace(/^\/+/, "")
                    : "/ConectaPet/app/Views/assets/img/dog-card.png";
            }

            // DADOS DO QUESTIONÁRIO - RESIDÊNCIA
            preencherCampo(
                "qTipoResidencia",
                dados.tipo_residencia === "Outro" && dados.outro_tipo
                    ? dados.outro_tipo
                    : dados.tipo_residencia
            );
            preencherCampo("qSituacaoImovel", dados.situacao_imovel);
            preencherCampo("qPossuiAnimais", dados.possui_animais);
            preencherCampo("qPermiteAnimais", dados.permite_animais);
            preencherCampo("qEstrutura", dados.estrutura);

            // FAMÍLIA
            preencherCampo("qQuantidadePessoas", dados.quantidade_pessoas);
            preencherCampo("qCriancas", dados.criancas);
            preencherCampo("qNumeroCriancas", dados.numero_criancas);
            preencherCampo("qTodosConcordam", dados.todos_concordam);

            // EXPERIÊNCIA COM ANIMAIS
            preencherCampo("qTeveAnimais", dados.teve_animais);
            preencherCampo("qExperienciaPossuiAnimais", dados.experiencia_possui_animais);
            preencherCampo("qDescricaoAnimais", dados.descricao_animais);
            preencherCampo("qAnimaisVacinados", dados.animais_vacinados);

            // ROTINA E CUIDADOS
            preencherCampo("qHorasSozinho", dados.horas_sozinho);
            preencherCampo("qResponsavel", dados.responsavel);
            preencherCampo("qCondicoes", dados.condicoes);

        } catch (erro) {

            console.error(erro);
            alert("Não foi possível carregar os dados da solicitação.");

        }
    }

    // ABRIR DETALHES E CARREGAR DADOS
    document.querySelectorAll(".visualizar-mod").forEach(botao => {

        botao.addEventListener("click", function () {

            const linha = this.closest(".solicitacao-pi-linha");

            carregarDetalhes(linha);
            abrirModalAdocao();

        });

    });

    // ABRIR QUESTIONÁRIO E CARREGAR DADOS
    document.querySelectorAll(".visualizar-questionario").forEach(botao => {

        botao.addEventListener("click", function () {

            const linha = this.closest(".solicitacao-pi-linha");

            carregarDetalhes(linha);
            abrirModalQuestionario();

        });

    });

    // ATUALIZAR SOLICITAÇÃO NO BANCO
    async function atualizarSolicitacao(linha, acao) {

        if (!linha) return;

        const dados = new FormData();

        dados.append("id_solicitacao", linha.dataset.id);
        dados.append("acao", acao);

        try {

            const resposta = await fetch(
                "/ConectaPet/verificacoes/mod/atualizar-solicitacao.php",
                {
                    method: "POST",
                    body: dados
                }
            );

            const resultado = await resposta.json();

            if (!resultado.sucesso) {
                alert(resultado.mensagem);
                return false;
            }

            const status = linha.querySelector(".solicitacao-pi-status");

            if (status) {

                status.textContent = acao === "aprovar" ? "Aprovado" : "Recusado";

                status.classList.remove("pendente", "aprovado", "recusado");

                status.classList.add(
                    acao === "aprovar" ? "aprovado" : "recusado"
                );

            }

            alert(resultado.mensagem);

            return true;

        } catch (erro) {

            console.error(erro);
            alert("Não foi possível atualizar a solicitação.");

            return false;
        }
    }

    // RECUSAR PELA TABELA
    const modalRecusaAdocao = document.getElementById("modalRecusaAdocao");

    document.querySelectorAll(".recusar-mod").forEach(botao => {

        botao.addEventListener("click", function () {

            linhaSelecionadaAdocao = this.closest(".solicitacao-pi-linha");

            abrirModalRecusa();

        });

    });

    // FECHAR RECUSA
    const fecharRecusa = document.getElementById("fecharRecusaAdocao");

    if (fecharRecusa) {
        fecharRecusa.addEventListener("click", fecharModalRecusa);
    }

    if (modalRecusaAdocao) {
        modalRecusaAdocao.addEventListener("click", function (e) {

            if (e.target === modalRecusaAdocao) {
                fecharModalRecusa();
            }

        });
    }

    // CONFIRMAR RECUSA
    const confirmarRecusa = document.querySelector(".confirmar-recusa-adocao");

    if (confirmarRecusa) {

        confirmarRecusa.addEventListener("click", async function () {

            const atualizado = await atualizarSolicitacao(
                linhaSelecionadaAdocao,
                "recusar"
            );

            if (atualizado) {
                fecharModalRecusa();
                linhaSelecionadaAdocao = null;
            }

        });

    }

    // APROVAR PELA TABELA
    document.querySelectorAll(".aprovar-mod").forEach(botao => {

        botao.addEventListener("click", async function () {

            const linha = this.closest(".solicitacao-pi-linha");

            await atualizarSolicitacao(linha, "aprovar");

        });

    });

    // APROVAR PELO MODAL DE DETALHES
    const botaoAprovarModal = document.querySelector(".btn-aprovar-pi");

    if (botaoAprovarModal) {

        botaoAprovarModal.addEventListener("click", async function () {

            const atualizado = await atualizarSolicitacao(
                linhaDetalhesAdocao,
                "aprovar"
            );

            if (atualizado) {
                fecharModalAdocao();
                linhaDetalhesAdocao = null;
            }

        });

    }

    // RECUSAR PELO MODAL DE DETALHES
    const botaoRecusarModal = document.querySelector(".btn-recusar-pi");

    if (botaoRecusarModal) {

        botaoRecusarModal.addEventListener("click", function () {

            if (!linhaDetalhesAdocao) return;

            linhaSelecionadaAdocao = linhaDetalhesAdocao;

            fecharModalAdocao();
            abrirModalRecusa();

        });

    }

});
