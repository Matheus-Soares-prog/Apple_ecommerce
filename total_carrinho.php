<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['acao'] ?? '') === 'limpar') {
    unset($_SESSION['carrinho']);
    header('Location: total_carrinho.php');
    exit;
}

$carrinho = $_SESSION['carrinho'] ?? [];
$totalGeral = 0;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <title>Carrinho — iMath</title>
    <link rel="stylesheet" href="catalogoapple.css">
    <style>
        .resumo-carrinho {
            max-width: 780px;
            margin: 40px auto;
            background: #ffffff;
            border-radius: 18px;
            padding: 30px;
            font-family: 'Inter', sans-serif;
        }
        .resumo-carrinho table {
            width: 100%;
            border-collapse: collapse;
        }
        .resumo-carrinho th,
        .resumo-carrinho td {
            padding: 14px 10px;
            border-bottom: 1px solid #e5e5ea;
            text-align: left;
            color: #1d1d1f;
            font-size: 14px;
        }
        .resumo-carrinho th {
            font-family: 'Poppins', sans-serif;
            color: #515154;
            font-weight: 600;
        }
        .total-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 24px;
            font-family: 'Poppins', sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: #1d1d1f;
        }
        .acoes-carrinho {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            margin-top: 24px;
        }
        .btn-secundario {
            background: transparent;
            color: #0066cc;
            border: 1px solid #0066cc;
            border-radius: 900px;
            padding: 8px 18px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            text-decoration: none;
            cursor: pointer;
        }
        .btn-primario {
            background: #0066cc;
            color: #ffffff;
            border: none;
            border-radius: 900px;
            padding: 9px 20px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            text-decoration: none;
            cursor: pointer;
        }
    </style>
</head>
<body>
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

    <section class="resumo-carrinho">
        <h1 style="margin-top: 0;">Seu carrinho</h1>

        <?php if (empty($carrinho)): ?>
            <p id="texto">Seu carrinho está vazio no momento.</p>
            <div class="acoes-carrinho" style="justify-content: center;">
                <a class="btn-primario" href="catalogo.html">Voltar ao catálogo</a>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Modelo</th>
                        <th>Preço unit.</th>
                        <th>Qtd</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($carrinho as $item): ?>
                        <?php
                            $subtotal = (float) $item['preco'] * (int) $item['quantidade'];
                            $totalGeral += $subtotal;
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($item['modelo'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>R$ <?= number_format((float) $item['preco'], 2, ',', '.') ?></td>
                            <td><?= (int) $item['quantidade'] ?></td>
                            <td>R$ <?= number_format($subtotal, 2, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="total-box">
                <span>Total</span>
                <span>R$ <?= number_format($totalGeral, 2, ',', '.') ?></span>
            </div>

            <div class="acoes-carrinho">
                <a class="btn-secundario" href="catalogo.html">Continuar comprando</a>
                <form method="POST" style="margin: 0;">
                    <input type="hidden" name="acao" value="limpar">
                    <button type="submit" class="btn-primario">Limpar carrinho</button>
                </form>
            </div>
        <?php endif; ?>
    </section>

    <footer>
        <p>&copy; <?= date('Y') ?> iMath. Todos os direitos reservados.</p>
    </footer>
</body>
</html>