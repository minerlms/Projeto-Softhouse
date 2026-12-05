<?php
// Conexão com o MySQL usando mysqli
$host = "localhost";
$banco = "softhouse";
$usuario = "root";
$senha = "";          // no XAMPP a senha do root costuma ser vazia

$conexao = mysqli_connect($host, $usuario, $senha, $banco);

if (!$conexao) {
    die("Não foi possível conectar ao banco de dados.");
}

mysqli_set_charset($conexao, "utf8mb4");
