<?php
// C = Create (Cadastrar) - Insere um novo produto em produtos_imath
require_once "conexao.php";

$mensagem = "";
$sucesso  = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $modelo = trim($_POST["modelo"] ?? "");
    $preco  = str_replace(",", ".", trim($_POST["preco"] ?? ""));
    $imagem = trim($_POST["imagem"] ?? "");

    if ($modelo === "" || $preco === "" || $imagem === "") {
        $mensagem = "Erro: preencha todos os campos.";
    } elseif (!is_numeric($preco) || (float) $preco < 0) {
        $mensagem = "Erro: informe um preço válido.";
    } else {
        $precoFloat = (float) $preco;
        $sql = "INSERT INTO produtos_imath (modelo, preco, imagem) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($conexao, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sds", $modelo, $precoFloat, $imagem);

            if (mysqli_stmt_execute($stmt)) {
                $mensagem = "Produto cadastrado com sucesso!";
                $sucesso  = true;
            } else {
                $mensagem = "Erro ao inserir: " . mysqli_stmt_error($stmt);
            }

            mysqli_stmt_close($stmt);
        } else {
            $mensagem = "Erro ao preparar consulta: " . mysqli_error($conexao);
        }
    }
} else {
    $mensagem = "Envie o formulário para cadastrar um produto.";
}

mysqli_close($conexao);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Cadastro de Produtos - iMath</title>
  <link href="estilo.css" rel="stylesheet" />
  <style>
    /* Adapta apenas o fluxo vertical desta página sem alterar o card do estilo.css */
    body.pagina-cadastro {
      flex-direction: column;
      justify-content: space-between;
      align-items: stretch;
      padding: 0;
    }

    body.pagina-cadastro > header {
      width: 100%;
      background-color: #ffffff;
      border-bottom: 1px solid #e5e5ea;
    }

    #menu ul {
      list-style: none;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 28px;
      padding: 16px 24px;
      flex-wrap: wrap;
    }

    #menu a {
      text-decoration: none;
      color: #1d1d1f;
      font-family: 'Inter', sans-serif;
      font-size: 14px;
      font-weight: 500;
      transition: color 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
    }

    #menu a:hover {
      color: #0071e3;
    }

    #menu .logo-item a {
      font-family: 'Poppins', sans-serif;
      font-size: 20px;
      font-weight: 700;
    }

    #menu .logo-item span {
      color: #0071e3;
    }

    body.pagina-cadastro > main.contato-container {
      margin: 48px auto;
    }

    .status-cadastro {
      padding: 12px 14px;
      border-radius: 10px;
      font-size: 14px;
      text-align: center;
      border: 1px solid #fecaca;
      background-color: #fef2f2;
      color: #991b1b;
    }

    .status-cadastro--ok {
      border-color: #bbf7d0;
      background-color: #f0fdf4;
      color: #166534;
    }

    .acoes-cadastro {
      display: flex;
      gap: 10px;
      justify-content: center;
      flex-wrap: wrap;
      margin-top: 18px;
    }

    .acoes-cadastro a {
      text-decoration: none;
      font-family: 'Poppins', sans-serif;
      font-size: 14px;
      font-weight: 600;
      padding: 10px 16px;
      border-radius: 10px;
      background-color: #0071e3;
      color: #ffffff;
      transition: color 0.2s ease, background-color 0.2s ease, border-color 0.2s ease;
    }

    .acoes-cadastro a:hover {
      background-color: #005bb5;
      color: #ffffff;
    }

    .acoes-cadastro a.btn-secundario {
      background-color: transparent;
      color: #0071e3;
      border: 1px solid #0071e3;
    }

    .acoes-cadastro a.btn-secundario:hover {
      background-color: #0071e3;
      color: #ffffff;
      border-color: #0071e3;
    }

    body.pagina-cadastro > footer {
      width: 100%;
      background-color: #ffffff;
      border-top: 1px solid #e5e5ea;
      padding: 16px 24px;
      text-align: center;
      color: #515154;
      font-size: 13px;
    }

    @media (max-width: 768px) {
      body.pagina-cadastro > main.contato-container {
        margin: 20px auto;
        max-width: calc(100% - 30px);
      }
    }
  </style>
</head>
<body class="pagina-cadastro">

  <header>
    <nav id="menu">
      <ul>
        <li><a href="menuapple.html">Início</a></li>
        <li><a href="catalogo.html">Produtos</a></li>
        <li class="logo-item"><a href="menuapple.html">i<span>Math</span></a></li>
        <li><a href="comparativo.html">Comparativo</a></li>
        <li><a href="contato.html">Contato</a></li>
      </ul>
    </nav>
  </header>

  <main class="contato-container">
    <h2>Cadastro de Produtos - iMath</h2>

    <p class="status-cadastro <?php echo $sucesso ? 'status-cadastro--ok' : ''; ?>">
      <?php echo htmlspecialchars($mensagem, ENT_QUOTES, "UTF-8"); ?>
    </p>

    <div class="acoes-cadastro">
      <a href="cadastrar_produto.html">Cadastrar outro</a>
      <a class="btn-secundario" href="consultar_produtos.php">Voltar ao catálogo</a>
    </div>
  </main>

  <footer>
    <p>&copy; <?= date('Y') ?> iMath. Todos os direitos reservados.</p>
  </footer>

</body>
</html>