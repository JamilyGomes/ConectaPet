
document.addEventListener("DOMContentLoaded", function () {

    const modalEditar = document.getElementById("modalEditar");
    const abrirEditar = document.getElementById("abrirEditar");
    const fecharEditar = document.getElementById("fecharEditar");
    const formEditarPerfil = document.getElementById("formEditarPerfil");

    const nome = document.getElementById("editNome");
    const telefone = document.getElementById("telefone");
    const email = document.getElementById("editEmail");
    const senha = document.getElementById("senha");
    const confirmarSenha = document.getElementById("confirmarSenha");

    const perfilNome = document.getElementById("perfilNome");
    const perfilTelefone = document.getElementById("perfilTelefone");
    const perfilEmail = document.getElementById("perfilEmail");

    const inputFoto = document.getElementById("inputFoto");
    const previewFoto = document.getElementById("previewFoto");

    let fotoOriginal = previewFoto.src;


    // ABRIR MODAL
    abrirEditar.addEventListener("click", function () {

        modalEditar.style.display = "flex";

        nome.value = perfilNome.textContent.trim();
        telefone.value = perfilTelefone.textContent.trim();
        email.value = perfilEmail.textContent.trim();

        senha.value = "";
        confirmarSenha.value = "";

        inputFoto.value = "";

        fotoOriginal = previewFoto.src;

    });


    // FECHAR MODAL
    function fecharModal() {

        modalEditar.style.display = "none";

        formEditarPerfil.reset();

        nome.value = perfilNome.textContent.trim();
        telefone.value = perfilTelefone.textContent.trim();
        email.value = perfilEmail.textContent.trim();

        senha.value = "";
        confirmarSenha.value = "";

    }

    fecharEditar.addEventListener("click", fecharModal);

    modalEditar.addEventListener("click", function (e) {

        if (e.target === modalEditar) {
            fecharModal();
        }

    });


    // MÁSCARA DO TELEFONE
    telefone.addEventListener("input", function () {

        let valor = this.value.replace(/\D/g, "").substring(0, 11);

        if (valor.length > 10) {
            valor = valor.replace(
                /^(\d{2})(\d{5})(\d{4})$/,
                "($1) $2-$3"
            );
        } else if (valor.length > 6) {
            valor = valor.replace(
                /^(\d{2})(\d{4})(\d{0,4})$/,
                "($1) $2-$3"
            );
        } else if (valor.length > 2) {
            valor = valor.replace(
                /^(\d{2})(\d+)$/,
                "($1) $2"
            );
        } else if (valor.length > 0) {
            valor = "(" + valor;
        }

        this.value = valor;

    });


    // MOSTRAR E OCULTAR SENHA
    window.toggleSenha = function (id, icone) {

        const input = document.getElementById(id);

        if (input.type === "password") {

            input.type = "text";
            icone.textContent = "visibility_off";

        } else {

            input.type = "password";
            icone.textContent = "visibility";

        }

    };



    // ALTERAR FOTO DIRETAMENTE PELA CÂMERA
    inputFoto.addEventListener("change", async function () {

        const arquivo = this.files[0];

        if (!arquivo) return;

        if (!arquivo.type.startsWith("image/")) {
            alert("Selecione uma imagem válida.");
            this.value = "";
            return;
        }

        if (arquivo.size > 3 * 1024 * 1024) {
            alert("A foto deve ter no máximo 3 MB.");
            this.value = "";
            return;
        }

        const dados = new FormData();
        dados.append("foto", arquivo);

        try {

            const resposta = await fetch(
                "../../../../verificacoes/user/atualizar-perfil.php",
                {
                    method: "POST",
                    body: dados
                }
            );

            const resultado = await resposta.json();

            if (!resposta.ok || !resultado.sucesso) {
                alert(resultado.erro || "Erro ao atualizar foto.");
                return;
            }

            previewFoto.src =
                "/ConectaPet/" + resultado.usuario.foto + "?t=" + Date.now();

            alert("Foto de perfil atualizada!");

        } catch (erro) {

            console.error(erro);
            alert("Erro ao salvar a foto.");

        } finally {
            this.value = "";
        }

    });


    // SALVAR PERFIL NO BANCO
    formEditarPerfil.addEventListener("submit", async function (e) {

        e.preventDefault();

        if (senha.value !== confirmarSenha.value) {

            alert("As senhas não coincidem.");

            return;

        }

        const dados = new FormData();

        dados.append("nome", nome.value.trim());
        dados.append("telefone", telefone.value.trim());
        dados.append("email", email.value.trim());

        dados.append("senha", senha.value);
        dados.append("confirmarSenha", confirmarSenha.value);

        const botaoSalvar = formEditarPerfil.querySelector(
            'button[type="submit"]'
        );

        botaoSalvar.disabled = true;
        botaoSalvar.textContent = "Salvando...";

        try {

            const resposta = await fetch(
                "../../../../verificacoes/user/atualizar-perfil.php",
                {
                    method: "POST",
                    body: dados
                }
            );

            const resultado = await resposta.json();

            if (!resposta.ok || !resultado.sucesso) {

                alert(resultado.erro || "Erro ao atualizar perfil.");

                return;

            }

            // Atualiza os dados exibidos na página
            perfilNome.textContent = resultado.usuario.nome;
            perfilTelefone.textContent = resultado.usuario.telefone;
            perfilEmail.textContent = resultado.usuario.email;

            // Atualiza a foto
            if (resultado.usuario.foto) {

                const caminho = "/ConectaPet/" + resultado.usuario.foto;

                previewFoto.src = caminho + "?t=" + Date.now();

                fotoOriginal = previewFoto.src;

            }

            modalEditar.style.display = "none";

            alert(resultado.mensagem);

            location.reload();

        } catch (erro) {

            console.error("Erro ao atualizar perfil:", erro);

            alert("Erro ao comunicar com o servidor.");

        } finally {

            botaoSalvar.disabled = false;
            botaoSalvar.innerHTML = "Salvar 🐾";

        }

    });

});
