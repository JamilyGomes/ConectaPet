<?php
session_start();

require_once __DIR__ . '/../../config/conexao.php';

// Somente administradores podem exportar
if (
    !isset($_SESSION['id_usuario']) ||
    $_SESSION['tipo_usuario'] !== 'adm'
) {
    header('Location: ../../app/Views/pages/user/login.php');
    exit;
}

// Busca os indicadores
$sql = "SELECT
            COUNT(*) FILTER (WHERE status = 'Adotado') AS adocoes,
            COUNT(*) FILTER (WHERE status = 'Aprovado') AS animais_disponiveis,
            COUNT(*) FILTER (WHERE status = 'Pendente') AS pendentes,
            COUNT(*) FILTER (WHERE status = 'Recusado') AS recusadas
        FROM animais";

$dadosAnimais = $conexao->query($sql)->fetch(PDO::FETCH_ASSOC);

// Quantidade de usuários
$sql = "SELECT COUNT(*)
        FROM usuarios
        WHERE tipo_usuario = 'user'";

$usuarios = $conexao->query($sql)->fetchColumn();

// Quantidade de mensagens recebidas
$sql = "SELECT COUNT(*) FROM mensagens_contato";

$mensagens = $conexao->query($sql)->fetchColumn();

// Quantidade total de publicações aprovadas
$publicacoesAprovadas = $dadosAnimais['animais_disponiveis'];

// Prepara o arquivo CSV
header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="relatorio_conectapet.csv"');

echo "\xEF\xBB\xBF";

$arquivo = fopen('php://output', 'w');

fputcsv($arquivo, ['Indicador', 'Quantidade'], ';');

fputcsv($arquivo, ['Data de geração', date('d/m/Y H:i')], ';');
fputcsv($arquivo, ['Acessos ao site', 'Não registrado'], ';');
fputcsv($arquivo, ['Adoções concluídas', $dadosAnimais['adocoes']], ';');
fputcsv($arquivo, ['Animais disponíveis', $dadosAnimais['animais_disponiveis']], ';');
fputcsv($arquivo, ['Publicações aprovadas', $publicacoesAprovadas], ';');
fputcsv($arquivo, ['Publicações pendentes', $dadosAnimais['pendentes']], ';');
fputcsv($arquivo, ['Publicações recusadas', $dadosAnimais['recusadas']], ';');
fputcsv($arquivo, ['Usuários cadastrados', $usuarios], ';');
fputcsv($arquivo, ['Mensagens recebidas', $mensagens], ';');

fclose($arquivo);
exit;