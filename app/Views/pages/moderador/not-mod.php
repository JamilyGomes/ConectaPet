<?php
session_start();

$titulo = "Notificações";

if (
    !isset($_SESSION['id_usuario']) ||
    !in_array($_SESSION['tipo_usuario'], ['mod', 'adm'])
) {
    header('Location: ../user/login.php');
    exit;
}

require_once __DIR__ . '/../../../../config/conexao.php';

$idUsuario = $_SESSION['id_usuario'];

$sql = "SELECT *
        FROM notificacoes
        WHERE id_usuario_destino = :id_usuario
           OR id_usuario_destino IS NULL
        ORDER BY data_criacao DESC";

$consulta = $conexao->prepare($sql);
$consulta->execute(['id_usuario' => $idUsuario]);

$notificacoes = $consulta->fetchAll(PDO::FETCH_ASSOC);

include './../../components/head/head2.php';
?>

<body>
    <?php
    include './../../components/nav/nav-mod/side-mod.php';
    ?>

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

                    <?php foreach ($notificacoes as $notificacao): ?>

                        <?php
                        $icones = [
                            'Usuários' => 'fas fa-user-plus',
                            'Animais' => 'fas fa-paw',
                            'Publicações' => 'fas fa-file-alt',
                            'Sistema' => 'fas fa-cog'
                        ];

                        $icone = $icones[$notificacao['tipo']] ?? 'fas fa-bell';
                        ?>

                        <div class="card-noti"
                            data-id="<?= (int)$notificacao['id_notificacao'] ?>"
                            data-tipo="<?= htmlspecialchars($notificacao['tipo']) ?>"
                            data-lida="<?= $notificacao['lida'] ? '1' : '0' ?>">

                            <i class="<?= $icone ?>"></i>

                            <div>
                                <h4><?= htmlspecialchars($notificacao['titulo']) ?></h4>

                                <p><?= htmlspecialchars($notificacao['mensagem']) ?></p>

                                <span>
                                    <?= date('d/m/Y H:i', strtotime($notificacao['data_criacao'])) ?>
                                </span>
                            </div>

                        </div>

                    <?php endforeach; ?>

                    <?php if (empty($notificacoes)): ?>
                        <p>Nenhuma notificação encontrada.</p>
                    <?php endif; ?>

                </div>

            </div>

            <!-- COLUNA DETALHES -->
            <div class="painel-detalhes">

                <div class="header-detalhes">
                    <h3>Detalhes</h3>

                    <a href="chat-mod.php" class="btn-chat">
                        <i class="fas fa-comments"></i>
                        Conversar com administrador
                    </a>
                </div>

                <div class="conteudo-detalhes">

                    <div class="icone-detalhe">
                        <i class="fas fa-user-plus"></i>
                    </div>

                    <h2>Novo usuário cadastrado</h2>

                    <p>
                        Maria Silva criou uma conta na plataforma e aguarda análise inicial.
                    </p>

                    <div class="info-extra">
                        <span><strong>Tipo:</strong> Usuário</span>
                        <span><strong>Data:</strong> Hoje às 14:20</span>
                    </div>

                    <div class="botoes">
                        <button class="btn-voltar">Ver Perfil</button>
                        <button class="btn-concluir">Aprovar</button>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <script src="./../../assets/js/mod/not.js" defer></script>

</body>