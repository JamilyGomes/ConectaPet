<?php
$titulo = 'Publicações';
include './../../components/head/head2.php';
?>

<body>

    <?php include './../../components/nav/nav-mod/side-mod.php'; ?>

    <div class="main-content">

        <?php

        $tituloTabela = "Publicações";

        require_once __DIR__ . '/../../../../config/conexao.php';

        $sql = "
            SELECT
                a.id_animal,
                a.nome,
                a.data_cadastro,
                a.status,
                u.nome AS autor
            FROM animais a
            INNER JOIN usuarios u
                ON a.id_usuario = u.id_usuario
            ORDER BY a.data_cadastro DESC
        ";

        $consulta = $conexao->query($sql);

        $publicacoes = [];

        while ($animal = $consulta->fetch(PDO::FETCH_ASSOC)) {

            $publicacoes[] = [
                'id_animal' => $animal['id_animal'],
                'titulo' => $animal['nome'] . ' para adoção',
                'autor' => $animal['autor'],
                'data' => date('d/m/Y', strtotime($animal['data_cadastro'])),
                'status' => $animal['status']
            ];
        }

        include './../../components/mod-component/tab-publicacoes.php';

        ?>

    </div>

    <!-- MODAL RECUSAR PUBLICAÇÃO -->

    <div class="modal-recusa-mod" id="modalRecusa">

        <div class="caixa-recusa-mod">

            <h3>
                ⚠ Confirmar suspensão da publicação?
            </h3>

            <p>
                Escolha um ou mais motivos abaixo e,
                se necessário, escreva uma observação adicional.
            </p>

            <div class="motivos-mod">

                <label>
                    <input type="checkbox" value="Informação falsa">
                    Informação falsa
                </label>

                <label>
                    <input type="checkbox" value="Imagem inapropriada">
                    Imagem inapropriada
                </label>

                <label>
                    <input type="checkbox" value="Animal já adotado">
                    Animal já adotado
                </label>

                <label>
                    <input type="checkbox" value="Violação das regras de doação">
                    Violação das regras de doação
                </label>

                <label>
                    <input type="checkbox" value="Outro motivo">
                    Outro motivo
                </label>

            </div>

            <textarea
                placeholder="Observação adicional..."></textarea>

            <div class="botoes-recusa-mod">

                <button
                    class="cancelar-recusa-mod"
                    id="fecharRecusa">

                    Cancelar

                </button>

                <button type="button" class="confirmar-recusa-mod">
                    Confirmar suspensão
                </button>
            </div>

        </div>

    </div>

    <!-- MODAL VISUALIZAR PUBLICAÇÃO -->


    <div class="modal-publicacao-mod" id="modalPublicacao">

        <div class="caixa-publicacao-mod">

            <div class="header-publicacao-mod">
                <h2>Detalhes da publicação</h2>
                <button id="fecharPublicacao">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <fieldset class="box-mod">
                <legend>Fotos do animal</legend>

                <div class="fotos-animal-mod">
                    <img id="publicacaoFotoAnimal" src="./../../assets/img/dog-card.png" alt="Foto do animal">
                </div>
            </fieldset>

            <fieldset class="box-mod">
                <legend>Informações do animal</legend>

                <div class="descricao-animal-mod">
                    <p><strong>Nome:</strong> <span id="publicacaoNome">Não informado</span></p>
                    <p><strong>Raça:</strong> <span id="publicacaoRaca">Não informado</span></p>
                    <p><strong>Tipo:</strong> <span id="publicacaoTipo">Não informado</span></p>
                    <p><strong>Idade:</strong> <span id="publicacaoIdade">Não informado</span></p>
                    <p><strong>Gênero:</strong> <span id="publicacaoGenero">Não informado</span></p>
                    <p><strong>Vacinação:</strong> <span id="publicacaoVacinado">Não informado</span></p>
                    <p><strong>Peso:</strong> <span id="publicacaoPeso">Não informado</span></p>
                    <p><strong>Castrado:</strong> <span id="publicacaoCastrado">Não informado</span></p>
                    <p><strong>Descrição:</strong></p>
                    <p id="publicacaoMensagem">Não informado</p>
                </div>
            </fieldset>

            <fieldset class="box-mod">
                <legend>Informações do perfil</legend>

                <div class="perfil-mod">

                    <div class="perfil-foto-mod">
                        <img id="publicacaoFotoPerfil" src="./../../assets/img/car.jpg" alt="Foto do responsável">
                    </div>

                    <div class="perfil-info-mod">
                        <p><strong>Nome:</strong> <span id="publicacaoAutor">Não informado</span></p>
                        <p><strong>Email:</strong> <span id="publicacaoEmail">Não informado</span></p>
                        <p><strong>Telefone:</strong> <span id="publicacaoTelefone">Não informado</span></p>
                        <p><strong>Cidade:</strong> <span id="publicacaoLocalizacao">Não informado</span></p>
                    </div>

                </div>
            </fieldset>

        </div>
    </div>



    <div class="modal-formulario-mod" id="modalFormulario">

        <div class="caixa-formulario-mod">

            <div class="header-formulario-mod">
                <h2>Questionário da Publicação</h2>

                <button onclick="fecharModalFormulario()">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <div class="grupo-formulario-mod">

                <h3>🐶 Dados do Animal</h3>

                <p><strong>Nome:</strong> <span id="qPubNome">Não informado</span></p>
                <p><strong>Raça:</strong> <span id="qPubRaca">Não informado</span></p>
                <p><strong>Tipo:</strong> <span id="qPubTipo">Não informado</span></p>
                <p><strong>Gênero:</strong> <span id="qPubGenero">Não informado</span></p>
                <p><strong>Vacinação:</strong> <span id="qPubVacinado">Não informado</span></p>
                <p><strong>Peso:</strong> <span id="qPubPeso">Não informado</span></p>
                <p><strong>Castrado:</strong> <span id="qPubCastrado">Não informado</span></p>

            </div>

            <div class="grupo-formulario-mod">

                <h3>🐾 Comportamento</h3>

                <p><strong>Interação com pessoas:</strong> <span id="qPubInteracao">Não informado</span></p>
                <p><strong>Detalhes da interação:</strong> <span id="qPubDetalhesInteracao">Não informado</span></p>
                <p><strong>Convive com outros animais:</strong> <span id="qPubConvivencia">Não informado</span></p>
                <p><strong>Espécies:</strong> <span id="qPubEspecies">Não informado</span></p>
                <p><strong>Convive com crianças:</strong> <span id="qPubCriancas">Não informado</span></p>
                <p><strong>Ambiente:</strong> <span id="qPubAmbiente">Não informado</span></p>
                <p><strong>Cuidados especiais:</strong> <span id="qPubCuidados">Não informado</span></p>
                <p><strong>Problemas de saúde:</strong> <span id="qPubSaude">Não informado</span></p>

            </div>

            <div class="grupo-formulario-mod">

                <h3>📜 Histórico</h3>

                <p><strong>Motivo da doação:</strong> <span id="qPubMotivo">Não informado</span></p>
                <p><strong>Detalhes do motivo:</strong> <span id="qPubDetalhesMotivo">Não informado</span></p>
                <p><strong>Como adquiriu:</strong> <span id="qPubAquisicao">Não informado</span></p>
                <p><strong>Detalhes da aquisição:</strong> <span id="qPubDetalhesAquisicao">Não informado</span></p>
                <p><strong>Tempo com o animal:</strong> <span id="qPubTempo">Não informado</span></p>

            </div>

            <div class="grupo-formulario-mod">

                <h3>🏥 Cuidados e Compromissos</h3>

                <p><strong>Itens fornecidos:</strong> <span id="qPubItens">Não informado</span></p>
                <p><strong>Levou ao veterinário:</strong> <span id="qPubVeterinario">Não informado</span></p>
                <p><strong>Aceita fornecer informações adicionais:</strong> <span id="qPubInfoAdicional">Não informado</span></p>
                <p><strong>Quer receber atualizações:</strong> <span id="qPubAtualizacoes">Não informado</span></p>

            </div>

        </div>
    </div>


    <script src="../../assets/js/mod/publi.js"></script>

</body>