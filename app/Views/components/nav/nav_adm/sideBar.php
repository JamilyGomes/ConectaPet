<?php
$currentPage = basename($_SERVER['PHP_SELF']);
$totalNotificacoes = 3; // exemplo
?>

<div class="sidebar">

    <!-- LOGO -->
    <div class="sidebar-logo">
        <img src="./../../assets/img/logo.png" alt="Logo">
    </div>

    <!-- MENU -->
    <ul class="sidebar-menu">

        <li class="<?= $currentPage == 'home_adm.php' ? 'active' : '' ?>">
            <a href="./home_adm.php">
                <i class="fas fa-home"></i> Home
            </a>
        </li>

        <li class="<?= $currentPage == 'contas.php' ? 'active' : '' ?>">
            <a href="./contas.php">
                <i class="fas fa-users"></i> Admin. Contas
            </a>
        </li>

        <li class="<?= $currentPage == 'relatorio.php' ? 'active' : '' ?>">
            <a href="./relatorio.php">
                <i class="fas fa-chart-bar"></i> Relatórios
            </a>
        </li>

        <!-- NOTIFICAÇÕES -->
        <li class="<?= $currentPage == 'not_adm.php' ? 'active' : '' ?>">
            <a href="./not_adm.php">
                <i class="fas fa-bell"></i> Notificações

                <?php if ($totalNotificacoes > 0): ?>
                    <span class="badge"><?= $totalNotificacoes ?></span>
                <?php endif; ?>
            </a>
        </li>

        <li class="<?= $currentPage == 'chat-adm.php' ? 'active' : '' ?>">
            <a href="./chat-adm.php">
                <i class="fas fa-comments"></i> Chat com moderadores
            </a>
        </li>

        <li class="<?= $currentPage == 'perfil-adm.php' ? 'active' : '' ?>">
            <a href="./perfil-adm.php">
                <i class="fas fa-user"></i> Perfil
            </a>
        </li>

        <!-- sair -->
        <li class="logout">
            <a href="./logout.php">
                <i class="fas fa-sign-out-alt"></i> Sair
            </a>
        </li>

    </ul>

</div>