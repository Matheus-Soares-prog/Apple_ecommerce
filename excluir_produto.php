<?php
// D = Delete (Excluir) - Remove um produto pelo ID via POST
require_once "conexao.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: consultar_produtos.php");
    exit;
}

$id = isset($_POST["id"]) ? (int) $_POST["id"] : 0;

if ($id <= 0) {
    header("Location: consultar_produtos.php?erro=id_invalido");
    exit;
}

$stmt = mysqli_prepare($conexao, "DELETE FROM produtos_imath WHERE id = ? LIMIT 1");

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

header("Location: consultar_produtos.php");
exit;