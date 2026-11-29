<?php
require_once __DIR__ . '/../../../../config/conexao.php';

$sql = "
    SELECT
        s.id_solicitacao,
        s.id_usuario,
        s.id_animal,
        s.id_questionario,
        s.status,
        s.data_solicitacao,
        u.nome AS nome_adotante,
        u.email AS email_adotante,
        u.foto_perfil,
        a.nome AS nome_animal,
        a.foto AS foto_animal
    FROM solicitacoes_adocao s
    INNER JOIN usuarios u
        ON u.id_usuario = s.id_usuario
    INNER JOIN animais a
        ON a.id_animal = s.id_animal
    ORDER BY s.data_solicitacao DESC
";

$stmt = $conexao->prepare($sql);
$stmt->execute();
$solicitacoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="solicitacao-pi-container">

    <div class="solicitacao-pi-header">

        <h2></h2>
        <div class="header-home-mod">
            <div class="overlay-home-mod">
                <h1>Solicitações de Adoção</h1>
                <p>Acompanhe as solicitações de adoção e gerencie a aprovação ou recusa dos pedidos.</p>
            </div>
        </div>

        <!--  <select class="solicitacao-pi-filtro">
            <option>Todos</option>
            <option>Pendente</option>
            <option>Aprovado</option>
            <option>Recusado</option>
        </select> -->

    </div>

    <div class="solicitacao-pi-tabela">

        <div class="solicitacao-pi-tabela-head">

            <span>Adotante</span>
            <span>Animal</span>
            <span>Data</span>
            <span>Status</span>
            <span>Ações</span>

        </div>

        <?php foreach ($solicitacoes as $solicitacao): ?>

            <?php
            $status = strtolower($solicitacao['status']);

            $fotoUsuario = !empty($solicitacao['foto_perfil'])
                ? '/ConectaPet/' . ltrim($solicitacao['foto_perfil'], '/')
                : '/ConectaPet/app/Views/assets/img/car.jpg';
            ?>

            <div class="solicitacao-pi-linha"
                data-id="<?= (int) $solicitacao['id_solicitacao'] ?>"
                data-questionario="<?= (int) $solicitacao['id_questionario'] ?>">

                <div class="solicitacao-pi-usuario">

                    <img
                        src="<?= htmlspecialchars($fotoUsuario) ?>"
                        alt="Foto do adotante">

                    <div>
                        <strong><?= htmlspecialchars($solicitacao['nome_adotante']) ?></strong>
                        <small><?= htmlspecialchars($solicitacao['email_adotante']) ?></small>
                    </div>

                </div>

                <span><?= htmlspecialchars($solicitacao['nome_animal']) ?></span>

                <span>
                    <?= date('d/m/Y', strtotime($solicitacao['data_solicitacao'])) ?>
                </span>

                <span class="solicitacao-pi-status <?= htmlspecialchars($status) ?>">
                    <?= htmlspecialchars($solicitacao['status']) ?>
                </span>

                <div class="acoes-mod">

                    <button type="button" class="btn-acao-mod visualizar-mod">
                        <i class="fas fa-eye"></i>
                    </button>

                    <button type="button" class="btn-acao-mod visualizar-questionario">
                        <i class="fas fa-clipboard-list"></i>
                    </button>

                    <button type="button" class="btn-acao-mod aprovar-mod">
                        <i class="fas fa-check"></i>
                    </button>

                    <button type="button" class="btn-acao-mod recusar-mod">
                        <i class="fas fa-times"></i>
                    </button>

                </div>

            </div>

        <?php endforeach; ?>

        <?php if (empty($solicitacoes)): ?>
            <p class="sem-solicitacoes">Nenhuma solicitação de adoção encontrada.</p>
        <?php endif; ?>


    </div>

    <div class="modal-recusa-adocao" id="modalRecusaAdocao">

        <div class="caixa-recusa-mod">

            <h3>⚠ Confirmar recusa da solicitação?</h3>

            <p>Selecione um motivo ou escreva uma observação.</p>

            <div class="motivos-adocao">

                <label>
                    <input type="checkbox">
                    Dados incompletos
                </label>

                <label>
                    <input type="checkbox">
                    Perfil suspeito
                </label>

                <label>
                    <input type="checkbox">
                    Não atende critérios
                </label>

                <label>
                    <input type="checkbox">
                    Outro motivo
                </label>

            </div>

            <textarea placeholder="Observação adicional..."></textarea>

            <div class="botoes-recusa-mod">

                <button
                    class="cancelar-recusa-mod"
                    id="fecharRecusaAdocao">

                    Cancelar

                </button>

                <button type="button" class="confirmar-recusa-adocao">
                    Confirmar suspensão
                </button>
            </div>

        </div>

    </div>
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