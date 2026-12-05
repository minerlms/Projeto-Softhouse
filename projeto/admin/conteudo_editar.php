<?php
require_once "function.php";
checkLogin();

$tipos = tiposConteudo();
$tipo = $_GET["tipo"] ?? "";
if (!isset($tipos[$tipo])) {
    header("location: index.php");
    exit;
}

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$erros = updateItem($connect, $tipo, $id); // só age se o formulário foi enviado
$item = getItem($connect, $tipo, $id);

$titulo = "Editar " . $tipos[$tipo];
include "topo_admin.php";
?>
    <main class="conteudo-admin">
        <?php if (empty($item)): ?>
            <h1>Item não encontrado</h1>
            <p><a href="conteudo.php?tipo=<?php echo $tipo; ?>">Voltar</a></p>
        <?php else: ?>
            <h1>Editando: <?php echo htmlspecialchars($item["titulo"]); ?></h1>

            <?php foreach ($erros as $erro): ?>
                <p class="erro"><?php echo htmlspecialchars($erro); ?></p>
            <?php endforeach; ?>

            <form class="formulario-admin" method="post">
                <label for="titulo">Título</label>
                <input type="text" id="titulo" name="titulo" maxlength="100" value="<?php echo htmlspecialchars($item["titulo"]); ?>" required>

                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao" rows="3" maxlength="300" required><?php echo htmlspecialchars($item["descricao"]); ?></textarea>

                <div class="acoes-form">
                    <button name="editar" class="botao-admin">Atualizar</button>
                    <a href="conteudo.php?tipo=<?php echo $tipo; ?>">Cancelar</a>
                </div>
            </form>
        <?php endif; ?>
    </main>
<?php include "rodape_admin.php"; ?>
