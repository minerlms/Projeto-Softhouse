<?php
require_once "function.php";
$erro = login($connect);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | NexaTech</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body class="pagina-login">
    <main class="caixa-login">
        <h1>NexaTech</h1>
        <p>Acesse a área administrativa</p>

        <?php if (!empty($erro)): ?>
            <p class="erro"><?php echo htmlspecialchars($erro); ?></p>
        <?php endif; ?>

        <form method="post">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" required>

            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" required>

            <button name="logar">Acessar</button>
        </form>

        <a class="voltar" href="../index.php">Voltar ao site</a>
    </main>
</body>
</html>
