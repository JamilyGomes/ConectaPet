<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

if (
    !isset($_SESSION['id_usuario']) ||
    $_SESSION['tipo_usuario'] !== 'mod'
) {
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Acesso não autorizado.'
    ]);
    exit;
}

require_once __DIR__ . '/../../config/conexao.php';

$idMod = $_SESSION['id_usuario'];
$idAdm = filter_input(INPUT_POST, 'id_adm', FILTER_VALIDATE_INT);
$mensagem = trim($_POST['mensagem'] ?? '');

if (!$idAdm || $mensagem === '') {
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Preencha todos os campos.'
    ]);
    exit;
}

try {

    // Verifica se o administrador existe
    $sql = "SELECT id_usuario
            FROM usuarios
            WHERE id_usuario = :id_adm
            AND tipo_usuario = 'adm'";

    $consulta = $conexao->prepare($sql);
    $consulta->execute(['id_adm' => $idAdm]);

    if (!$consulta->fetch()) {
        throw new Exception('Administrador não encontrado.');
    }

    // Procura uma conversa existente
    $sql = "SELECT id_conversa
            FROM conversas
            WHERE id_adm = :id_adm
            AND id_mod = :id_mod";

    $consulta = $conexao->prepare($sql);
    $consulta->execute([
        'id_adm' => $idAdm,
        'id_mod' => $idMod
    ]);

    $conversa = $consulta->fetch(PDO::FETCH_ASSOC);

    // Cria a conversa se ainda não existir
    if (!$conversa) {

        $sql = "INSERT INTO conversas (id_adm, id_mod)
                VALUES (:id_adm, :id_mod)
                RETURNING id_conversa";

        $consulta = $conexao->prepare($sql);
        $consulta->execute([
            'id_adm' => $idAdm,
            'id_mod' => $idMod
        ]);

        $idConversa = $consulta->fetchColumn();

    } else {
        $idConversa = $conversa['id_conversa'];
    }

    // Salva a mensagem
    $sql = "INSERT INTO mensagens_chat
            (id_conversa, id_remetente, id_destinatario, mensagem)
            VALUES
            (:id_conversa, :remetente, :destinatario, :mensagem)";

    $consulta = $conexao->prepare($sql);
    $consulta->execute([
        'id_conversa' => $idConversa,
        'remetente' => $idMod,
        'destinatario' => $idAdm,
        'mensagem' => $mensagem
    ]);

    echo json_encode([
        'sucesso' => true,
        'mensagem' => 'Mensagem enviada!'
    ]);

} catch (Exception $erro) {

    echo json_encode([
        'sucesso' => false,
        'mensagem' => $erro->getMessage()
    ]);
}