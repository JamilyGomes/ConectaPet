<?php
session_start();

header('Content-Type: application/json');

if (
    !isset($_SESSION['id_usuario']) ||
    $_SESSION['tipo_usuario'] !== 'adm'
) {
    http_response_code(403);
    echo json_encode(['sucesso' => false]);
    exit;
}

require_once __DIR__ . '/../../config/conexao.php';

$idUsuario = filter_input(INPUT_GET, 'id_usuario', FILTER_VALIDATE_INT);

if (!$idUsuario) {
    http_response_code(400);
    echo json_encode(['sucesso' => false]);
    exit;
}

try {

    $sql = "SELECT
                h.acao,
                h.descricao,
                TO_CHAR(h.data_acao, 'DD/MM/YYYY HH24:MI') AS data
            FROM historico_contas h
            WHERE h.id_usuario = :id
            ORDER BY h.data_acao DESC";

    $consulta = $conexao->prepare($sql);
    $consulta->execute([':id' => $idUsuario]);

    echo json_encode([
        'sucesso' => true,
        'historico' => $consulta->fetchAll(PDO::FETCH_ASSOC)
    ]);

} catch (PDOException $erro) {

    http_response_code(500);
    echo json_encode(['sucesso' => false]);
}