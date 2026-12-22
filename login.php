<?php
session_start();
require_once "conexao.php";

// Só aceita envio vindo do formulário (POST)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.html");
    exit;
}

// 1. Lê e limpa os dados enviados
$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";

if ($email === "" || $senha === "") {
    die("Preencha e-mail e senha. <a href='login.html'>Voltar</a>");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Informe um e-mail válido. <a href='login.html'>Voltar</a>");
}

// 2. Busca o usuário pelo e-mail (SELECT preparado)
$sql = "SELECT id, nome, email, senha_hash FROM usuarios_imath WHERE email = ? LIMIT 1";
$stmt = mysqli_prepare($conexao, $sql);

if (!$stmt) {
    die("Erro ao preparar consulta: " . mysqli_error($conexao));
}

mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$usuario = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);

// 3. Valida existência e senha contra o hash salvo no banco
if (!$usuario || !password_verify($senha, $usuario["senha_hash"])) {
    mysqli_close($conexao);
    die("E-mail ou senha inválidos. <a href='login.html'>Tentar novamente</a>");
}

// 4. Inicia/renova a sessão do usuário autenticado
session_regenerate_id(true);
$_SESSION["usuario_id"]    = $usuario["id"];
$_SESSION["usuario_nome"]  = $usuario["nome"];
$_SESSION["usuario_email"] = $usuario["email"];

mysqli_close($conexao);

// 5. Redireciona para a área logada
header("Location: painel.php");
exit;