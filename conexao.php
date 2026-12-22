<?php
$conexao = mysqli_connect("localhost", "root", "", "produtos_imath");

if (!$conexao) {
    die("Erro ao conectar: " . mysqli_connect_error());
}

mysqli_set_charset($conexao, "utf8mb4");