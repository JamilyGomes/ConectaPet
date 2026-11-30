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

$idUsuario = filter_input(INPUT_POST, 'id_usuario', FILTER_VALIDATE_INT);

if (!$idUsuario) {
    http_response_code(400);
    echo json_encode(['sucesso' => false]);
    exit;
}

try {

    // Busca a conta e seu status atual
    $sql = "SELECT status_conta
            FROM usuarios
            WHERE id_usuario = :id
            AND tipo_usuario IN ('user', 'mod')";

    $consulta = $conexao->prepare($sql);
    $consulta->execute([':id' => $idUsuario]);

    $usuario = $consulta->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        http_response_code(404);
        echo json_encode(['sucesso' => false]);
        exit;
    }

    // Alterna o status
    $novoStatus = $usuario['status_conta'] === 'Ativo'
        ? 'Suspenso'
        : 'Ativo';

    $sql = "UPDATE usuarios
            SET status_conta = :status
            WHERE id_usuario = :id";

    $atualizar = $conexao->prepare($sql);

    $atualizar->execute([
        ':status' => $novoStatus,
        ':id' => $idUsuario
    ]);

    // Registra a suspensão ou reativação no histórico
    $acao = $novoStatus === 'Suspenso' ? 'Suspensão' : 'Reativação';

    $descricao = $novoStatus === 'Suspenso'
        ? 'Conta suspensa pelo administrador.'
        : 'Conta reativada pelo administrador.';

    $sqlHistorico = "INSERT INTO historico_contas
                 (id_usuario, id_administrador, acao, descricao)
                 VALUES
                 (:id_usuario, :id_administrador, :acao, :descricao)";

    $historico = $conexao->prepare($sqlHistorico);

    $historico->execute([
        ':id_usuario' => $idUsuario,
        ':id_administrador' => $_SESSION['id_usuario'],
        ':acao' => $acao,
        ':descricao' => $descricao
    ]);

    echo json_encode([
        'sucesso' => true,
        'status' => $novoStatus
    ]);
} catch (PDOException $erro) {

    http_response_code(500);
    echo json_encode(['sucesso' => false]);
}
