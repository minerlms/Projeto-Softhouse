<?php require_once 'auth.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Painel | NexaTech</title>
    <link rel="stylesheet" href="css/admin.css">
</head>

<body>
    <header class="topo-admin">
        <strong>NexaTech | Painel</strong>
        <button id="botao-sair">
            <a href="logout.php" id="sair-admin">Sair</a>
        </button>
    </header>

    <main class="conteudo-admin">
        <h1>Bem-vindo, <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>!</h1>

        <section class="cartao">
            <h2>Seus dados</h2>
            <p><strong>Nome:</strong> <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?></p>
            <p><strong>E-mail:</strong> <?php echo htmlspecialchars($_SESSION['usuario_email']); ?></p>
        </section>
    </main>
</body>

</html>