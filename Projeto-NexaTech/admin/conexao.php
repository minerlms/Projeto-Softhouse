<?php
$host = "localhost";
$usuario = "root";
$senha = "";
$banco = "softhouse";

$conexao = mysqli_connect($host, $usuario, $senha, $banco,);

if (!$conexao) {
    die("Não foi possível conectar ao banco de dados.");
}

mysqli_set_charset($conexao, "utf8mb4");