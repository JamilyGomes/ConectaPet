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

// Busca as notificações destinadas ao administrador
$sql = "SELECT
            id_notificacao,
            titulo,
            mensagem,
            tipo,
            data_criacao,
            lida
        FROM notificacoes
        WHERE id_usuario_destino = :id_usuario
           OR id_usuario_destino IS NULL
        ORDER BY data_criacao DESC";

$consulta = $conexao->prepare($sql);

$consulta->execute([
    ':id_usuario' => $idUsuario
]);

$notificacoes = $consulta->fetchAll(PDO::FETCH_ASSOC);

$titulo = "Notificações";
include './../../components/head/head2.php';
?>

<body>

    <?php include './../../components/nav/nav_adm/sideBar.php'; ?>

    <div class="main-content">

        <div class="notificacoes-container">

            <!-- COLUNA LISTA -->
            <div class="painel-lista">

                <div class="topo-noti">
                    <h2>Notificações</h2>

                    <select class="filtro">
                        <option>Todas</option>
                        <option>Usuários</option>
                        <option>Animais</option>
                        <option>Publicações</option>
                        <option>Sistema</option>
                    </select>
                </div>

                <div class="lista-cards">

                    <?php if (count($notificacoes) > 0): ?>

                        <?php foreach ($notificacoes as $notificacao): ?>

                            <?php
                            $icone = match ($notificacao['tipo']) {
                                'Usuários' => 'fa-user-plus',
                                'Animais' => 'fa-paw',
                                'Publicações' => 'fa-file-alt',
                                default => 'fa-cog'
                            };
                            ?>

                            <div
                                class="card-noti <?= !$notificacao['lida'] ? 'ativo' : '' ?>"
                                data-id="<?= $notificacao['id_notificacao'] ?>"
                                data-tipo="<?= htmlspecialchars($notificacao['tipo']) ?>"
                                data-lida="<?= $notificacao['lida'] ? '1' : '0' ?>">

                                <i class="fas <?= $icone ?>"></i>

                                <div>
                                    <h4><?= htmlspecialchars($notificacao['titulo']) ?></h4>

                                    <p><?= htmlspecialchars($notificacao['mensagem']) ?></p>

                                    <span>
                                        <?= date('d/m/Y H:i', strtotime($notificacao['data_criacao'])) ?>
                                    </span>
                                </div>

                            </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <p class="sem-notificacoes">
                            Nenhuma notificação encontrada.
                        </p>

                    <?php endif; ?>

                </div>

            </div>

            <!-- COLUNA DETALHES -->
            <div class="painel-detalhes">

                <div class="header-detalhes">
                    <h3>Detalhes</h3>
                </div>

                <div class="conteudo-detalhes" id="conteudoDetalhes">

                    <div class="icone-detalhe">
                        <i class="fas fa-bell"></i>
                    </div>

                    <h2>Selecione uma notificação</h2>

                    <p>
                        Clique em uma notificação ao lado para visualizar seus detalhes.
                    </p>

                </div>

            </div>

        </div>

    </div>

    <script src="./../../assets/js/adm/notificacoes.js" defer></script>

</body>