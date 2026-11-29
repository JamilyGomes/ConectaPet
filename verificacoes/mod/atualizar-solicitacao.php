<?php
session_start();

header('Content-Type: application/json; charset=utf-8');

function responder($sucesso, $mensagem) {
    echo json_encode([
        'sucesso' => $sucesso,
        'mensagem' => $mensagem
    ]);
    exit;
}

if (!isset($_SESSION['id_usuario'])) {
    responder(false, 'Você precisa estar logado.');
}

require_once __DIR__ . '/../../config/conexao.php';

try {

    // Verifica se o usuário logado é moderador
    $sqlUsuario = "
        SELECT tipo_usuario
        FROM usuarios
        WHERE id_usuario = :id
    ";

    $stmtUsuario = $conexao->prepare($sqlUsuario);
    $stmtUsuario->execute([
        ':id' => $_SESSION['id_usuario']
    ]);

    $usuario = $stmtUsuario->fetch(PDO::FETCH_ASSOC);

    if (!$usuario || $usuario['tipo_usuario'] !== 'mod') {
        responder(false, 'Acesso não autorizado.');
    }

    // Recebe os dados enviados pelo JavaScript
    $idSolicitacao = filter_input(INPUT_POST, 'id_solicitacao', FILTER_VALIDATE_INT);
    $acao = $_POST['acao'] ?? '';

    if (!$idSolicitacao || !in_array($acao, ['aprovar', 'recusar'], true)) {
        responder(false, 'Dados inválidos.');
    }

    $novoStatus = ($acao === 'aprovar') ? 'Aprovado' : 'Recusado';

    // Atualiza somente solicitações pendentes
    $sql = "
        UPDATE solicitacoes_adocao
        SET status = :status
        WHERE id_solicitacao = :id
          AND LOWER(status) = 'pendente'
        RETURNING id_solicitacao
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->execute([
        ':status' => $novoStatus,
        ':id' => $idSolicitacao
    ]);

    if (!$stmt->fetch(PDO::FETCH_ASSOC)) {
        responder(false, 'Solicitação não encontrada ou já foi analisada.');
    }

    responder(true, 'Solicitação ' . strtolower($novoStatus) . ' com sucesso!');

} catch (PDOException $e) {

    responder(false, 'Erro ao atualizar a solicitação.');
}