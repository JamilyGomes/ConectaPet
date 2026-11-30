
<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

function responder($sucesso, $mensagem, $dados = null) {
    echo json_encode([
        'sucesso' => $sucesso,
        'mensagem' => $mensagem,
        'dados' => $dados
    ]);
    exit;
}

if (!isset($_SESSION['id_usuario'])) {
    responder(false, 'Você precisa estar logado.');
}

require_once __DIR__ . '/../../config/conexao.php';

try {

    // Verifica se o usuário é moderador
    $stmtUsuario = $conexao->prepare(
        "SELECT tipo_usuario FROM usuarios WHERE id_usuario = :id"
    );

    $stmtUsuario->execute([
        ':id' => $_SESSION['id_usuario']
    ]);

    $usuario = $stmtUsuario->fetch(PDO::FETCH_ASSOC);

    if (!$usuario || $usuario['tipo_usuario'] !== 'mod') {
        responder(false, 'Acesso não autorizado.');
    }

    // Recebe o ID do animal
    $idAnimal = filter_input(INPUT_GET, 'id_animal', FILTER_VALIDATE_INT);

    if (!$idAnimal) {
        responder(false, 'Animal inválido.');
    }

    // Busca os dados do animal e das três tabelas
    $sql = "
        SELECT
            a.nome,
            a.raca,
            a.tipo_animal,
            a.genero,
            a.vacinado,
            a.peso,
            a.castrado,

            c.interacao_pessoas,
            c.detalhes_interacao,
            c.convivencia_animais,
            c.especies_convivencia,
            c.convivencia_criancas,
            c.ambiente,
            c.cuidados_especiais,
            c.detalhes_saude,

            h.motivo_doacao,
            h.detalhes_motivo,
            h.como_adquiriu,
            h.detalhes_aquisicao,
            h.tempo_com_animal,

            ad.itens,
            ad.veterinario,
            ad.info_adicional,
            ad.atualizacoes

        FROM animais a

        LEFT JOIN comportamento_animais c
            ON c.id_animal = a.id_animal

        LEFT JOIN historico_doacao h
            ON h.id_animal = a.id_animal

        LEFT JOIN apoio_doacao ad
            ON ad.id_animal = a.id_animal

        WHERE a.id_animal = :id
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->execute([
        ':id' => $idAnimal
    ]);

    $animal = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$animal) {
        responder(false, 'Animal não encontrado.');
    }

    responder(true, 'Questionário encontrado.', $animal);

} catch (PDOException $e) {

    responder(false, 'Erro ao buscar o questionário do animal.');

}
