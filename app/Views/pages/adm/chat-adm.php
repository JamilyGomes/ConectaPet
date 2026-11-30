<?php
session_start();

$titulo = "Chat com moderadores";

if (
    !isset($_SESSION['id_usuario']) ||
    $_SESSION['tipo_usuario'] !== 'adm'
) {
    header('Location: ../user/login.php');
    exit;
}

require_once __DIR__ . '/../../../../config/conexao.php';

$idAdm = $_SESSION['id_usuario'];

// Busca moderadores que possuem conversas com este administrador
$sql = "SELECT
            c.id_conversa,
            u.id_usuario,
            u.nome,
            u.foto_perfil,
            MAX(m.data_envio) AS ultima_mensagem
        FROM conversas c
        INNER JOIN usuarios u
            ON u.id_usuario = c.id_mod
        LEFT JOIN mensagens_chat m
            ON m.id_conversa = c.id_conversa
        WHERE c.id_adm = :id_adm
        GROUP BY c.id_conversa, u.id_usuario, u.nome, u.foto_perfil
        ORDER BY ultima_mensagem DESC NULLS LAST";

$consulta = $conexao->prepare($sql);
$consulta->execute(['id_adm' => $idAdm]);

$moderadores = $consulta->fetchAll(PDO::FETCH_ASSOC);

include './../../components/head/head2.php';
?>

<body>

    <?php include './../../components/nav/nav_adm/sideBar.php'; ?>

    <main class="main-content">

        <div class="chat-container">

            <div class="chat-header">
                <h2>Conversas com moderadores</h2>
                <p>Visualize as dúvidas e responda às mensagens.</p>
            </div>

            <div class="chat-layout">

                <div class="chat-moderadores">

                    <h3>Moderadores</h3>

                    <?php if (empty($moderadores)): ?>

                        <p>Nenhuma conversa iniciada.</p>

                    <?php else: ?>

                        <?php foreach ($moderadores as $mod): ?>

                            <button
                                type="button"
                                class="item-moderador"
                                data-id="<?= (int)$mod['id_usuario'] ?>">

                                <?php if (!empty($mod['foto_perfil'])): ?>

                                    <img
                                        src="/ConectaPet/<?= htmlspecialchars($mod['foto_perfil']) ?>"
                                        alt="Foto de <?= htmlspecialchars($mod['nome']) ?>"
                                        class="foto-moderador-chat">

                                <?php else: ?>

                                    <i class="fas fa-user-circle"></i>

                                <?php endif; ?>

                                <?= htmlspecialchars($mod['nome']) ?>

                            </button>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </div>

                <div class="chat-conversa">

                    <div class="chat-mensagens" id="chatMensagens">
                        <p>Selecione um moderador para visualizar a conversa.</p>
                    </div>

                    <form id="formChat">

                        <input
                            type="hidden"
                            name="id_mod"
                            id="id_mod">

                        <textarea
                            name="mensagem"
                            id="mensagem"
                            placeholder="Digite sua resposta..."
                            required></textarea>

                        <button type="submit">
                            <i class="fas fa-paper-plane"></i>
                            Responder
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </main>

    <script src="./../../assets/js/adm/chat-adm.js" defer></script>

</body>