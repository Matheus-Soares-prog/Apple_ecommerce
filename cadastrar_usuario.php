<?php
require_once "conexao.php";

// 2. Aceita apenas envio por POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: cadastrar_usuario.html");
    exit;
}

$nome  = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");
$senha = $_POST["senha"] ?? "";

if ($nome === "" || $email === "" || $senha === "") {
    die("Preencha todos os campos.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Informe um e-mail válido.");
}

// 3. Verifica se o e-mail já existe (SELECT preparado)
$sql_check = "SELECT id FROM usuarios_imath WHERE email = ? LIMIT 1";
$stmt_check = mysqli_prepare($conexao, $sql_check);

if (!$stmt_check) {
    die("Erro ao preparar consulta: " . mysqli_error($conexao));
}

mysqli_stmt_bind_param($stmt_check, "s", $email);
mysqli_stmt_execute($stmt_check);
mysqli_stmt_store_result($stmt_check);

if (mysqli_stmt_num_rows($stmt_check) > 0) {
    mysqli_stmt_close($stmt_check);
    mysqli_close($conexao);
    die("Este e-mail já está cadastrado. <a href='login.html'>Ir para o login</a>");
}

mysqli_stmt_close($stmt_check);

// 4. Gera o hash da senha e grava no banco (INSERT preparado)
$senha_hash = password_hash($senha, PASSWORD_DEFAULT);

$sql_insert = "INSERT INTO usuarios_imath (nome, email, senha_hash) VALUES (?, ?, ?)";
$stmt_insert = mysqli_prepare($conexao, $sql_insert);

if (!$stmt_insert) {
    die("Erro ao preparar cadastro: " . mysqli_error($conexao));
}

mysqli_stmt_bind_param($stmt_insert, "sss", $nome, $email, $senha_hash);

if (mysqli_stmt_execute($stmt_insert)) {
    echo "Conta criada com sucesso! <a href='login.html'>Fazer login</a>";
} else {
    echo "Erro ao cadastrar usuário: " . mysqli_stmt_error($stmt_insert);
}

mysqli_stmt_close($stmt_insert);
mysqli_close($conexao);