<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

if (
    !isset($_SESSION['id_usuario']) ||
    $_SESSION['tipo_usuario'] !== 'adm'
) {
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Acesso não autorizado.'
    ]);
    exit;
}

require_once __DIR__ . '/../../config/conexao.php';

$idAdm = $_SESSION['id_usuario'];
$idMod = filter_input(INPUT_POST, 'id_mod', FILTER_VALIDATE_INT);
$mensagem = trim($_POST['mensagem'] ?? '');

if (!$idMod || $mensagem === '') {
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Preencha todos os campos.'
    ]);
    exit;
}

try {

    // Verifica se o destinatário é um moderador
    $sql = "SELECT id_usuario
        FROM usuarios
        WHERE id_usuario = :id
        AND tipo_usuario = 'mod'";

    $consulta = $conexao->prepare($sql);
    $consulta->execute(['id' => $idMod]);

    if (!$consulta->fetchColumn()) {
        throw new Exception('Moderador não encontrado.');
    }

    // Cria a conversa caso ainda não exista
    $sql = "INSERT INTO conversas (id_adm, id_mod)
        VALUES (:id_adm, :id_mod)
        ON CONFLICT (id_adm, id_mod) DO NOTHING";

    $consulta = $conexao->prepare($sql);

    $consulta->execute([
        'id_adm' => $idAdm,
        'id_mod' => $idMod
    ]);

    // Busca o ID da conversa
    $sql = "SELECT id_conversa
        FROM conversas
        WHERE id_adm = :id_adm
        AND id_mod = :id_mod";

    $consulta = $conexao->prepare($sql);

    $consulta->execute([
        'id_adm' => $idAdm,
        'id_mod' => $idMod
    ]);

    $idConversa = $consulta->fetchColumn();

    // Salva a resposta do administrador
    $sql = "INSERT INTO mensagens_chat
            (id_conversa, id_remetente, id_destinatario, mensagem)
            VALUES
            (:id_conversa, :remetente, :destinatario, :mensagem)";

    $consulta = $conexao->prepare($sql);

    $consulta->execute([
        'id_conversa' => $idConversa,
        'remetente' => $idAdm,
        'destinatario' => $idMod,
        'mensagem' => $mensagem
    ]);

    echo json_encode([
        'sucesso' => true,
        'mensagem' => 'Resposta enviada!'
    ]);
} catch (Exception $erro) {

    echo json_encode([
        'sucesso' => false,
        'mensagem' => $erro->getMessage()
    ]);
}
