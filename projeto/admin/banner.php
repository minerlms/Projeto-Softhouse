<?php
require_once "function.php";
checkLogin();

$mensagens = ["salvo" => "Banner atualizado com sucesso!"];
$msg = $_GET["msg"] ?? "";

$erros = updateBanner($connect);
$banner = getBanner($connect);

// Se o formulário falhou, mantém o que foi digitado
if (!empty($erros)) {
    $banner = [
        "titulo" => $_POST["titulo"] ?? "",
        "texto"  => $_POST["texto"] ?? "",
        "botao"  => $_POST["botao"] ?? ""
    ];
}

$titulo = "Banner da Home";
include "topo_admin.php";
?>
    <main class="conteudo-admin">
        <h1>Banner da Home</h1>

        <?php if (isset($mensagens[$msg])): ?>
            <p class="aviso"><?php echo $mensagens[$msg]; ?></p>
        <?php endif; ?>

        <?php foreach ($erros as $erro): ?>
            <p class="erro"><?php echo htmlspecialchars($erro); ?></p>
        <?php endforeach; ?>

        <form class="formulario-admin" method="post">
            <label for="titulo">Título</label>
            <input type="text" id="titulo" name="titulo" maxlength="150" value="<?php echo htmlspecialchars($banner["titulo"] ?? ""); ?>" required>

            <label for="texto">Texto</label>
            <textarea id="texto" name="texto" rows="4" maxlength="300" required><?php echo htmlspecialchars($banner["texto"] ?? ""); ?></textarea>

            <label for="botao">Texto do botão</label>
            <input type="text" id="botao" name="botao" maxlength="50" value="<?php echo htmlspecialchars($banner["botao"] ?? ""); ?>" required>

            <div class="acoes-form">
                <button name="salvar_banner" class="botao-admin">Salvar banner</button>
                <a href="../index.php" target="_blank">Ver o site</a>
            </div>
        </form>
    </main>
<?php include "rodape_admin.php"; ?>
