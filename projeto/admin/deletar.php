<?php
require_once "function.php";
checkLogin();

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$user = getUser($connect, $id);
$erros = [];

// Só deleta quando o formulário de confirmação é enviado (POST)
if (isset($_POST["deletar"]) and !empty($user)) {
    $erros = deleteUser($connect, $user["id"]);
}

$titulo = "Deletar usuário";
include "topo_admin.php";
?>
    <main class="conteudo-admin">
        <?php if (empty($user)): ?>
            <h1>Usuário não encontrado</h1>
            <p><a href="usuarios.php">Voltar</a></p>
        <?php else: ?>
            <h1>Você tem certeza que deseja deletar o usuário <?php echo htmlspecialchars($user["nome"]); ?>?</h1>

            <?php foreach ($erros as $erro): ?>
                <p class="erro"><?php echo htmlspecialchars($erro); ?></p>
            <?php endforeach; ?>

            <form method="post" class="acoes-form">
                <button name="deletar" class="botao-perigo">Sim, deletar</button>
                <a href="usuarios.php">Cancelar</a>
            </form>
        <?php endif; ?>
    </main>
<?php include "rodape_admin.php"; ?>
