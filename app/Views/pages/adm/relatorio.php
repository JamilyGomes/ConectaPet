<?php
session_start();

require_once __DIR__ . '/../../../../config/conexao.php';

// Somente administradores podem acessar
if (
    !isset($_SESSION['id_usuario']) ||
    $_SESSION['tipo_usuario'] !== 'adm'
) {
    header('Location: ../user/login.php');
    exit;
}

$titulo = "Relatorio";
include './../../components/head/head2.php';
?>

<body>

    <?php include './../../components/nav/nav_adm/sideBar.php'; ?>

    <?php
    // Busca a quantidade de adoções concluídas
    $sqlAdocoes = "SELECT COUNT(*) FROM animais WHERE status = 'Adotado'";
    $adocoes = $conexao->query($sqlAdocoes)->fetchColumn();

    // Busca animais disponíveis para adoção
    $sqlAnimais = "SELECT COUNT(*) FROM animais WHERE status = 'Aprovado'";
    $animais = $conexao->query($sqlAnimais)->fetchColumn();

    // Busca publicações pendentes
    $sqlPendentes = "SELECT COUNT(*) FROM animais WHERE status = 'Pendente'";
    $pendentes = $conexao->query($sqlPendentes)->fetchColumn();

    // Busca a quantidade de usuários cadastrados
    $sqlUsuarios = "SELECT COUNT(*) FROM usuarios WHERE tipo_usuario = 'user'";
    $usuarios = $conexao->query($sqlUsuarios)->fetchColumn();

    // Busca as publicações cadastradas na semana atual
    $sqlPublicacoes = "SELECT
                       EXTRACT(DOW FROM data_cadastro) AS dia,
                       COUNT(*) AS total
                   FROM animais
                   WHERE data_cadastro >= DATE_TRUNC('week', CURRENT_DATE)
                     AND data_cadastro < DATE_TRUNC('week', CURRENT_DATE) + INTERVAL '7 days'
                   GROUP BY EXTRACT(DOW FROM data_cadastro)";

    $consultaPublicacoes = $conexao->query($sqlPublicacoes);

    $publicacoesSemana = array_fill(0, 7, 0);

    while ($linha = $consultaPublicacoes->fetch(PDO::FETCH_ASSOC)) {
        $publicacoesSemana[(int) $linha['dia']] = (int) $linha['total'];
    }

    // Total de publicações aprovadas
    $sqlPublicacoesAprovadas = "SELECT COUNT(*) FROM animais WHERE status = 'Aprovado'";
    $publicacoesAprovadas = $conexao->query($sqlPublicacoesAprovadas)->fetchColumn();

    // Busca a quantidade de mensagens de contato recebidas
    $sqlMensagens = "SELECT COUNT(*) FROM mensagens_contato";
    $mensagens = $conexao->query($sqlMensagens)->fetchColumn();

    // Busca a quantidade de publicações recusadas
    $sqlRejeitadas = "SELECT COUNT(*) FROM animais WHERE status = 'Recusado'";
    $rejeitadas = $conexao->query($sqlRejeitadas)->fetchColumn();

    // Define o maior valor para dimensionar as barras
    $maiorInteracao = max(
        (int) $usuarios,
        (int) $mensagens,
        (int) $rejeitadas,
        (int) $adocoes
    );
    ?>


    <div class="relatorio-conteudo">


        <div class="header-home-mod">
            <div class="overlay-home-mod">
                <h1>Relatórios</h1>
                <p>Visualize relatórios e acompanhe as informações e estatísticas do sistema.</p>
            </div>
        </div>
        <div class="relatorio-cabecalho">

            <div>

                <select>
                    <option>PERÍODO</option>
                    <option>Hoje</option>
                    <option>Semana</option>
                    <option>Mês</option>
                </select>

            </div>

        </div>



        <div class="relatorio-grid">


            <!-- CARD ACESSOS -->
            <div class="relatorio-card">

                <h4>Quantidade de acessos ao site</h4>

                <h2>Não registrado</h2>

                <div class="relatorio-dados-acesso">
                    <p>O sistema ainda não possui registro de visitas.</p>
                </div>

            </div>

            <!-- CARD CIRCULO -->
            <div class="relatorio-card">

                <h4>Adoções</h4>


                <div class="relatorio-grafico-circulo">
                    100%
                </div>


                <ul class="relatorio-legenda">

                    <li>Adoções concluídas - <?= $adocoes ?></li>

                    <li>Animais disponíveis - <?= $animais ?></li>

                    <li>Publicações pendentes - <?= $pendentes ?></li>

                </ul>


            </div>

            <!-- PUBLICAÇÕES -->

            <div class="relatorio-card">


                <h4>Estatísticas de Publicações</h4>


                <div class="relatorio-grafico-barras">

                    <?php
                    $maiorPublicacao = max($publicacoesSemana);

                    foreach ($publicacoesSemana as $total):
                        $altura = $maiorPublicacao > 0
                            ? ($total / $maiorPublicacao) * 100
                            : 0;
                    ?>

                        <div
                            class="bar"
                            style="height: <?= $altura ?>%"
                            title="<?= $total ?> publicações">
                        </div>

                    <?php endforeach; ?>

                </div>

                <div class="relatorio-dias">
                    <span>Dom</span>
                    <span>Seg</span>
                    <span>Ter</span>
                    <span>Qua</span>
                    <span>Qui</span>
                    <span>Sex</span>
                    <span>Sáb</span>
                </div>


                <p>
                    Publicações aprovadas: <?= $publicacoesAprovadas ?>
                </p>


            </div>
            
            <!-- USUARIOS -->
            <div class="relatorio-card">

                <h4>Interação dos usuários</h4>

                <p>Usuários cadastrados: <?= $usuarios ?></p>
                <div class="relatorio-linha">
                    <span style="width: <?= $maiorInteracao > 0 ? ($usuarios / $maiorInteracao) * 100 : 0 ?>%"></span>
                </div>

                <p>Mensagens recebidas: <?= $mensagens ?></p>
                <div class="relatorio-linha">
                    <span style="width: <?= $maiorInteracao > 0 ? ($mensagens / $maiorInteracao) * 100 : 0 ?>%"></span>
                </div>

                <p>Publicações recusadas: <?= $rejeitadas ?></p>
                <div class="relatorio-linha">
                    <span style="width: <?= $maiorInteracao > 0 ? ($rejeitadas / $maiorInteracao) * 100 : 0 ?>%"></span>
                </div>

                <p>Adoções realizadas: <?= $adocoes ?></p>
                <div class="relatorio-linha">
                    <span style="width: <?= $maiorInteracao > 0 ? ($adocoes / $maiorInteracao) * 100 : 0 ?>%"></span>
                </div>

            </div>

        </div>

        <button class="relatorio-btn-gerar" onclick="abrirModal()">
            Gerar relatório
        </button>


    </div>

    <div class="relatorio-modal" id="modalExport">
        <div class="relatorio-modal-box">

            <h2>Exportar relatório</h2>

            <p>
                Você está prestes a exportar os relatórios do sistema.
                Escolha o formato desejado para a exportação e confirme a ação.
            </p>

            <div class="relatorio-modal-opcoes">

                <label>
                    <input type="checkbox" id="csvCheck">
                    Exportar em CSV
                </label>

            </div>

            <div class="botoes-modal">

                <button class="btn-voltar" onclick="fecharModal()">
                    Cancelar
                </button>

                <button class="btn-concluir" onclick="exportarRelatorio()">
                    Confirmar
                </button>

            </div>
        </div>
    </div>

    <script src="./../../assets/js/adm/relatorio.js" defer></script>

</body>