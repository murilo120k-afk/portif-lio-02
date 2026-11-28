<?php

require_once "conexao.php";

header("Content-Type: application/json; charset=utf-8");

$conexao = mysqli_connect($servidor, $usuario, $senha, $banco);

if (!$conexao) {
    http_response_code(500);
    echo json_encode(["mensagem" => "Erro ao conectar ao banco."], JSON_UNESCAPED_UNICODE);
    exit;
}

$conexao->set_charset("utf8mb4");

$id = (int) ($_GET["id"] ?? 0);

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(["mensagem" => "ID inválido."], JSON_UNESCAPED_UNICODE);
    exit;
}

$stmt = $conexao->prepare("SELECT id, titulo, autor, categoria, quantidade FROM livros WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$livro = $resultado->fetch_assoc();

if (!$livro) {
    http_response_code(404);
    echo json_encode(["mensagem" => "Livro não encontrado."], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode($livro, JSON_UNESCAPED_UNICODE);

$stmt->close();
$conexao->close();
