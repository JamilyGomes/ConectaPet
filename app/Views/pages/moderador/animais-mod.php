<?php
$titulo = 'Animais';

// Conexão com o banco de dados
require_once __DIR__ . '/../../../../config/conexao.php';

// Busca os animais cadastrados
$sql = "SELECT
            a.id_animal,
            a.nome,
            a.raca,
            a.tipo_animal,
            a.porte,
            a.foto,
            a.data_cadastro,
            a.status,
            u.nome AS responsavel
        FROM animais a
        INNER JOIN usuarios u ON a.id_usuario = u.id_usuario
        ORDER BY a.id_animal DESC";

$consulta = $conexao->query($sql);
$animais = $consulta->fetchAll(PDO::FETCH_ASSOC);
$totalGrande = 0;
$totalMedio = 0;
$totalPequeno = 0;

foreach ($animais as $animal) {
    if ($animal['porte'] === 'Grande') {
        $totalGrande++;
    } elseif ($animal['porte'] === 'Médio') {
        $totalMedio++;
    } elseif ($animal['porte'] === 'Pequeno') {
        $totalPequeno++;
    }
}

$totalAnimais = count($animais);

// Cabeçalho
include './../../components/head/head2.php';
?>

<body>

    <?php include './../../components/nav/nav-mod/side-mod.php'; ?>

    <div class="main-content">


        <div class="adm-animais-container">


            <!-- HEADER -->

            <div class="header-home-mod">

                <div class="overlay-home-mod">

                    <h1>Administrar Animais</h1>

                    <p>
                        Gerencie os animais cadastrados, atualize informações e acompanhe sua disponibilidade para adoção.
                    </p>

                </div>

            </div>

            <!-- CARDS -->


            <div class="adm-animal-cards">


                <div class="adm-card-animal card-grande">

                    <span>GRANDE PORTE</span>

                    <h2><?= $totalGrande ?></h2>

                    <p>Animais de porte maior</p>

                </div>

                <div class="adm-card-animal card-medio">

                    <span>MÉDIO PORTE</span>

                    <h2><?= $totalMedio ?></h2>

                    <p>Animais de porte médio</p>

                </div>

                <div class="adm-card-animal card-pequeno">

                    <span>PEQUENO PORTE</span>

                    <h2><?= $totalPequeno ?></h2>

                    <p>Animais de porte menor</p>

                </div>


            </div>

            <div class="adm-animal-total">
                <?= $totalAnimais ?> animais cadastrados
            </div>

            <!-- TABELA -->

            <div class="adm-animal-tabela">

                <div class="adm-animal-head">

                    <span>ID</span>

                    <span>Animal</span>

                    <span>Data</span>

                    <span>Status</span>

                    <span>Ações</span>

                </div>

                <?php foreach ($animais as $animal): ?>


                    <div class="adm-animal-linha">



                        <span class="adm-animal-id">
                            <?= $animal['id_animal'] ?>
                        </span>

                        <div class="adm-animal-info">

                            <?php
                            $fotoAnimal = !empty($animal['foto'])
                                ? '/ConectaPet/' . ltrim($animal['foto'], '/')
                                : '/ConectaPet/app/Views/assets/img/dog-card.png';
                            ?>

                            <img
                                src="<?= htmlspecialchars($fotoAnimal) ?>"
                                alt="<?= htmlspecialchars($animal['nome']) ?>">

                            <div>
                                <strong><?= htmlspecialchars($animal['nome']) ?></strong>

                                <small>
                                    <?= htmlspecialchars($animal['raca'] ?? 'Sem raça definida') ?>
                                    •
                                    <?= htmlspecialchars($animal['porte'] ?? 'Porte não informado') ?>
                                </small>
                            </div>

                        </div>

                        <span>
                            <?= date('d/m/Y', strtotime($animal['data_cadastro'])) ?>
                        </span>

                        <span class="adm-status-animal">
                            <?= htmlspecialchars($animal['status']) ?>
                        </span>

                        <div class="adm-animal-acoes">
                            <!-- VER -->

                            <button
                                class="btn-acao-mod visualizar-mod"
                                onclick="abrirModalAnimal(<?= (int) $animal['id_animal'] ?>)">

                                <i class="fas fa-eye"></i>

                            </button>

                            <!-- CADERNO -->


                            <button
                                class="btn-acao-mod"
                                onclick="abrirModalQuestionarioAnimal(<?= (int) $animal['id_animal'] ?>)">

                                <i class="fas fa-clipboard-list"></i>

                            </button>

                            <!-- ADOTADO -->


                            <button
                                class="btn-acao-mod aprovar-mod adotar-animal"
                                data-id="<?= (int) $animal['id_animal'] ?>">

                                <i class="fas fa-paw"></i>

                            </button>





                        </div>



                    </div>


                <?php endforeach; ?>



            </div>



        </div>

        <!-- PAGINAÇÃO -->


        <div class="solicitacao-pi-paginacao">


            <button>

                <i class="fas fa-chevron-left"></i>

            </button>


            <span class="ativo">1</span>

            <span>2</span>

            <span>3</span>

            <button>

                <i class="fas fa-chevron-right"></i>

            </button>


        </div>

    </div>


    <!-- MODAL VISUALIZAR ANIMAL -->

    <div class="modal-publicacao-mod" id="modalAnimal">


        <div class="caixa-publicacao-mod">


            <div class="header-publicacao-mod">

                <h2>Informações do Animal</h2>


                <button onclick="fecharModalAnimal()">

                    <i class="fas fa-times"></i>

                </button>

            </div>

            <fieldset class="box-mod">

                <legend>Informações da solicitação</legend>

                <div class="grupo-formulario-mod">

                    <p>
                        <strong>Data do cadastro:</strong>
                        <span id="animalDataCadastro">Carregando...</span>
                    </p>

                    <p>
                        <strong>Status atual:</strong>
                        <span id="animalStatus">Carregando...</span>
                    </p>

                </div>

            </fieldset>

            <fieldset class="box-mod">

                <legend>Dados do animal</legend>

                <div class="perfil-info-mod">

                    <p>
                        <strong>Animal:</strong>
                        <span id="animalNome"></span>
                    </p>

                    <p>
                        <strong>Raça:</strong>
                        <span id="animalRaca"></span>
                    </p>

                    <p>
                        <strong>Porte:</strong>
                        <span id="animalPorte"></span>
                    </p>

                    <p>
                        <strong>Responsável:</strong>
                        <span id="animalResponsavel"></span>
                    </p>

                    <p>
                        <strong>E-mail:</strong>
                        <span id="animalEmail"></span>
                    </p>

                    <p>
                        <strong>Telefone:</strong>
                        <span id="animalTelefone"></span>
                    </p>

                </div>

            </fieldset>


        </div>

    </div>

    <!-- MODAL QUESTIONÁRIO -->

    <div class="modal-formulario-mod" id="modalQuestionarioAnimal">

        <div class="caixa-formulario-mod">

            <div class="header-formulario-mod">


                <h2>
                    Questionário do Animal
                </h2>

                <button onclick="fecharModalQuestionarioAnimal()">


                    <i class="fas fa-times"></i>


                </button>
            </div>


            <div class="grupo-formulario-mod">

                <h3>🐶 Dados do Animal</h3>

                <p><strong>Nome:</strong> <span id="qAnimalNome"></span></p>
                <p><strong>Raça:</strong> <span id="qAnimalRaca"></span></p>
                <p><strong>Tipo:</strong> <span id="qAnimalTipo"></span></p>
                <p><strong>Gênero:</strong> <span id="qAnimalGenero"></span></p>
                <p><strong>Vacinação:</strong> <span id="qAnimalVacinado"></span></p>
                <p><strong>Peso:</strong> <span id="qAnimalPeso"></span></p>
                <p><strong>Castrado:</strong> <span id="qAnimalCastrado"></span></p>

            </div>

            <div class="grupo-formulario-mod">

                <h3>🐾 Comportamento</h3>

                <p><strong>Interação com pessoas:</strong> <span id="qInteracao"></span></p>
                <p><strong>Detalhes da interação:</strong> <span id="qDetalhesInteracao"></span></p>
                <p><strong>Convive com outros animais:</strong> <span id="qConvivenciaAnimais"></span></p>
                <p><strong>Espécies:</strong> <span id="qEspecies"></span></p>
                <p><strong>Convive com crianças:</strong> <span id="qCriancas"></span></p>
                <p><strong>Ambiente:</strong> <span id="qAmbiente"></span></p>
                <p><strong>Cuidados especiais:</strong> <span id="qCuidadosEspeciais"></span></p>
                <p><strong>Detalhes de saúde:</strong> <span id="qDetalhesSaude"></span></p>

            </div>

            <div class="grupo-formulario-mod">

                <h3>📜 Histórico</h3>

                <p><strong>Motivo da doação:</strong> <span id="qMotivoDoacao"></span></p>
                <p><strong>Detalhes do motivo:</strong> <span id="qDetalhesMotivo"></span></p>
                <p><strong>Como adquiriu:</strong> <span id="qComoAdquiriu"></span></p>
                <p><strong>Detalhes da aquisição:</strong> <span id="qDetalhesAquisicao"></span></p>
                <p><strong>Tempo com o animal:</strong> <span id="qTempoAnimal"></span></p>

            </div>

            <div class="grupo-formulario-mod">

                <h3>🏥 Cuidados e Apoio</h3>

                <p><strong>Itens disponíveis:</strong> <span id="qItens"></span></p>
                <p><strong>Possui veterinário:</strong> <span id="qVeterinario"></span></p>
                <p><strong>Informações adicionais:</strong> <span id="qInfoAdicional"></span></p>
                <p><strong>Atualizações:</strong> <span id="qAtualizacoes"></span></p>

            </div>
        </div>
    </div>

    <script src="./../../assets/js/mod/animais.js" defer></script>

</body>

</html>