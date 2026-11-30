
document.addEventListener('DOMContentLoaded', function () {

    const formChat = document.getElementById('formChat');
    const mensagensChat = document.getElementById('chatMensagens');

    const administradores = document.querySelectorAll('.item-moderador');

    const idAdmInput = document.getElementById('id_adm');
    const nomeAdministrador = document.getElementById('nomeAdministrador');

    const campoMensagem = document.getElementById('mensagem');
    const btnEnviar = document.getElementById('btnEnviar');

    const chatContainer = document.querySelector('.chat-container');
    const idMod = Number(chatContainer.dataset.idMod);

    let idAdmSelecionado = null;


    // CARREGAR HISTÓRICO
    async function carregarMensagens() {

        if (!idAdmSelecionado) {
            return;
        }

        try {

            const resposta = await fetch(
                `../../../../verificacoes/mod/buscar-mensagens-chat.php?id_adm=${idAdmSelecionado}`
            );

            const mensagens = await resposta.json();

            mensagensChat.innerHTML = '';

            if (!Array.isArray(mensagens) || mensagens.length === 0) {

                mensagensChat.innerHTML =
                    '<p>Nenhuma mensagem ainda. Inicie a conversa!</p>';

                return;
            }

            mensagens.forEach(msg => {

                const minhaMensagem =
                    Number(msg.id_remetente) === idMod;

                const div = document.createElement('div');

                div.classList.add('mensagem-chat');

                div.classList.add(
                    minhaMensagem
                        ? 'mensagem-enviada'
                        : 'mensagem-recebida'
                );

                const nome = document.createElement('strong');
                nome.textContent = msg.nome_remetente;

                const texto = document.createElement('p');
                texto.textContent = msg.mensagem;

                const data = document.createElement('span');
                data.textContent = new Date(
                    msg.data_envio
                ).toLocaleString('pt-BR');

                div.appendChild(nome);
                div.appendChild(texto);
                div.appendChild(data);

                mensagensChat.appendChild(div);

            });

            mensagensChat.scrollTop = mensagensChat.scrollHeight;

        } catch (erro) {

            console.error('Erro ao carregar mensagens:', erro);

        }

    }


    // SELECIONAR ADMINISTRADOR
    administradores.forEach(botao => {

        botao.addEventListener('click', function () {

            administradores.forEach(item => {
                item.classList.remove('ativo');
            });

            this.classList.add('ativo');

            idAdmSelecionado = this.dataset.id;

            idAdmInput.value = idAdmSelecionado;

            nomeAdministrador.textContent = this.dataset.nome;

            campoMensagem.disabled = false;
            btnEnviar.disabled = false;

            mensagensChat.innerHTML =
                '<p>Carregando conversa...</p>';

            carregarMensagens();

        });

    });


    // ENVIAR MENSAGEM
    formChat.addEventListener('submit', async function (e) {

        e.preventDefault();

        if (!idAdmSelecionado) {
            return;
        }

        const dados = new FormData(formChat);

        try {

            const resposta = await fetch(
                '../../../../verificacoes/mod/enviar-mensagem-chat.php',
                {
                    method: 'POST',
                    body: dados
                }
            );

            const resultado = await resposta.json();

            if (resultado.sucesso) {

                campoMensagem.value = '';

                carregarMensagens();

            } else {

                alert(resultado.mensagem);

            }

        } catch (erro) {

            alert('Erro ao enviar mensagem.');

            console.error(erro);

        }

    });


    // ATUALIZAR CONVERSA A CADA 3 SEGUNDOS
    setInterval(carregarMensagens, 3000);

});
