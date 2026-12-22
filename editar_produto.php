<?php
// U = Update (Atualizar) - Busca e atualiza os dados de um produto pelo ID
require_once "conexao.php";

$erro = "";
$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id     = isset($_POST["id"]) ? (int) $_POST["id"] : 0;
    $modelo = trim($_POST["modelo"] ?? "");
    $preco  = str_replace(",", ".", trim($_POST["preco"] ?? ""));
    $imagem = trim($_POST["imagem"] ?? "");

    if ($id <= 0) {
        $erro = "ID de produto inválido.";
    } elseif ($modelo === "" || $preco === "" || !is_numeric($preco) || (float) $preco < 0) {
        $erro = "Preencha o modelo e um preço válido.";
    } else {
        $precoFloat = (float) $preco;
        $stmt = mysqli_prepare(
            $conexao,
            "UPDATE produtos_imath SET modelo = ?, preco = ?, imagem = ? WHERE id = ?"
        );

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sdsi", $modelo, $precoFloat, $imagem, $id);

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: consultar_produtos.php");
                exit;
            }

            $erro = "Não foi possível atualizar o produto.";
            mysqli_stmt_close($stmt);
        } else {
            $erro = "Erro ao preparar a consulta de atualização.";
        }
    }
}

if ($id <= 0) {
    header("Location: consultar_produtos.php");
    exit;
}

$produto = null;
$stmtBusca = mysqli_prepare(
    $conexao,
    "SELECT id, modelo, preco, imagem FROM produtos_imath WHERE id = ? LIMIT 1"
);

if ($stmtBusca) {
    mysqli_stmt_bind_param($stmtBusca, "i", $id);
    mysqli_stmt_execute($stmtBusca);
    $resultado = mysqli_stmt_get_result($stmtBusca);
    $produto = mysqli_fetch_assoc($resultado);
    mysqli_stmt_close($stmtBusca);
}

if (!$produto) {
    header("Location: consultar_produtos.php");
    exit;
}

$modeloAtual = isset($_POST["modelo"]) ? trim($_POST["modelo"]) : $produto["modelo"];
$precoAtual  = isset($_POST["preco"]) ? trim($_POST["preco"]) : number_format((float) $produto["preco"], 2, ".", "");
$imagemAtual = isset($_POST["imagem"]) ? trim($_POST["imagem"]) : $produto["imagem"];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar produto — iMath</title>
  <link rel="stylesheet" href="crud_produtos.css">
</head>
<body>
  <main class="crud-container crud-container--form">
    <div class="crud-topo">
      <h1>Editar produto</h1>
      <a class="btn btn-secundario" href="consultar_produtos.php">Voltar</a>
    </div>

    <?php if ($erro !== ""): ?>
      <div class="crud-alerta"><?php echo htmlspecialchars($erro, ENT_QUOTES, "UTF-8"); ?></div>
    <?php endif; ?>

    <form class="crud-form" action="editar_produto.php?id=<?php echo $id; ?>" method="POST">
      <input type="hidden" name="id" value="<?php echo $id; ?>">

      <div class="campo">
        <label for="modelo">Modelo</label>
        <input
          type="text"
          id="modelo"
          name="modelo"
          required
          value="<?php echo htmlspecialchars($modeloAtual, ENT_QUOTES, "UTF-8"); ?>"
        >
      </div>

      <div class="campo">
        <label for="preco">Preço (R$)</label>
        <input
          type="text"
          id="preco"
          name="preco"
          required
          value="<?php echo htmlspecialchars($precoAtual, ENT_QUOTES, "UTF-8"); ?>"
        >
      </div>

      <div class="campo">
        <label for="imagem">Caminho ou URL da imagem</label>
        <input
          type="text"
          id="imagem"
          name="imagem"
          value="<?php echo htmlspecialchars($imagemAtual, ENT_QUOTES, "UTF-8"); ?>"
        >
      </div>

      <button class="btn" type="submit">Salvar alterações</button>
    </form>
  </main>
</body>
</html>