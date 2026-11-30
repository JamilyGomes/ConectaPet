<?php
session_start();

if (
    !isset($_SESSION['id_usuario']) ||
    $_SESSION['tipo_usuario'] !== 'adm'
) {
    header('Location: ../user/login.php');
    exit;
}

require_once __DIR__ . '/../../../../config/conexao.php';

$idUsuario = $_SESSION['id_usuario'];

// Busca os dados do administrador logado
$sql = "SELECT
            nome,
            email,
            cpf,
            telefone,
            foto_perfil
        FROM usuarios
        WHERE id_usuario = :id_usuario
        AND tipo_usuario = 'adm'";

$consulta = $conexao->prepare($sql);
$consulta->execute([':id_usuario' => $idUsuario]);

$usuario = $consulta->fetch(PDO::FETCH_ASSOC);

if (!$usuario) {
    session_destroy();
    header('Location: ../user/login.php');
    exit;
}

// Busca os números reais de publicações
$sqlPosts = "SELECT
                COUNT(*) AS total,
                COUNT(*) FILTER (WHERE status = 'Aprovado') AS aprovados,
                COUNT(*) FILTER (WHERE status = 'Recusado') AS rejeitados,
                COUNT(*) FILTER (WHERE status = 'Pendente') AS pendentes
             FROM animais";

$consultaPosts = $conexao->query($sqlPosts);
$posts = $consultaPosts->fetch(PDO::FETCH_ASSOC);


$titulo = "Perfil adm";
include './../../components/head/head2.php';
?>


<body>
    <?php include './../../components/nav/nav_adm/sideBar.php'; ?>

    <div class="container">

        <main class="content">

            <div class="header-home-mod">
                <div class="overlay-home-mod">
                    <h1>Perfil Administrador</h1>
                    <p>Consulte e atualize suas informações pessoais e configurações da conta.</p>
                </div>
            </div>


            <!-- INFORMAÇÕES -->
            <section class="card perfil-box">

                <h3>Informações Pessoais</h3>

                <!-- BOTÃO EDITAR -->
                <button class="btn-editar-perfil" id="abrirEditar">
                    <i class="fa-solid fa-pen-to-square"></i>
                </button>

                <div class="perfil-info">

                    <div class="foto-perfil">

                        <img
                            src="<?= !empty($usuario['foto_perfil'])
                                        ? '/ConectaPet/' . htmlspecialchars($usuario['foto_perfil'])
                                        : './../../assets/img/adm-foto.jpg' ?>"
                            class="foto-adm"
                            id="previewFoto"
                            alt="Foto do administrador">

                        <label for="inputFoto" class="editar-foto">
                            <i class="fa-solid fa-camera"></i>
                        </label>

                        <input
                            type="file"
                            id="inputFoto"
                            accept="image/*"
                            hidden>

                    </div>

                    <div class="dados">

                        <p>
                            <strong>Nome:</strong>
                            <span id="perfilNome"><?= htmlspecialchars($usuario['nome']) ?></span>
                        </p>

                        <p>
                            <strong>Email:</strong>
                            <span id="perfilEmail"><?= htmlspecialchars($usuario['email']) ?></span>
                        </p>

                        <p>
                            <strong>CPF:</strong>
                            <?= htmlspecialchars($usuario['cpf']) ?>
                        </p>

                        <p>
                            <strong>Endereço:</strong>
                            Não informado
                        </p>

                        <p>
                            <strong>Telefone:</strong>
                            <span id="perfilTelefone">
                                <?= htmlspecialchars($usuario['telefone'] ?? '') ?>
                            </span>
                        </p>

                    </div>

                </div>

            </section>

            <!-- POSTAGENS -->
            <section class="card-adm">

                <h3>Postagens</h3>

                <div class="cards-adm">

                    <div class="box azul">
                        <h4><?= $posts['total'] ?></h4>
                        <p>Total de publicações</p>
                    </div>

                    <div class="box rosa">
                        <h4><?= $posts['aprovados'] ?></h4>
                        <p>Publicações aprovadas</p>
                    </div>

                    <div class="box roxo">
                        <h4><?= $posts['rejeitados'] ?></h4>
                        <p>Publicações rejeitadas</p>
                    </div>

                    <div class="box amarelo">
                        <h4><?= $posts['pendentes'] ?></h4>
                        <p>Publicações pendentes</p>
                    </div>

                </div>

            </section>

        </main>

    </div>

    <!-- MODAL EDITAR PERFIL -->
    <div class="modaladm" id="modalEditar">

        <div class="modal2">

            <h3>Editar Perfil</h3>

            <form id="formEditarPerfil">

                <label>Nome</label>
                <input
                    type="text"
                    id="editNome"
                    value="<?= htmlspecialchars($usuario['nome']) ?>"
                    required>

                <label>Telefone</label>

                <input
                    type="text"
                    name="telefone"
                    id="telefone"
                    value="<?= htmlspecialchars($usuario['telefone']) ?>"
                    placeholder="Ex: (67) 99999-9999"
                    maxlength="15"
                    required>

                <label>E-mail</label>

                <input
                    type="email"
                    id="editEmail"
                    value="<?= htmlspecialchars($usuario['email']) ?>"
                    required>

                <label>Endereço</label>
                <input
                    type="text"
                    id="editEndereco"
                    value=""
                    placeholder="Endereço não cadastrado"
                    disabled>

                <label for="senha">Senha</label>

                <div class="senha-group">

                    <div class="campo-senha">

                        <input type="password" id="senha" name="senha" placeholder="Digite sua senha">
                        <span class="material-icons olho" onclick="toggleSenha('senha', this)">
                            visibility
                        </span>

                    </div>
                </div>

                <label for="senha">Confirmar Senha</label>

                <div class="senha-group">

                    <div class="campo-senha">

                        <input type="password" id="confirmarSenha" name="confirmarSenha" placeholder="Confirme sua senha">
                        <span class="material-icons olho" onclick="toggleSenha('confirmarSenha', this)">
                            visibility
                        </span>

                    </div>
                </div>

                <!-- BOTÕES -->

                <div class="botoes-modal">

                    <button
                        type="button"
                        class="btn-voltar"
                        id="fecharEditar">
                        Cancelar
                    </button>

                    <button type="submit" class="btn-concluir">
                        Salvar 🐾
                    </button>

                </div>

            </form>
        </div>


    </div>

    </div>

    <script src="./../../assets/js/adm/perfil.js" defer></script>

</body>