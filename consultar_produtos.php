<?php
// R = Read (Ler / Consultar) - Lista os produtos cadastrados no banco
require_once "conexao.php";

$sql = "SELECT id, modelo, preco, imagem FROM produtos_imath ORDER BY id DESC";
$resultado = mysqli_query($conexao, $sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
  <title>Produtos — iMath</title>
  <link rel="stylesheet" href="crud_produtos.css">
  <style>
    /* Mantém o layout em coluna sem disputar o miolo da tabela */
    body.pagina-crud {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      margin: 0;
    }

    body.pagina-crud > header {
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
      margin: 0;
      flex-wrap: wrap;
    }

    #menu a {
      text-decoration: none;
      color: #1d1d1f;
      font-family: 'Inter', sans-serif;
      font-size: 14px;
      font-weight: 500;
      transition: color 0.2s ease;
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

    body.pagina-crud > main.crud-container {
      flex: 1 0 auto;
      width: 100%;
      margin: 40px auto;
    }

    body.pagina-crud > footer {
      width: 100%;
      background-color: #ffffff;
      border-top: 1px solid #e5e5ea;
      padding: 16px 24px;
      text-align: center;
      color: #515154;
      font-family: 'Inter', sans-serif;
      font-size: 13px;
    }

    @media (max-width: 768px) {
      body.pagina-crud > main.crud-container {
        margin: 20px auto;
      }
    }
  </style>
</head>
<body class="pagina-crud">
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

  <main class="crud-container crud-container--largo">
    <div class="crud-topo">
      <h1>Catálogo iMath</h1>
      <a class="btn" href="cadastrar_produto.html">Novo produto</a>
    </div>

    <?php if ($resultado && mysqli_num_rows($resultado) > 0): ?>
      <div class="crud-tabela-wrap">
        <table class="crud-tabela">
          <thead>
            <tr>
              <th>Imagem</th>
              <th>Modelo</th>
              <th>Preço</th>
              <th>Ações</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($produto = mysqli_fetch_assoc($resultado)): ?>
              <?php
                $id     = (int) $produto["id"];
                $modelo = htmlspecialchars($produto["modelo"], ENT_QUOTES, "UTF-8");
                $preco  = number_format((float) $produto["preco"], 2, ",", ".");
                $imagem = htmlspecialchars($produto["imagem"], ENT_QUOTES, "UTF-8");
              ?>
              <tr>
                <td data-label="Imagem">
                  <img src="<?php echo $imagem; ?>" alt="<?php echo $modelo; ?>" width="80">
                </td>
                <td data-label="Modelo"><?php echo $modelo; ?></td>
                <td data-label="Preço">R$ <?php echo $preco; ?></td>
                <td data-label="Ações" class="crud-acoes">
                  <a class="btn btn-secundario" href="editar_produto.php?id=<?php echo $id; ?>">Editar</a>
                  <form action="excluir_produto.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                    <button class="btn btn-perigo" type="submit">Excluir</button>
                  </form>
                </td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p>Nenhum produto cadastrado.</p>
    <?php endif; ?>
  </main>

  <footer>
    <p>&copy; <?= date('Y') ?> iMath. Todos os direitos reservados.</p>
  </footer>
</body>
</html>
<?php
mysqli_close($conexao);
?>