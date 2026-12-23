<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contato.html");
    exit;
}

require_once "conexao.php";
$conexao->set_charset("utf8mb4");

$assuntosPermitidos = ["duvida", "suporte", "garantia", "outros"];

$nome = trim($_POST["nome"] ?? "");
$email = trim($_POST["email"] ?? "");
$telefone = trim($_POST["telefone"] ?? "");
$assunto = trim($_POST["assunto"] ?? "");
$mensagem = trim($_POST["mensagem"] ?? "");

$sucesso = false;
$tituloAviso = "Não foi possível enviar";
$textoAviso = "Verifique os campos obrigatórios e tente novamente.";

if ($nome !== "" && $email !== "" && $mensagem !== "" && in_array($assunto, $assuntosPermitidos, true)) {
    $telefoneValor = ($telefone === "") ? null : $telefone;

    $sql = "INSERT INTO contatos_imath (nome, email, telefone, assunto, mensagem) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conexao->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("sssss", $nome, $email, $telefoneValor, $assunto, $mensagem);

        if ($stmt->execute()) {
            $sucesso = true;
            $tituloAviso = "Mensagem enviada com sucesso";
            $textoAviso = "Obrigado pelo contato, " . htmlspecialchars($nome, ENT_QUOTES, "UTF-8") . "! Nossa equipe retornará em breve.";
        } else {
            $textoAviso = "Ocorreu um erro ao registrar sua mensagem. Tente novamente.";
        }

        $stmt->close();
    } else {
        $textoAviso = "Erro interno ao preparar o envio.";
    }
}

$conexao->close();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <title>Contato - iMath</title>
    <link rel="stylesheet" href="contatoapple.css">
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

    <section class="aviso-section">
        <div class="aviso-card <?= $sucesso ? 'sucesso' : 'erro' ?>">
            <h1><?= htmlspecialchars($tituloAviso, ENT_QUOTES, "UTF-8") ?></h1>
            <p><?= $textoAviso ?></p>
            <a href="contato.html" class="btn-voltar">Voltar para Contato</a>
        </div>
    </section>

    <footer>
        <p>
            <strong>iMath - Loja Física</strong>
            Endereço: Av. Principal, 1000 - Centro, Gravataí - RS<br>
            Horário: Segunda a Sexta, das 09h às 18h | Sábados, das 09h às 13h.
        </p>
        <p>&copy; 2026 iMath. Todos os direitos reservados.</p>
    </footer>
</body>
</html>