<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($titulo); ?> | NexaTech</title>
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>
    <header class="topo-admin">
        <strong>NexaTech | Painel</strong>
        <nav>
            <a href="index.php">Painel</a>
            <a href="banner.php">Banner</a>
            <a href="conteudo.php?tipo=solucoes">Soluções</a>
            <a href="conteudo.php?tipo=servicos">Serviços</a>
            <a href="mensagens.php">Mensagens</a>
            <a href="usuarios.php">Usuários</a>
            <a href="logoff.php">Sair</a>
        </nav>
    </header>
