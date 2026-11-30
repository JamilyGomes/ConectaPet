<?php
$tituloTabela = $tituloTabela ?? 'Publicações';
$publicacoes = $publicacoes ?? [];
?>

<div class="admin-container-mod">

    <div class="header-home-mod">
        <div class="overlay-home-mod">
            <h1>Publicações</h1>
            <p>Visualize, analise e modere as publicações enviadas antes de sua aprovação.</p>
        </div>
    </div>
    <div class="topo-tabela-mod">

        <div class="filtro-mod">

            <select id="filtroStatus">
                <option value="todos">Todos</option>
                <option value="Pendente">Pendente</option>
                <option value="Aprovado">Aprovado</option>
                <option value="Recusado">Recusado</option>
            </select>

        </div>

    </div>

    <div class="tabela-mod">

        <div class="tabela-header-mod publicacao-header-mod">

            <span>Publicação</span>
            <span>Autor</span>
            <span>Data de envio</span>
            <span>Status</span>
            <span>Ações</span>

        </div>

        <?php foreach ($publicacoes as $p): ?>

            <?php
            $classeStatus = match ($p['status']) {
                'Aprovado' => 'aprovado-mod',
                'Recusado' => 'recusado-mod',
                default => 'pendente-mod'
            };
            ?>

            <div
                class="linha-mod publicacao-linha-mod"
                data-id-animal="<?= (int) $p['id_animal'] ?>">

                <span><?= htmlspecialchars($p['titulo']) ?></span>

                <span><?= $p['autor'] ?></span>

                <span><?= $p['data'] ?></span>

                <span class="status-mod <?= $classeStatus ?>">
                    <?= htmlspecialchars($p['status']) ?>
                </span>

                <div class="acoes-mod">

                    <button class="btn-acao-mod visualizar-mod">
                        <i class="fas fa-eye"></i>
                    </button>

                    <button class="btn-acao-mod" onclick="abrirModalFormulario(this)">
                        <i class="fas fa-clipboard-list"></i>
                    </button>

                    <button class="btn-acao-mod aprovar-mod">
                        <i class="fas fa-check"></i>
                    </button>

                    <button class="btn-acao-mod recusar-mod">
                        <i class="fas fa-times"></i>
                    </button>

                </div>

            </div>

        <?php endforeach ?>

    </div>

</div>