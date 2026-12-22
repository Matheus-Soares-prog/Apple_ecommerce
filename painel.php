<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.html");
    exit;
}

$nome  = $_SESSION["usuario_nome"] ?? "Usuário";
$email = $_SESSION["usuario_email"] ?? "";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iMath - Painel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="cadastrar_usuarios.css">
</head>
<body>
    <header>
        <nav id="menu">
            <ul>
                <li><a href="menuapple.html">Início</a></li>
                <li><a href="catalogo.html">Produtos</a></li>
                <li class="logo-item">
                    <a href="menuapple.html">i<span>Math</span></a>
                </li>
                <li><a href="comparativo.html">Comparativo</a></li>
                <li><a href="contato.html">Contato</a></li>
            </ul>
        </nav>
    </header>

    <main class="auth-container">
        <h1>Olá, <?php echo htmlspecialchars($nome, ENT_QUOTES, "UTF-8"); ?></h1>
        <p><?php echo htmlspecialchars($email, ENT_QUOTES, "UTF-8"); ?></p>
        <p><a href="logout.php">Sair</a></p>
    </main>

    <footer>
        <p>&copy; 2026 iMath. Todos os direitos reservados.</p>
    </footer>
</body>
</html>