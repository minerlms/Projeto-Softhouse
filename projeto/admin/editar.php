<?php
require_once "function.php";
checkLogin();

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$erros = updateUser($connect, $id); // só age se o formulário foi enviado
$user = getUser($connect, $id);

$titulo = "Editar usuário";
include "topo_admin.php";
?>
    <main class="conteudo-admin">
        <?php if (empty($user)): ?>
            <h1>Usuário não encontrado</h1>
            <p><a href="usuarios.php">Voltar</a></p>
        <?php else: ?>
            <h1>Editando usuário <?php echo htmlspecialchars($user["nome"]); ?>:</h1>

            <?php foreach ($erros as $erro): ?>
                <p class="erro"><?php echo htmlspecialchars($erro); ?></p>
            <?php endforeach; ?>

            <form class="formulario-admin" method="post" enctype="multipart/form-data">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($user["nome"]); ?>" required>

                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user["email"]); ?>" required>

                <label for="senha">Senha (deixe em branco para manter a atual)</label>
                <input type="password" id="senha" name="senha">

                <label for="foto">Foto (png, jpg ou webp, até 2 MB)</label>
                <?php if (!empty($user["foto"])): ?>
                    <img class="foto-perfil" src="<?php echo htmlspecialchars($user["foto"]); ?>" alt="Foto atual">
                    <label class="opcao">
                        <input type="checkbox" name="remover_foto"> Remover foto atual
                    </label>
                <?php endif; ?>
                <input type="file" id="foto" name="foto">

                <div class="acoes-form">
                    <button name="editar" class="botao-admin">Atualizar Usuário</button>
                    <a href="usuarios.php">Cancelar</a>
                </div>
            </form>
        <?php endif; ?>
    </main>
<?php include "rodape_admin.php"; ?>
