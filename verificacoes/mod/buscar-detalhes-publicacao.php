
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
            a.idade_aproximada,
            a.tipo_animal,
            a.genero,
            a.vacinado,
            a.peso,
            a.castrado,
            a.foto,
            a.mensagem,
            a.localizacao,
            u.nome AS autor,
            u.email,
            u.telefone,
            u.foto_perfil
        FROM animais a
        INNER JOIN usuarios u
            ON a.id_usuario = u.id_usuario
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
        'animal' => $animal
    ]);

} catch (PDOException $erro) {

    http_response_code(500);
    echo json_encode([
        'erro' => 'Erro ao buscar publicação.'
    ]);
}
