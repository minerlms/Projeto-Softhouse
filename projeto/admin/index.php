<?php
require_once "function.php";
checkLogin();

$user = getUser($connect, $_SESSION["id"]);

$titulo = "Painel";
include "topo_admin.php";
?>
    <main class="conteudo-admin">
        <h1>Bem-vindo, <?php echo htmlspecialchars($_SESSION["nome"]); ?>!</h1>

        <section class="cartao">
            <h2>Seus dados</h2>
            <?php if (!empty($user["foto"])): ?>
                <img class="foto-perfil" src="<?php echo htmlspecialchars($user["foto"]); ?>" alt="Sua foto">
            <?php endif; ?>
            <p><strong>Nome:</strong> <?php echo htmlspecialchars($_SESSION["nome"]); ?></p>
            <p><strong>E-mail:</strong> <?php echo htmlspecialchars($_SESSION["email"]); ?></p>
        </section>
    </main>
<?php include "rodape_admin.php"; ?>
