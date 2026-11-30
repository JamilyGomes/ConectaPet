
<?php

session_start();

header('Content-Type: application/json');

if (
    !isset($_SESSION['id_usuario']) ||
    !in_array($_SESSION['tipo_usuario'] ?? '', ['adm', 'mod'])
) {
    http_response_code(403);
    echo json_encode(['erro' => 'Acesso não autorizado.']);
    exit;
}

require_once __DIR__ . '/../../config/conexao.php';

$id_animal = filter_input(INPUT_GET, 'id_animal', FILTER_VALIDATE_INT);

if (!$id_animal) {
    http_response_code(400);
    echo json_encode(['erro' => 'Animal não informado.']);
    exit;
}

try {

    $sql = "
        SELECT
            a.id_animal,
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

            ap.itens,
            ap.veterinario,
            ap.info_adicional,
            ap.atualizacoes

        FROM animais a

        LEFT JOIN comportamento_animais c
            ON c.id_animal = a.id_animal

        LEFT JOIN historico_doacao h
            ON h.id_animal = a.id_animal

        LEFT JOIN apoio_doacao ap
            ON ap.id_animal = a.id_animal

        WHERE a.id_animal = :id_animal
    ";

    $consulta = $conexao->prepare($sql);
    $consulta->execute([':id_animal' => $id_animal]);

    $animal = $consulta->fetch(PDO::FETCH_ASSOC);

    if (!$animal) {
        http_response_code(404);
        echo json_encode(['erro' => 'Publicação não encontrada.']);
        exit;
    }

    echo json_encode([
        'sucesso' => true,
        'questionario' => $animal
    ]);

} catch (PDOException $erro) {

    http_response_code(500);

    echo json_encode([
        'erro' => 'Erro ao buscar o questionário.'
    ]);
}
