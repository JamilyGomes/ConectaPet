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

// Busca os números das publicações
$sql = "SELECT
            COUNT(*) FILTER (WHERE status = 'Aprovado') AS aprovados,
            COUNT(*) FILTER (WHERE status = 'Pendente') AS pendentes,
            COUNT(*) FILTER (WHERE status = 'Recusado') AS recusados
        FROM animais";

$consulta = $conexao->query($sql);
$totais = $consulta->fetch(PDO::FETCH_ASSOC);

// Busca as solicitações da semana atual, agrupadas por dia
$sqlGrafico = "SELECT
                    EXTRACT(DOW FROM data_solicitacao) AS dia,
                    COUNT(*) AS total
               FROM solicitacoes_adocao
               WHERE data_solicitacao >= DATE_TRUNC('week', CURRENT_DATE)
                 AND data_solicitacao < DATE_TRUNC('week', CURRENT_DATE) + INTERVAL '7 days'
               GROUP BY EXTRACT(DOW FROM data_solicitacao)";

$consultaGrafico = $conexao->query($sqlGrafico);

$solicitacoesSemana = array_fill(0, 7, 0);

while ($linha = $consultaGrafico->fetch(PDO::FETCH_ASSOC)) {
    $solicitacoesSemana[(int) $linha['dia']] = (int) $linha['total'];
}

// Busca os status das solicitações de adoção
$sqlPizza = "SELECT
                COUNT(*) FILTER (WHERE status = 'Aprovado') AS aprovadas,
                COUNT(*) FILTER (WHERE status = 'Recusado') AS recusadas,
                COUNT(*) FILTER (WHERE status = 'Pendente') AS pendentes
             FROM solicitacoes_adocao";

$consultaPizza = $conexao->query($sqlPizza);
$dadosPizza = $consultaPizza->fetch(PDO::FETCH_ASSOC);

$titulo = 'Home Administrador';
include './../../components/head/head2.php';
?>

<body>
    <?php
    include './../../components/nav/nav_adm/sideBar.php';
    ?>

    <div class="main-content">
        <!-- seu conteúdo -->
        <div class="dashboard">

            <!-- CARDS TOPO -->
            <div class="header-home-mod">
                <div class="overlay-home-mod">
                    <h1>Home Administrador</h1>
                    <p>Painel de gerenciamento das publicações e solicitações.</p>
                </div>
            </div>
            <div class="cards_ADM">
                <div class="card roxo">
                    <span><?= $totais['aprovados'] ?></span>
                    <p>Aprovados</p>
                </div>

                <div class="card azul">
                    <span><?= $totais['pendentes'] ?></span>
                    <p>Publicações pendentes</p>
                </div>

                <div class="card vermelho">
                    <span><?= $totais['recusados'] ?></span>
                    <p>Recusados</p>
                </div>
            </div>

            <!-- CONTEÚDO -->
            <div class="conteudo">

                <!-- GRÁFICO -->
                <div class="grafico-box">
                    <h3>Solicitações de Adoção – Distribuição Semanal</h3>
                    <canvas id="graficoBarras"></canvas>
                </div>

                <!-- LADO DIREITO -->
                <div class="lado-direito">

                    <div class="grafico-circular">
                        <canvas id="graficoPizza"></canvas>
                    </div>


                </div>
            </div>

        </div>
    </div>

    <script>
        window.dadosSolicitacoesSemana = <?= json_encode(array_values($solicitacoesSemana)) ?>;
    </script>

    <script>
        window.dadosSolicitacoesStatus = <?= json_encode([
            (int) $dadosPizza['aprovadas'],
            (int) $dadosPizza['recusadas'],
            (int) $dadosPizza['pendentes']
        ]) ?>;
    </script>

    <script src="./../../assets/js/adm/home.js" defer></script>
</body>