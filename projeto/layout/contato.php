<section id="contato" class="secao secao-alt">
    <div class="container container-estreito">
        <h2>Contato</h2>
        <p class="intro">Conte o que você precisa e retornamos em breve.</p>

        <?php if (($_GET["msg"] ?? "") === "enviado"): ?>
            <p class="aviso-site">Mensagem enviada com sucesso! Em breve entraremos em contato.</p>
        <?php endif; ?>

        <?php foreach ($erros as $erro): ?>
            <p class="erro-site"><?php echo htmlspecialchars($erro); ?></p>
        <?php endforeach; ?>

        <form class="formulario" action="index.php#contato" method="post">
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" maxlength="100" value="<?php echo htmlspecialchars($_POST["nome"] ?? ""); ?>" required>

            <label for="telefone">Telefone</label>
            <input type="tel" id="telefone" name="telefone" maxlength="20" value="<?php echo htmlspecialchars($_POST["telefone"] ?? ""); ?>">

            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" maxlength="150" value="<?php echo htmlspecialchars($_POST["email"] ?? ""); ?>" required>

            <label for="mensagem">Mensagem</label>
            <textarea id="mensagem" name="mensagem" rows="5" maxlength="2000" required><?php echo htmlspecialchars($_POST["mensagem"] ?? ""); ?></textarea>

            <button name="enviar" class="botao">Enviar mensagem</button>
        </form>
    </div>
</section>
