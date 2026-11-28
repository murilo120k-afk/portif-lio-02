<?php

require_once "conexao.php";

header("Content-Type: application/json; charset=utf-8");

function responder($dados, $status = 200)
{
    http_response_code($status);
    echo json_encode($dados, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    responder(["mensagem" => "Método não permitido. Use POST."], 405);
}

$conexao = mysqli_connect($servidor, $usuario, $senha, $banco);

if (!$conexao) {
    responder(["mensagem" => "Erro ao conectar ao banco de dados."], 500);
}

mysqli_set_charset($conexao, "utf8mb4");

// Lê o ID enviado via JSON ou formulário POST
$entrada = json_decode(file_get_contents("php://input"), true);
$id = (int) ($entrada["id"] ?? $_POST["id"] ?? 0);

if ($id <= 0) {
    mysqli_close($conexao);
    responder(["mensagem" => "ID do livro inválido."], 400);
}

$stmt = mysqli_prepare($conexao, "DELETE FROM livros WHERE id = ?");

if (!$stmt) {
    mysqli_close($conexao);
    responder(["mensagem" => "Erro ao preparar exclusão."], 500);
}

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    $linhasAfetadas = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conexao);

    if ($linhasAfetadas === 0) {
        responder(["mensagem" => "Livro não encontrado ou já excluído."], 404);
    }

    responder(["mensagem" => "Livro excluído com sucesso!"]);
}

$erro = mysqli_stmt_error($stmt);
mysqli_stmt_close($stmt);
mysqli_close($conexao);
responder(["mensagem" => "Erro ao excluir livro: " . $erro], 500);
