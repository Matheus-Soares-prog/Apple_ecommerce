<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: catalogo.html');
    exit;
}

$modelo = trim($_POST['modelo'] ?? '');
$quantidade = filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1]
]);

if ($modelo === '' || $quantidade === false || $quantidade === null) {
    header('Location: catalogo.html');
    exit;
}

require_once 'conexao.php';

$sql = 'SELECT id, modelo, preco, imagem FROM produtos_imath WHERE LOWER(modelo) = LOWER(?) LIMIT 1';
$stmt = mysqli_prepare($conexao, $sql);

if (!$stmt) {
    die('Erro ao preparar consulta: ' . mysqli_error($conexao));
}

mysqli_stmt_bind_param($stmt, 's', $modelo);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
$produto = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);
mysqli_close($conexao);

if (!$produto) {
    header('Location: catalogo.html?erro=modelo_nao_encontrado');
    exit;
}

if (!isset($_SESSION['carrinho']) || !is_array($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

$idProduto = (int) $produto['id'];

if (isset($_SESSION['carrinho'][$idProduto])) {
    $_SESSION['carrinho'][$idProduto]['quantidade'] += $quantidade;
} else {
    $_SESSION['carrinho'][$idProduto] = [
        'id'         => $idProduto,
        'modelo'     => $produto['modelo'],
        'preco'      => (float) $produto['preco'],
        'imagem'     => $produto['imagem'],
        'quantidade' => $quantidade,
    ];
}

header('Location: total_carrinho.php');
exit;