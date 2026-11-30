document.addEventListener('DOMContentLoaded', function () {

    const botoesModeradores = document.querySelectorAll('.item-moderador');
    const mensagensChat = document.getElementById('chatMensagens');
    const formChat = document.getElementById('formChat');
    const idModInput = document.getElementById('id_mod');

    // CARREGAR MENSAGENS
    async function carregarMensagens() {

        const idMod = idModInput.value;

        if (!idMod) return;

        try {

            const resposta = await fetch(
                `../../../../verificacoes/adm/buscar-mensagens-chat-adm.php?id_mod=${idMod}`
            );

            const mensagens = await resposta.json();

            mensagensChat.innerHTML = '';

            if (mensagens.length === 0) {
                mensagensChat.innerHTML = '<p>Nenhuma mensagem encontrada.</p>';
                return;
            }

            mensagens.forEach(msg => {

                const minhaMensagem =
                    Number(msg.id_remetente) !== Number(idMod);

                const div = document.createElement('div');

                div.classList.add('mensagem-chat');
                div.classList.add(
                    minhaMensagem ? 'mensagem-enviada' : 'mensagem-recebida'
                );

                const nome = document.createElement('strong');
                nome.textContent = msg.nome_remetente;

                const texto = document.createElement('p');
                texto.textContent = msg.mensagem;

                const data = document.createElement('span');
                data.textContent = new Date(msg.data_envio).toLocaleString('pt-BR');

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

    // SELECIONAR MODERADOR
    botoesModeradores.forEach(botao => {

        botao.addEventListener('click', function () {

            botoesModeradores.forEach(b => b.classList.remove('ativo'));

            this.classList.add('ativo');

            idModInput.value = this.dataset.id;

            carregarMensagens();

        });

    });

    // ENVIAR RESPOSTA
    formChat.addEventListener('submit', async function (e) {

        e.preventDefault();

        if (!idModInput.value) {
            alert('Selecione um moderador primeiro.');
            return;
        }

        const dados = new FormData(formChat);

        try {

            const resposta = await fetch(
                '../../../../verificacoes/adm/enviar-mensagem-chat-adm.php',
                {
                    method: 'POST',
                    body: dados
                }
            );

            const resultado = await resposta.json();

            if (resultado.sucesso) {

                document.getElementById('mensagem').value = '';

                carregarMensagens();

            } else {

                alert(resultado.mensagem);

            }

        } catch (erro) {

            alert('Erro ao enviar resposta.');
            console.error(erro);

        }

    });

    // ATUALIZAR CONVERSA A CADA 3 SEGUNDOS
    setInterval(carregarMensagens, 3000);

});