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

    $idSolicitacao = filter_input(
        INPUT_GET,
        'id_solicitacao',
        FILTER_VALIDATE_INT
    );

    if (!$idSolicitacao) {
        responder(false, 'Solicitação inválida.');
    }

    $sql = "
        SELECT
            s.id_solicitacao,
            s.status,

            u.nome AS nome_adotante,
            u.email AS email_adotante,
            u.telefone AS telefone_adotante,
            u.cpf AS cpf_adotante,
            u.foto_perfil,

            a.nome AS nome_animal,
            a.tipo_animal,
            a.idade_aproximada,
            a.foto AS foto_animal,

            q.tipo_residencia,
            q.outro_tipo,
            q.situacao_imovel,
            q.possui_animais,
            q.permite_animais,
            q.estrutura,

            c.quantidade_pessoas,
            c.criancas,
            c.numero_criancas,
            c.todos_concordam,

            e.teve_animais,
            e.possui_animais AS experiencia_possui_animais,
            e.descricao_animais,
            e.animais_vacinados,

            cu.horas_sozinho,
            cu.responsavel,
            cu.condicoes

        FROM solicitacoes_adocao s

        INNER JOIN usuarios u
            ON u.id_usuario = s.id_usuario

        INNER JOIN animais a
            ON a.id_animal = s.id_animal

        LEFT JOIN questionario_adocao q
            ON q.id_questionario = s.id_questionario

        LEFT JOIN conviventes_adocao c
            ON c.id_questionario = s.id_questionario

        LEFT JOIN experiencia_animais_adocao e
            ON e.id_questionario = s.id_questionario

        LEFT JOIN cuidados_adocao cu
            ON cu.id_questionario = s.id_questionario

        WHERE s.id_solicitacao = :id
    ";

    $stmt = $conexao->prepare($sql);

    $stmt->execute([
        ':id' => $idSolicitacao
    ]);

    $dados = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$dados) {
        responder(false, 'Solicitação não encontrada.');
    }

    responder(true, 'Dados encontrados.', $dados);

} catch (PDOException $e) {

    responder(false, 'Erro ao buscar os detalhes da solicitação.');
}