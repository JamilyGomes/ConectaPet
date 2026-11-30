<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

if (
    !isset($_SESSION['id_usuario']) ||
    $_SESSION['tipo_usuario'] !== 'mod'
) {
    echo json_encode([]);
    exit;
}

require_once __DIR__ . '/../../config/conexao.php';

$idMod = $_SESSION['id_usuario'];
$idAdm = filter_input(INPUT_GET, 'id_adm', FILTER_VALIDATE_INT);

if (!$idAdm) {
    echo json_encode([]);
    exit;
}

$sql = "SELECT
            m.id_mensagem_chat,
            m.id_remetente,
            m.mensagem,
            m.data_envio,
            u.nome AS nome_remetente
        FROM mensagens_chat m
        INNER JOIN conversas c
            ON c.id_conversa = m.id_conversa
        INNER JOIN usuarios u
            ON u.id_usuario = m.id_remetente
        WHERE c.id_adm = :id_adm
          AND c.id_mod = :id_mod
        ORDER BY m.data_envio ASC";

$consulta = $conexao->prepare($sql);

$consulta->execute([
    'id_adm' => $idAdm,
    'id_mod' => $idMod
]);

$mensagens = $consulta->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($mensagens);