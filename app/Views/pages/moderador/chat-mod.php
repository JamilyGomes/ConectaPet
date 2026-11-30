
<?php
session_start();

$titulo = "Chat com administrador";

if (
    !isset($_SESSION['id_usuario']) ||
    $_SESSION['tipo_usuario'] !== 'mod'
) {
    header('Location: ../user/login.php');
    exit;
}

require_once __DIR__ . '/../../../../config/conexao.php';

$idMod = $_SESSION['id_usuario'];

// Busca todos os administradores cadastrados
$sql = "SELECT id_usuario, nome
        FROM usuarios
        WHERE tipo_usuario = 'adm'
        ORDER BY nome";

$consulta = $conexao->prepare($sql);
$consulta->execute();

$administradores = $consulta->fetchAll(PDO::FETCH_ASSOC);

include './../../components/head/head2.php';
?>

<body>

    <?php include './../../components/nav/nav-mod/side-mod.php'; ?>

    <main class="main-content">

        <div class="chat-container" data-id-mod="<?= (int)$idMod ?>">

            <div class="chat-header">
                <h2>Conversar com administrador</h2>
                <p>Envie dúvidas e acompanhe as respostas.</p>
            </div>

            <div class="chat-layout">

                <!-- LISTA DE ADMINISTRADORES -->
                <aside class="chat-moderadores">

                    <h3>Administradores</h3>

                    <?php if (empty($administradores)): ?>

                        <p>Nenhum administrador cadastrado.</p>

                    <?php else: ?>

                        <?php foreach ($administradores as $adm): ?>

                            <button
                                type="button"
                                class="item-moderador"
                                data-id="<?= (int)$adm['id_usuario'] ?>"
                                data-nome="<?= htmlspecialchars($adm['nome'], ENT_QUOTES, 'UTF-8') ?>"
                            >
                                <i class="fas fa-user-circle"></i>

                                <span>
                                    <?= htmlspecialchars($adm['nome']) ?>
                                </span>

                            </button>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </aside>

                <!-- ÁREA DA CONVERSA -->
                <section class="chat-conversa">

                    <div class="chat-conversa-header">
                        <h3 id="nomeAdministrador">
                            Selecione um administrador
                        </h3>
                    </div>

                    <div class="chat-mensagens" id="chatMensagens">
                        <p>Escolha um administrador para visualizar a conversa.</p>
                    </div>

                    <form id="formChat">

                        <input
                            type="hidden"
                            name="id_adm"
                            id="id_adm"
                        >

                        <textarea
                            name="mensagem"
                            id="mensagem"
                            placeholder="Digite sua mensagem..."
                            required
                            disabled
                        ></textarea>

                        <button type="submit" id="btnEnviar" disabled>
                            <i class="fas fa-paper-plane"></i>
                            Enviar mensagem
                        </button>

                    </form>

                </section>

            </div>

        </div>

    </main>

    <script src="./../../assets/js/mod/chat-mod.js" defer></script>

</body>
