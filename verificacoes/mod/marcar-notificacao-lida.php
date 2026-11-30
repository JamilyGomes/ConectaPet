<?php
session_start();

header('Content-Type: application/json');

if (
    !isset($_SESSION['id_usuario']) ||
    !in_array($_SESSION['tipo_usuario'], ['mod', 'adm'])
) {
    http_response_code(403);
    echo json_encode(['sucesso' => false]);
    exit;
}

require_once __DIR__ . '/../../config/conexao.php';

$idNotificacao = filter_input(INPUT_POST, 'id_notificacao', FILTER_VALIDATE_INT);

if (!$idNotificacao) {
    http_response_code(400);
    echo json_encode(['sucesso' => false]);
    exit;
}

$sql = "UPDATE notificacoes
        SET lida = TRUE
        WHERE id_notificacao = :id
        AND (id_usuario_destino = :usuario OR id_usuario_destino IS NULL)";

$consulta = $conexao->prepare($sql);

$consulta->execute([
    'id' => $idNotificacao,
    'usuario' => $_SESSION['id_usuario']
]);

echo json_encode(['sucesso' => true]);