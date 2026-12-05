<?php
require_once 'auth.php';
require_once 'conexao.php';
require_once 'funcoes.php';

// Só aceita POST (um link comum não consegue apagar nada)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: usuarios.php");
    exit;
}

// Proteção CSRF
if (!isset($_POST['csrf']) || !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
    die("Requisição inválida.");
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    header("Location: usuarios.php?msg=erro");
    exit;
}

// Não deixa o usuário logado excluir a si mesmo
if ($id === (int)$_SESSION['usuario_id']) {
    header("Location: usuarios.php?msg=autoexclusao");
    exit;
}

// Descobre a foto para apagar o arquivo depois
$stmt = mysqli_prepare($conexao, "SELECT foto FROM usuarios WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$usuario = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$usuario) {
    header("Location: usuarios.php?msg=erro");
    exit;
}

$stmt = mysqli_prepare($conexao, "DELETE FROM usuarios WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    apagarFoto($usuario['foto']);
    header("Location: usuarios.php?msg=excluido");
} else {
    header("Location: usuarios.php?msg=erro");
}
exit;
