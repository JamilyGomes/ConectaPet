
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

    // Verifica se é moderador
    $stmtUsuario = $conexao->prepare("
        SELECT tipo_usuario
        FROM usuarios
        WHERE id_usuario = :id
    ");

    $stmtUsuario->execute([
        ':id' => $_SESSION['id_usuario']
    ]);

    $usuario = $stmtUsuario->fetch(PDO::FETCH_ASSOC);

    if (!$usuario || $usuario['tipo_usuario'] !== 'mod') {
        responder(false, 'Acesso não autorizado.');
    }

    $idAnimal = filter_input(
        INPUT_GET,
        'id_animal',
        FILTER_VALIDATE_INT
    );

    if (!$idAnimal) {
        responder(false, 'Animal inválido.');
    }

    $sql = "
        SELECT
            a.id_animal,
            a.nome,
            a.raca,
            a.tipo_animal,
            a.porte,
            a.idade_aproximada,
            a.genero,
            a.vacinado,
            a.peso,
            a.castrado,
            a.foto,
            a.data_cadastro,
            a.status,
            u.nome AS responsavel,
            u.email AS email_responsavel,
            u.telefone AS telefone_responsavel
        FROM animais a
        INNER JOIN usuarios u
            ON u.id_usuario = a.id_usuario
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

    responder(true, 'Dados encontrados.', $animal);

} catch (PDOException $e) {

    responder(false, 'Erro ao buscar os dados do animal.');
}
